<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $req)
    {
        $req->validate([
            'name'=>'required',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|min:6',
            'role'=>'required|in:teacher,student'
        ]);

        $user = User::create([
            'name'=>$req->name,
            'email'=>$req->email,
            'password'=>$req->password,
            'role'=>$req->role
        ]);

        auth()->login($user);
        return redirect('/dashboard');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $req)
    {
        $req->validate([
            'email'=>'required|email',
            'password'=>'required'
        ]);

        if(auth()->attempt($req->only('email','password'))){
            return redirect('/dashboard');
        }
        return back()->with('error','Invalid email or password');
    }

    public function logout()
    {
        auth()->logout();
        return redirect('/login');
    }
}
