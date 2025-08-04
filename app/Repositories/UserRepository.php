<?php

namespace App\Repositories;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use App\Repositories\Contracts\BaseRepository;

class UserRepository implements BaseRepository{
    protected $model;
    public function __construct()
    {
        $this->model = User::class;
    }

    public function find($id){
        return $this->model::find($id);
    }

    public function findByEmail($email){
        return $this->model::where('email',$email)->first();
    }

    public function destory($id){
        $record = $this->model::find($id);
        $record->delete();
        return $record;
    }

    public function create(array $data){
        $record = $this->model::create($data);
        return $record;
    }

    public function update(array $data,$id){
        $record = $this->model::find($id);
        $record->update($data);
        return $record;
    }

    public function usersDatatable(Request $request){
        $model = User::query();

        return DataTables::eloquent($model)
                    ->editColumn('created_at',function($query){
                        return Carbon::parse($query->created_at)->format('d-m-Y H:i:s');
                    })
                    ->editColumn('email_verified_at',function($query){
                        return $query->email_verified_at ? Carbon::parse($query->email_verified_at)->format('d-m-Y H:i:s') : 'Not Verified';
                    })
                     ->editColumn('updated_at',function($query){
                        return Carbon::parse($query->updated_at)->format('d-m-Y H:i:s');
                    })
                    ->addColumn('actions',function($user){
                        return view('users._actions',compact('user'));
                    })
                    ->toJson();
    }
}
