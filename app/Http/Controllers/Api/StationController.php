<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\StationDetailResource;
use App\Repositories\StationRepository;
use App\Http\Resources\StationResource;
use App\services\ResponseService;

class StationController extends Controller
{
    //

    protected $stationRepository;
    public function __construct(StationRepository $stationRepository){
        $this->stationRepository = $stationRepository;
    }

    public function index(Request $request){
        $stations=$this->stationRepository->query()
        ->when($request->search,function($q1) use ($request){
            $q1->where('title','like','%'.$request->search.'%')
            ->orWhere('description','like','%'.$request->search.'%');
        })
        ->paginate(10);

        return StationResource::collection($stations)->additional(['message'=> 'Success']);
    }

    public function show($slug,Request $request)
    {
        $station=$this->stationRepository->queryBySlug($slug)
        ->with('routes')
        ->when($request->search,function($q1) use ($request){
            $q1->where('title','like','%'.$request->search.'%')
            ->orWhere('description','like','%'.$request->search.'%');
        })
        ->firstOrFail();

        return ResponseService::success(new StationDetailResource($station),'Success');
    }

    public function byRegion(Request $request){
        $stations=$this->stationRepository->query()
        ->whereBetween('latitude',[$request->south_west_latitude,$request->north_east_latitude])
        ->whereBetween('longitude',[$request->south_west_longitude,$request->north_east_longitude])
        ->take(20)
        ->get();

        return StationResource::collection($stations)->additional(['message'=> 'Success']);


    }
}
