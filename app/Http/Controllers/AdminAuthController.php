<?php

namespace App\Http\Controllers;
// use Illuminate\Support\Facades\Mail;

//use App\Models\User;
//use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class AdminAuthController extends Controller
{
    public function showAdminlogin(){
        return view('fitnessProject.admin.login');
    }
    public function adminlogin(Request $request)
{
    $data = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt(['email' => $data['email'], 'password' => $data['password'], 'role' => 'admin'])) {
        $request->session()->regenerate();
        return redirect()->route('admin.dashboard');
    }
    return back()->withErrors('error', 'Invalid credentials or you are not authorized.');
}
public function admindashboard(){
    return view('fitnessProject.admin.dashboard');
}
   
    public function adminlogout(Request $request){
 
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('admin.login');
}

}
