<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use App\Models\Station;
use Illuminate\Http\Request;

class Select2AjaxController extends Controller
{
    //
    public function wallet(Request $request){

        $wallets = Wallet::with('user')
        ->when($request->search,function($q1) use ($request){
            $q1->whereHas('user',function($q2) use ($request){
                $q2->where('name','like','%'.$request->search.'%');
            });
        })
        ->paginate(5);

        return $wallets;
    }

    public function station(Request $request){

        $stations = Station::select('id','title')->when($request->search,function($q1) use ($request){
            $q1->where('title','like','%'.$request->search.'%');
        })
        ->paginate(5);

        return $stations;
    }
}
