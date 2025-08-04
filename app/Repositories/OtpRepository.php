<?php

namespace App\Repositories;

use Exception;
use App\Models\OTP;
use App\Models\Test;
use App\Models\User;
use Illuminate\Log\Logger;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use App\Notifications\TwoStepVerification;
use Illuminate\Support\Facades\Notification;
use App\Repositories\Contracts\BaseRepository;

class OtpRepository implements BaseRepository
{
    protected $model;
    public function __construct()
    {
        $this->model = OTP::class;
    }

    public function find($id)
    {
        return $this->model::find($id);
    }

    public function destory($id)
    {
        $record = $this->model::find($id);
        $record->delete();
        return $record;
    }

    public function create(array $data)
    {
        $record = $this->model::create($data);
        return $record;
    }

    public function update(array $data, $id)
    {
        $record = $this->model::find($id);
        $record->update($data);
        return $record;
    }

    private function otpCode()
    {
        if (config('app.env') == 'production') {
            $code = str_pad(rand(0, 9999), 6, '0', STR_PAD_LEFT);
        } else {
            $code = '123123';
        }
        return $code;
    }



    public function send($email)
    {
        $otp = $this->model::where('email', $email)->where('expires_at', '>', now()->format('Y-m-d H:i:s'))->first();
        if (!$otp) {
            $otp = $this->create([
                'email' => $email,
                'code' => $this->otpCode(),
                'token' => encrypt([
                    'uuid' => Str::uuid(),
                    'email' => $email,
                ]),
                'expires_at' => now()->addMinutes(5),
            ]);
        }

        if (config('app.env') == 'production') {
            Notification::route('mail', [$email])->notify(new TwoStepVerification($otp));
        }

        return $otp;
    }

    public function resend($otp_token)
    {
        // Decrypt the token to retrieve the email
        $decrypt = decrypt($otp_token);
        if (!isset($decrypt['email'])) {
            throw new Exception('Invalid token structure.');
        }

        $email = $decrypt['email'];
        $user = User::where('email', $email)->first();
        if (!$user) {
            throw new Exception('The given email is not registered.');
        }

        // Find the OTP record
        $old = $this->model::where('token', $otp_token)->select('id', 'token', 'expires_at')->first();
        if (!$old) {
            throw new Exception('The given data is invalid.');
        }

        // Check if the OTP has already expired
        if ($old->expires_at > now()) {
            $remainingTime = now()->diff($old->expires_at)->format('%i minutes and %s seconds');
            throw new Exception('We have already sent an OTP. The OTP will expire in ' . $remainingTime . '.');
        }

        // Destroy the old OTP
        $this->destory($old->id);  // Fixed typo here

        // Create a new OTP
        $otp = $this->create([
            'email' => $email,
            'code' => $this->otpCode(),
            'token' => encrypt([
                'uuid' => Str::uuid(),
                'email' => $email,
            ]),
            'expires_at' => now()->addMinutes(5),
        ]);

        // Send the OTP email in production
        if (config('app.env') == 'production') {
            Notification::route('mail', [$email])->notify(new TwoStepVerification($otp));
        }

        return $otp;
    }




    public function verify($token, $code)
    {
        $otp = $this->model::where('token', $token)->first();
        if (!$otp) {
            throw new Exception('The Given Token is Invalid');
        }
        if ($otp->expires_at < date('Y-m-d H:i:s')) {
            throw new Exception('The OTP is Expired');
        }
        if ($otp->code != $code) {
            throw new Exception('The OTP Code is Invalid');
        }

        $this->destory($otp->id);
    }
}
