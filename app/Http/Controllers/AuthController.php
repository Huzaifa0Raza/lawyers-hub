<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;


class AuthController extends Controller
{
    // Show the registration form
    public function showRegisterForm()
    {
        return view('register');
    }

    // Handle registration
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|in:client,lawyer', 
        ]);



        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->role = $request->role;
        $user->save();

        return redirect('login');
        
        //Auth::login($user);//
        //$request->session()->regenerate();//



        //return match ($user->role) {//
          //  'client' => redirect()->route('client.dashboard'),//
            //'lawyer' => redirect()->route('lawyer.dashboard'),//
        //};//
    }

    // Show the login form
    public function showLoginForm()
    {
        return view('login');
    }

    // Handle login
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'This email is not registered.',
            ])->onlyInput('email');
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'password' => 'Wrong password.',
            ])->onlyInput('email');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return match ($user->role){
            'client' => redirect()->route('client.dashboard'),
            'lawyer' => redirect()->route('lawyer.dashboard'),
            default => redirect('/home'),

        };
    }

    public function logout(Request $request)
{
    // User logout
    Auth::logout();

    // Puray session ka data delete
    Session::flush();

    // Security ke liye session invalidate + token regenerate
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    // Redirect to login
    return redirect('/login')->with('success', 'You have been logged out successfully.');
    }

}