<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthenticationController extends Controller
{
    public function register(){
        return view("register");
    }

    public function login(){
        return view("login");
    }

    public function signup(Request $req){
        $req->validate([
            'name' => 'required',
            'email' => 'required|unique:users',
            'phone' => 'required',
            'address' => 'required',
            'password' => 'required|min:6',
        ]);

        $data['name'] = $req->name;
        $data['email'] = $req->email;
        $data['phone'] = $req->phone;
        $data['address'] = $req->address;
        $data['password'] = Hash::make($req->password);

        User::create($data);
        return redirect()->route('login');
    }

    public function loginCheck(Request $req){
        
        if(Auth::attempt(["email"=>$req->email, "password"=>$req->password])){

            if(Auth::user()->isAdmin === 0){
                return redirect()->route("home");
            }else{
                return redirect()->route("admin");
            }

        }else{
            return redirect()->back();
        }
    }

    public function logout(){
        Auth::logout();

        return redirect()->route('login');
    }
}
