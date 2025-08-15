<?php

namespace App\Http\Controllers;

use App\Models\register;
use Illuminate\Http\Request;

class clientController extends Controller
{
    public function login(){
        return view('login');
    }

    public function dashboard(){
        return view('dashboard');
    }


    public function home(){
        return view('home');    
    }

    public function index()
    {
        return view('client.dashboardProfile');
    }

    public function store(Request $request){

        $add_user = new Register();
        $add_user->name = $request->name;
        $add_user->role = $request->choose;
        $add_user->password = $request->password;
        $add_user->email = $request->email;
        $add_user->save();
        return redirect('/login');
    }

    
    public function login_user(Request $request){
        $user_find = Register::where('email', $request->email)->first();
        if($user_find && $user_find->password == $request->password){
            session([
                'email' => $user_find->email,
                'name' => $user_find->name,
                'role' => $user_find->role
            ]);
            if(session()->has('role') == 'admin'){
                return redirect('/dashboard');
            }else{
                return redirect('/home');
            }
        }
        else{
            return redirect('/login');
        }
    }


    public function profile() {
        // dd('it is run');
        return view('client.profile');
    }

    public function appointments() {
        return view('client.appointments');
    }

    public function inquiries() {
        return view('client.inquiries');
    }

    public function causeList() {
        return view('client.cause-list');
    }

    public function documents() {
        return view('client.documents');
    }

    public function changePassword() {
        return view('client.change-password');
    }
    
}