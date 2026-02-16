<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Auth;
class CustomerController extends Controller
{
    public function index(){
        return view('customer.register');
    }
    public function customerDashboard(){
         if (Auth::check() && Auth::user()->role === 'customer') {
            return view('customer.dashboard');
       }
       else{
        return view('auth.login');
       }
    }

    public function profile()
    {
        $user = auth()->user();
        return view('customer.profile', compact('user'));
    }

    public function updateProfile(Request $request)
{
    $user = auth()->user();

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'password' => 'nullable|min:6|confirmed'
    ]);

    $user->name = $request->name;
    $user->email = $request->email;

    if ($request->password) {
        $user->password = Hash::make($request->password);
    }

    $user->save();

    return redirect()->route('customer.profile')->with('success', 'Profile updated successfully!');
}
    public function store(Request $request){
        $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6',
     ]);
        $users= new User();
        $users->name=$request->name;
        $users->email=$request->email;
        $users->password = Hash::make($request->password);
        $users->save();
        return redirect()->route('loginform')->with('success', 'User registered successfully!');
    }
}