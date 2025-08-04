<?php

namespace App\Repositories;

use Carbon\Carbon;
use App\Models\Station;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use App\Repositories\Contracts\BaseRepository;

class StationRepository implements BaseRepository{
    protected $model;
    public function __construct()
    {
        $this->model = Station::class;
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

    public function stationDatatable(Request $request){
        $model = Station::query();

        return DataTables::eloquent($model)
                    ->editColumn('created_at',function($query){
                        return Carbon::parse($query->created_at)->format('d-m-Y H:i:s');
                    })
                     ->editColumn('updated_at',function($query){
                        return Carbon::parse($query->updated_at)->format('d-m-Y H:i:s');
                    })
                    ->addColumn('actions',function($station){
                        return view('station._actions',compact('station'));
                    })
                    ->toJson();
    }


    public function query(){
        return $this->model::query();
    }

    public function queryBySlug($slug){
        return $this->model::where('slug',$slug);
    }
}
