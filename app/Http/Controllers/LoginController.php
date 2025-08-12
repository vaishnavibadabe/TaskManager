<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

// use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{
    public function ValidateUser(Request $request)
    {        
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);
        
        $user = User::where('email', $request->email)->first();
        
        if ($user) {
          
            if ($user->password === md5($request->password)) {
                $user->password = Hash::make($request->password);
                // if($request->captcha != $request->captcha_answer){
                //     return redirect()->route('login.form')->with('error', 'Invalid captcha entered.Please try again.');
                // }
                $user->save();
                Auth::login($user);
                return redirect()->intended('dashboard');
            } else {
                if (Hash::check($request->password, $user->password)) {
                    Auth::login($user);
                    // if($request->captcha != $request->captcha_answer){
                    //     return redirect()->route('login.form')->with('error', 'Invalid captcha entered.Please try again.');
                    // }

                    return redirect()->intended('dashboard');
                }
            }
        }
        else{
            // $key = 'login:' . $request->email;
            // if (RateLimiter::tooManyAttempts($key, 3)) {
            //     $seconds = RateLimiter::availableIn($key);
            //     return response()->json([
            //         'message' => "Too many login attempts. Please try again after " . ceil($seconds / 60) . " minutes."
            //     ], 429);
            // }
            // else{
            //     return redirect()->route('login.form')->with('error', 'Invalid credentials or captcha.');

            // }
        
            // RateLimiter::hit($key, 60);
        }

    
    }
        
    }

