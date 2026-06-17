<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function registerShow()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // Validation/Validation Quickstart/Writing the Validation Logic
        $validate = $request->validate([
            'full_name' => ['required', 'regex:/^[А-Яа-яЁё\s]+$/u'],
            'email' => ['required', 'unique:users,email'],
            'phone' => ['required', 'regex:/^8\(\d{3}\)\d{3}-\d{2}-\d{2}$/', 'unique:users,phone'],
            'login' => ['required', 'regex:/^[A-Za-z0-9]+$/', 'min:6', 'unique:users,login'],
            'password' => ['required', 'min:8'],
        ]);

        // Eloquent:Getting Started/Inserting/Mass Assignment
        $user = User::create([
            'full_name' => $validate['full_name'],
            'email' => $validate['email'],
            'phone' => $validate['phone'],
            'login' => $validate['login'],
            'password' => Hash::make($validate['password']),
            'role' => 'user',
        ]);

        // Authentication/Manually/Other Authentication Methods
        Auth::login($user);

        return redirect('/')->with('success', 'Вы успешно зарегистрировались!');
    }

    public function loginShow()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        //Authentication/Manually Authenticating Users
        $creds = $request->validate([
            'login' => ['required'],
            'password' => ['required'],
        ]);

        if (!Auth::attempt($creds)) {
            return back()->withErrors([
                'login' => 'Неверные данные в логине или пароле',
            ])->onlyInput('login');
        }

        $request->session()->regenerate();

        if (Auth::user()->role === 'admin') {
            return redirect('/admin')->with('success', 'Вы успешно вошли как админ!');
        }

        return redirect('/')->with('success', 'Вы успешно вошли!');
    }

    public function logout(Request $request)
    {
        //Authentication/Logging Out
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Вы успешно вышли!');
    }
}
