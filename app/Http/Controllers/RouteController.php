<?php

namespace App\Http\Controllers;

use Exception;
use Carbon\Carbon;
use App\Models\Route;
use App\Models\Station;
use Illuminate\Support\Str;
use App\Models\RouteStation;
use Illuminate\Http\Request;
use App\services\ResponseService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Repositories\RouteRepository;
use App\Http\Requests\RouteStoreRequest;
use Illuminate\Support\Facades\Redirect;
use Yajra\DataTables\Facades\DataTables;
use App\Http\Requests\RouteUpdateRequest;
use App\Repositories\RouteStationRepository;

class RouteController extends Controller
{
    /**
     * Display a listing of the resource.
     */

     protected $RouteRepository,$RouteStationRepository;



     public function __construct(RouteRepository $RouteRepository,RouteStationRepository $RouteStationRepository)
     {
        $this->RouteRepository = $RouteRepository;
        $this->RouteStationRepository = $RouteStationRepository;
     }

    public function index()
    {
        return view('route.index');
    }

    // Users Datatable
    public function routeDatatable(Request $request){
        if($request->ajax()){
            return $this->RouteRepository->routeDatatable($request);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $selectedoldvalue = Station::whereIn('id',collect(old('schedules'))->pluck('station_id')->toArray())->get(['title','id']);

        $schedules = collect(old('schedules'))->map(function($items) use ($selectedoldvalue){
            return [
                'station_id' => $items['station_id'],
                'station_title' => collect($selectedoldvalue)->where('id',$items['station_id'])->first()['title'],
                'time' => $items['time']
            ];
        });
        return view('route.create',compact('schedules'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(RouteStoreRequest $request)
    {
        DB::beginTransaction();
       try {
       $route=$this->RouteRepository->create([
            'slug' => Str::slug($request->title).'_'.Str::random(6),
            'title' => $request->title,
            'description' => $request->description,
            'direction' => $request->direction
        ]);
        $data = collect($request->schedules)->mapWithKeys(function ($item) {
            return [$item['station_id'] => ['time' => $item['time'],'created_at' => now(),'updated_at' => now()]];
        });
        $route->stations()->sync(
            $data
        );
        DB::commit();
        return Redirect::route('route.index')->with('success','You are created Successfully!');
       } catch (Exception $e) {
        DB::rollBack();
        return back()->with('error',$e->getMessage())->withInput();
       }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $route=$this->RouteRepository->find($id);
        return view('route.show',compact('route'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $route=$this->RouteRepository->find($id);
        $route_stations=RouteStation::where('route_id',$route->id)->get(['station_id','time']);
        $selectedoldvalue = Station::whereIn('id',collect(old('schedules',$route_stations))->pluck('station_id')->toArray())->get(['title','id']);

        $schedules = collect(old('schedules',$route_stations))->map(function($items) use ($selectedoldvalue){
            return [
                'station_id' => $items['station_id'],
                'station_title' => collect($selectedoldvalue)->where('id',$items['station_id'])->first()['title'],
                'time' => $items['time']
            ];
        });
        return view('route.edit',compact('route','schedules'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(RouteUpdateRequest $request,$id)
    {
        DB::beginTransaction();
        try {

            $route=$this->RouteRepository->update([
                'slug' => Str::slug($request->title).'_'.Str::random(6),
                'title' => $request->title,
                'description' => $request->description,
                'direction' => $request->direction
            ],$id);

            $data = collect($request->schedules)->mapWithKeys(function ($item) {
                return [$item['station'] => ['time' => $item['time'],'created_at' => now(),'updated_at' => now()]];
            });
            $route->stations()->sync(
                $data
            );

            DB::commit();
            return Redirect::route('route.index')->with('success','You are updated Successfully!');
           } catch (Exception $e) {
            DB::rollBack();
            return back()->with('error',$e->getMessage())->withInput();
           }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Route $route)
    {
        try {

            $this->RouteRepository->destory($route->id);
            $this->RouteStationRepository->destory($route->id);
            return ResponseService::success([], 'You are deleted Successfully!');
        } catch (Exception $e) {
            return ResponseService::error($e->getMessage());
        }
    }
}
