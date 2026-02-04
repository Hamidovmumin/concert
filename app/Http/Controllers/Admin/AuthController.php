<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function loginPage(Request $request){
        return view('admin.login');
    }

    public function login(Request $request){
        if ($request->isMethod('post')) {
            $data=$request->validate([
                'email'=>'required|email',
                'password'=>'required'
            ]);

            if (Auth::guard('admin')->attempt($data)){
                return to_route('admin.dashboard');
            }else{
                return to_route('admin.login')->with('error','Wrong Email or Password');
            }
        }
        return view('admin.login');
    }

    public function dashboard(){
        return view('admin.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('admin.login');
    }
}
