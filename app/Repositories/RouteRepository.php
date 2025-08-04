<?php

namespace App\Repositories;

use Carbon\Carbon;
use App\Models\Route;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use App\Repositories\Contracts\BaseRepository;

class RouteRepository implements BaseRepository{
    protected $model;
    public function __construct()
    {
        $this->model = Route::class;
    }

    public function find($id){
        return $this->model::find($id);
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

    public function routeDatatable(Request $request){
        $model = Route::query();

        return DataTables::eloquent($model)
                    ->editColumn('created_at',function($query){
                        return Carbon::parse($query->created_at)->format('d-m-Y H:i:s');
                    })
                    ->editColumn('direction',function($query){
                        return '<span style="color:#'.$query->ascrDirection['color'].';">'.$query->ascrDirection['text'].'</span>';
                    })
                     ->editColumn('updated_at',function($query){
                        return Carbon::parse($query->updated_at)->format('d-m-Y H:i:s');
                    })
                    ->addColumn('actions',function($route){
                        return view('route._actions',compact('route'));
                    })
                    ->rawColumns(['direction'])
                    ->toJson();
    }


    public function query(){
        return $this->model::query();
    }



    public function queryBySlug($slug){
        return $this->model::where('slug',$slug);
    }
}
