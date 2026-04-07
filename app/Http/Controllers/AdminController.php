<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function showLoginForm()
    {

        if (Auth::check()) {
            return redirect()->route('admin.employees');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ], [
            'email.required' => 'Email address is required.',
            'email.email'    => 'Please enter a valid email address.',
            'password.required'   => 'Password is mandatory.',
            'password.min'        => 'Password must be at least 6 characters long.',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if ($user && $user->is_admin && Hash::check($credentials['password'], $user->password)) {
            Auth::login($user);
            $request->session()->regenerate();
            return redirect()->route('admin.employees');
        }

        return back()->withErrors([
            'email' => 'Invalid admin credentials.',
        ]);
    }

    public function employees()
    {
        $employees = User::where('is_admin', false)->with('qualifications')->get();


        return view('admin.employees', compact('employees'));
    }


    // public function search(Request $request)
    // {
    //     $search = $request->search;
    //     $employees = User::where('is_admin', false)->where('name', $search)->with('qualifications')->get();


    //     return view('admin.employees', compact('employees'));
    // }


}
