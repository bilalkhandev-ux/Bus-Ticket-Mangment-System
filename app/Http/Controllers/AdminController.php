<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Auth;
class AdminController extends Controller
{
    public function adminDashboard(){
         if (Auth::check() && Auth::user()->role === 'admin') {
            return view('admin.dashboard');
       }
       else{
        return view('auth.login');
       }
    }
}