<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthenticationController extends Controller
{
    public function login(Request $request){
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = [
            'email' => $request->email,
            'password' => $request->password
        ];

        $remember = $request->boolean('remember');

        if(Auth::attempt($credentials, $remember) == true){
            $request->session()->regenerate();
            if(Auth::user()->role == 'admin'){
                return redirect()->route('home_admin');
            }else{
                return redirect()->route('home_customer');
            }
        }else{
            return redirect()->back()->withErrors([
                'email' => 'Invalid Credentials! Log In with Registered Email and Password',
                'password' => 'Invalid Credentials! Log In with Registered Email and Password'
            ]);
        }
    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home_guest');
    }

    public function register_logic(Request $request){
        $request->validate([
            'name' => 'required|min:5',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'gender' => 'required',
            'date_of_birth' => 'required|date_format:Y-m-d|before:-' . 13 . ' years',
        ]);

        DB::table('users')->insert([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'gender' => $request->gender,
            'date_of_birth' => $request->date_of_birth,
            'remember_token' => NULL
        ]);

        return redirect()->route('login_page')->with('success', 'Registration successful, please log in');
    }

    public function showLogin()
    {
        return view('Authentication.login');
    }

    public function showRegister()
    {
        return view('Authentication.register');
    }
}
