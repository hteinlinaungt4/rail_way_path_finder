<?php

namespace App\Http\Controllers\Api;

use App\Models\Station;
use App\Models\RouteStation;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\RouteDetailResource;
use App\Http\Resources\RouteResource;
use App\Repositories\RouteRepository;
use App\services\ResponseService;

class RouteController extends Controller
{
    //

    protected $RouteRepository;
    public function __construct(RouteRepository $RouteRepository){
        $this->RouteRepository = $RouteRepository;
    }


    public function index(Request $request){
        $routes = $this->RouteRepository->query()
            ->with(['stations'])
            ->when($request->search,function($q1) use ($request){
                $q1->where('title','LIKE','%'.$request->search.'%');
            })
            ->when($request->origin_station_slug && $request->destination_station_slug,function($q1) use ($request){
                $originStation = Station::where('slug',$request->origin_station_slug)->firstorFail();
                $destinationStation = Station::where('slug',$request->destination_station_slug)->firstorFail();
                $routes_ids = RouteStation::select('rs1.route_id')
                    ->from('route_stations as rs1')
                    ->join('route_stations as rs2',function($join) use ($destinationStation){
                        $join->on('rs1.route_id','=','rs2.route_id')
                        ->where('rs2.station_id','=',$destinationStation->id);
                    })
                    ->where('rs1.station_id','=',$originStation->id)
                    ->whereRaw('rs1.time < rs2.time')
                    ->pluck('route_id')
                    ->toArray();

                $q1->whereIn('id',$routes_ids);
            })
            ->paginate(10);


        return RouteResource::collection($routes)->additional(['message' => 'Succcess']);
    }



    public function show($slug){
        $route = $this->RouteRepository->queryBySlug($slug)
                ->with('stations')
                ->firstorFail();
        return ResponseService::success(new RouteDetailResource($route),'Success');
    }
}
