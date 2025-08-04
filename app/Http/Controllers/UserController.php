<?php

namespace App\Http\Controllers;

use Exception;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;
use App\services\ResponseService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Yajra\DataTables\Facades\DataTables;
use App\Http\Requests\UserStoreRequest;
use App\Http\Requests\UserUpdateRequest;
use App\Repositories\UserRepository;
use Mockery\Expectation;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */

     protected $UserRepository;

     public function __construct(UserRepository $UserRepository)
     {
        $this->UserRepository = $UserRepository;
     }
    public function index()
    {
        return view('users.index');
    }

    // Users Datatable
    public function usersDatatable(Request $request){
        if($request->ajax()){
            return $this->UserRepository->usersDatatable($request);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserStoreRequest $request)
    {
       try {
       $user=$this->UserRepository->create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        return Redirect::route('user.index')->with('success','You are created Successfully!');
       } catch (Exception $e) {
        return back()->with('error',$e->getMessage())->withInput();
       }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $user=$this->UserRepository->find($id);
        return view('users.edit',compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserUpdateRequest $request,$id)
    {
        try {
            $user=$this->UserRepository->find($id);

            $this->UserRepository->update([
                'name' => $request->name,
                'email' => $request->email,
                'password' => $request->password ? Hash::make($request->password) : $user->password
            ],$id);
            return Redirect::route('user.index')->with('success','You are updated Successfully!');
           } catch (Exception $e) {
            return back()->with('error',$e->getMessage())->withInput();
           }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        try {
            $user->delete();
            return ResponseService::success([], 'You are deleted Successfully!');
        } catch (Exception $e) {
            return ResponseService::error($e->getMessage());
        }
    }
}
