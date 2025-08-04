<?php

namespace App\Http\Controllers\Api\UserPortal;

use Exception;
use Illuminate\Http\Request;
use App\services\ResponseService;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Repositories\OtpRepository;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Repositories\WalletRepository;

class AuthController extends Controller
{
    //

    public function register(Request $request)
    {

        $request->validate([
            'name' => ['required', 'max:20'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:8', 'max:20']
        ]);

        DB::beginTransaction();
        try {
            $user = (new UserRepository())->create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password)
            ]);


            (new WalletRepository())->firstOrCreate(
                [
                    'user_id' => $user->id
                ],
                [
                    'amount' => 0
                ]
            );
            DB::commit();

            if($user->email_verified_at){
                $response=[
                    'is_verified' => 1,
                    'access_token' => $user->createToken(config('app.name'))->plainTextToken,
                ];
            }else{
              $otp = (new OtpRepository())->send($request->email);
                $response = [
                    'is_verified' => 0,
                    'otp_token' => $otp->token,
                ];
            }
            return ResponseService::success($response, 'You are registered Successfully!');
        } catch (Exception $e) {
            DB::rollBack();
            return ResponseService::error($e->getMessage());
        }
    }


    public function login(Request $request)
    {

        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required']
        ]);

        DB::beginTransaction();
        try {

            if(Auth::guard('user')->attempt(['email' => $request->email, 'password' => $request->password])) {

                $user = Auth::guard('user')->user();

                if($user->email_verified_at){
                    $response=[
                        'is_verified' => 1,
                        'access_token' => $user->createToken(config('app.name'))->plainTextToken,
                    ];
                }else{
                  $otp = (new OtpRepository())->send($request->email);
                    $response = [
                        'is_verified' => 0,
                        'otp_token' => $otp->token,
                    ];
                }
            }else{
                throw new Exception('These credentials do not match our records.');
            }
            DB::commit();
            return ResponseService::success($response, 'You are login Successfully!');
        } catch (Exception $e) {
            DB::rollBack();
            return ResponseService::error($e->getMessage());
        }
    }


    public function logout(Request $request){
        try {
            $request->user()->currentAccessToken()->delete();
            return ResponseService::success([], 'You are Logout Successfully!');
        } catch (Exception $e) {
            DB::rollBack();
            return ResponseService::error($e->getMessage());
        }
    }


    public function twoStepVerification(Request $request){
       $request->validate([
           'otp_token' => ['required'],
           'otp_code' => ['required']
       ]);
       DB::beginTransaction();
       try {

            $otp = (new OtpRepository())->verify($request->otp_token, $request->otp_code);

            $decrypted = decrypt($request->otp_token);

            $user = (new UserRepository())->findByEmail( $decrypted['email']);

            if(!$user){
                throw new Exception('User Not Found');
            }

            $user = (new UserRepository())->update([
                'email_verified_at' => date('Y-m-d H:i:s'),
            ],$user->id);

            DB::commit();
            return ResponseService::success(['access_token' => $user->createToken(config('app.name'))->plainTextToken], 'You are login Successfully!');
       }catch (Exception $e) {
            DB::rollBack();
            return ResponseService::error($e->getMessage());
        }
    }


    public function resendOtp(Request $request){
        $request->validate([
            'otp_token' => 'required|string'
        ]);
        DB::beginTransaction();
        try {
            $otp = (new OtpRepository())->resend($request->otp_token);
            DB::commit();
            return ResponseService::success(['otp_token' => $otp['token']], 'You are Resend OTP Successfully!');
        }catch (Exception $e) {
            DB::rollBack();
            return ResponseService::error($e->getMessage());
        }
    }


    public function changePassword(Request $request){
         $request->validate([
            'old_password' => 'required|min:8',
            'new_password' => 'required|min:8',
        ]);

        try {

            $auth_user = Auth::guard('user_api')->user();
            if(!Hash::check($request->old_password,$auth_user->password)){
                throw new Exception('Old Password not Match');
            }

            $auth_user->update([
                'password' => Hash::make($request->new_password)
            ]);


            return ResponseService::success([], 'You are Successfully Change Password!');
        }catch (Exception $e) {
            return ResponseService::error($e->getMessage());
        }


    }


}
