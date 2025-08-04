<?php

namespace App\Http\Controllers;

use Exception;
use Carbon\Carbon;
use App\Models\AdminUser;
use Illuminate\Http\Request;
use App\services\ResponseService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Yajra\DataTables\Facades\DataTables;
use App\Http\Requests\AdminUserStoreRequest;
use App\Http\Requests\AdminUserUpdateRequest;
use App\Repositories\AdminUserRepository;
use Mockery\Expectation;

class AdminUserController extends Controller
{
    /**
     * Display a listing of the resource.
     */

     protected $adminUserRepository;

     public function __construct(AdminUserRepository $adminUserRepository)
     {
        $this->adminUserRepository = $adminUserRepository;
     }
    public function index()
    {
        return view('adminusers.index');
    }

    // AdminUsers Datatable
    public function adminusersDatatable(Request $request){
        if($request->ajax()){
            return $this->adminUserRepository->adminusersDatatable($request);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('adminusers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AdminUserStoreRequest $request)
    {
       try {
       $this->adminUserRepository->create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);
        return Redirect::route('adminuser.index')->with('success','You are created Successfully!');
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
        $adminuser=$this->adminUserRepository->find($id);
        return view('adminusers.edit',compact('adminuser'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AdminUserUpdateRequest $request,$id)
    {
        try {
            $adminuser=$this->adminUserRepository->find($id);

            $this->adminUserRepository->update([
                'name' => $request->name,
                'email' => $request->email,
                'password' => $request->password ? Hash::make($request->password) : $adminuser->password
            ],$id);
            return Redirect::route('adminuser.index')->with('success','You are updated Successfully!');
           } catch (Exception $e) {
            return back()->with('error',$e->getMessage())->withInput();
           }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AdminUser $adminuser)
    {
        try {
            $adminuser->delete();
            return ResponseService::success([], 'You are deleted Successfully!');
        } catch (Exception $e) {
            return ResponseService::error($e->getMessage());
        }
    }
}
