<?php

namespace App\Http\Controllers\Auth;

use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\ChangePassword;
use Illuminate\Contracts\Database\Query\Expression;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rules\Password;

class PasswordController extends Controller
{
    /**
     * Update the user's password.
     */

     public function index(Request $request): View
     {
         return view('profile.changepassword', [
             'user' => $request->user(),
         ]);
     }

    public function update(ChangePassword $request): RedirectResponse
    {
        try {

        $request->user()->update([
            'password' => Hash::make($request['password']),
        ]);
        return back()->with('success', 'password-updated');
        } catch (Expression $e) {
            return back()->with('error', "$e->getMessage()");
        }
    }
}
