<?php

namespace App\Http\Controllers;

use Exception;
use Carbon\Carbon;
use App\Models\Station;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\services\ResponseService;
use Illuminate\Support\Facades\Hash;
use App\Repositories\StationRepository;
use Illuminate\Support\Facades\Redirect;
use Yajra\DataTables\Facades\DataTables;
use App\Http\Requests\StationStoreRequest;
use App\Http\Requests\StationUpdateRequest;

class StationController extends Controller
{
    /**
     * Display a listing of the resource.
     */

     protected $StationRepository;


     public function __construct(StationRepository $StationRepository)
     {
        $this->StationRepository = $StationRepository;
     }

    public function index()
    {
        return view('station.index');
    }

    // Users Datatable
    public function stationDatatable(Request $request){
        if($request->ajax()){
            return $this->StationRepository->stationDatatable($request);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('station.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StationStoreRequest $request)
    {
       try {
        $location = explode(',', $request->location);
       $this->StationRepository->create([
            'slug' => Str::slug($request->title).'_'.Str::random(6),
            'title' => $request->title,
            'description' => $request->description,
            'latitude' => $location[0],
            'longitude' => $location[1],
        ]);
        return Redirect::route('station.index')->with('success','You are created Successfully!');
       } catch (Exception $e) {
        return back()->with('error',$e->getMessage())->withInput();
       }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $station=$this->StationRepository->find($id);
        return view('station.show',compact('station'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $station=$this->StationRepository->find($id);
        return view('station.edit',compact('station'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StationUpdateRequest $request,$id)
    {
        try {
            $location = explode(',', $request->location);

            $this->StationRepository->update([
                'slug' => Str::slug($request->title).'_'.Str::random(6),
                'title' => $request->title,
                'description' => $request->description,
                'latitude' => $location[0],
                'longitude' => $location[1],
            ],$id);
            return Redirect::route('station.index')->with('success','You are updated Successfully!');
           } catch (Exception $e) {
            return back()->with('error',$e->getMessage())->withInput();
           }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Station $station)
    {
        try {
            $station->delete();
            return ResponseService::success([], 'You are deleted Successfully!');
        } catch (Exception $e) {
            return ResponseService::error($e->getMessage());
        }
    }
}
