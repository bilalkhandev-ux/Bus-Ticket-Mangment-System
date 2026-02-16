<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Auth;
class LoginController extends Controller
{
    public function loginform(){
        return view('auth.login');
    }

    public function login(Request $request){

        $credentials = $request->only('email', 'password');
        $request->session()->regenerate();

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            if ($user->role === 'admin') {
                return redirect()->route('adminDash') ;
            } elseif ($user->role === 'customer') {
                 return redirect()->route('customerDash') ;
            } else {
                Auth::logout();
                return redirect('loginform');
            }
        } else {
            return view('auth.login');
        }
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('loginform')->with('success', 'You have been logged out successfully.');
    }

}