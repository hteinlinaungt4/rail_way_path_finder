<?php

namespace App\Http\Controllers\Api\UserPortal;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserPortal\ProfileResource;
use App\services\ResponseService;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    //

    public function profile(){
         $user = Auth::guard('user_api')->user();

         return ResponseService::success([new ProfileResource($user)]);


    }
}
