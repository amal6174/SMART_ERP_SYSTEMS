<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(){
        return view('auth.login');
    }


    public function authenticate(Request $request){
       


        $credentials = $request->validate([
    'email' => 'required|email',
    'password' => 'required',
        ]);

    //  dd($credentials, Auth::attempt($credentials));





        if(Auth::attempt($credentials)){

            $request->session()->regenerate();
            $user = Auth::user();

            if($user->status == 0){
                Auth::logout();
                return back()->with('error','Account Inactive');
            }

            switch( $user->role){
                case'admin':
                    return redirect()->route('admin.dashboard');

                case 'trainer':
                    return redirect()->route('trainer.dashboard');
                
                case 'student':
                    return redirect()->route('student.dashboard');
            }
        }
        return back()->with('error','Invalid Credentials');

    }


    public function logout(Request $request){
        Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login')
                     ->with('success', 'Logged out successfully.');
        

    }

}
