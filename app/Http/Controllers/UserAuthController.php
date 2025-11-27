<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class UserAuthController extends Controller
{
    public function showRegister(){
        return view('fitnessProject.user.register');
    }
public function register(Request $request){
   $request->validate(['name'=>'required',
   'email'=>'required',
   'password'=>'required']); 

User::create([
    'name'=>$request->name,
    'email'=>$request->email,
     'password' => Hash::make($request->password),
    'phone'=>$request->phone,
    'gender'=>$request->gender,
    'age'=>$request->age,
    'weight'=>$request->weight,
    'height'=>$request->height,
]);
return redirect()->route('login')->with('Registeration Successfully .PleasE login');
}
public function showLogin(){
    return view('fitnessProject.user.login');

}
public function login(Request $request){
    $data = $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    if (Auth::guard('user')->attempt($data)){
        $request->session()->regenerate();
        return redirect()->route('dashboard');
    }

    return back()->withErrors(['email'=>'Invalid login credentials'])->withInput();
}
public function logout(Request $request){
 
    Auth::guard('user')->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login');
}

}



