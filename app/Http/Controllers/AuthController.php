<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Address;
use App\Models\Qualification;
use App\Models\Experience;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{

    public function showRegisterForm()
    {

        if (Auth::check()) {

            $user = Auth::user();


            if ($user->is_admin) {
                return redirect()->route('admin.employees');
            }
            return redirect()->route('profile.show');
        }
        return view('auth.register');
    }

    public function showLoginForm()
    {

        if (Auth::check()) {

            $user = Auth::user();


            if ($user->is_admin) {
                return redirect()->route('admin.employees');
            }
            return redirect()->route('profile.show');
        }
        return view('auth.login');
    }
    public function register(Request $request)
    {
        $request->validate(
            [
                'name'  => 'required|string|max:255',
                'email' => 'required|email|unique:users',
                'password' => 'required|string|min:6|confirmed',
                'dob' => 'required|date|after_or_equal:1980-01-01|before_or_equal:' . now()->subYears(18)->format('Y-m-d'),

                'profile_picture' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

                'qualifications.*' => 'nullable|string|max:255|regex:/^(?=.*abc).+$/',
                'experiences.*' => 'nullable|string|max:255',

                'permanent_line1' => 'nullable|string|max:255',
                'permanent_line2' => 'nullable|string|max:255',
                'permanent_city'  => 'nullable|string|max:255',
                'permanent_state' => 'nullable|string|max:255',
                'current_line1'   => 'nullable|string|max:255',
                'current_line2'   => 'nullable|string|max:255',
                'current_city'    => 'nullable|string|max:255',
                'current_state'   => 'nullable|string|max:255',
            ],
            [

                'name.required' => 'Please enter your full name.',
                'name.string'   => 'Name must contain only letters.',
                'name.max'      => 'Name cannot exceed 255 characters.',



                'email.required' => 'Email address is required.',
                'email.email'    => 'Please enter a valid email address.',
                'email.unique'   => 'This email is already registered.',


                'password.required'   => 'Password is mandatory.',
                'password.min'        => 'Password must be at least 6 characters long.',
                'password.confirmed'  => 'Password confirmation does not match.',


                'dob.required' => 'Age is required.',
                'dob.date'  => 'Age must be a valid date.',
                'dob.before_or_equal' => 'You must be at least 18 years old to register.',


                'profile_picture.image' => 'Profile picture must be an image file.',
                'profile_picture.mimes' => 'Only JPG, JPEG, and PNG formats are allowed.',
                'profile_picture.max'   => 'Image size must not exceed 2MB.',


                'qualifications.*.string' => 'Each qualification must be valid text.',
                'qualifications.*.max'    => 'Each qualification must not exceed 255 characters.',
                'qualifications.*.regex' => 'Pattern not match',

                'experiences.*.string' => 'Each experience must be valid text.',
                'experiences.*.max'    => 'Each experience must not exceed 255 characters.',


                'permanent_line1.max' => 'Permanent address line 1 is too long.',
                'permanent_line2.max' => 'Permanent address line 2 is too long.',
                'permanent_city.max'  => 'Permanent city name is too long.',
                'permanent_state.max' => 'Permanent state name is too long.',


                'current_line1.max' => 'Current address line 1 is too long.',
                'current_line2.max' => 'Current address line 2 is too long.',
                'current_city.max'  => 'Current city name is too long.',
                'current_state.max' => 'Current state name is too long.',
            ]
        );
        $path = null;

        if ($request->hasFile('profile_picture')) {
            $path = $request->file('profile_picture')->store('profile_pictures', 'public');
        }

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'dob'      => $request->dob,
            'profile_picture' => $path,
        ]);



        Address::create([
            'user_id' => $user->id,
            'type'    => 'permanent',
            'line1'   => $request->permanent_line1,
            'line2'   => $request->permanent_line2,
            'city'    => $request->permanent_city,
            'state'   => $request->permanent_state,
        ]);

        Address::create([
            'user_id' => $user->id,
            'type'    => 'current',
            'line1'   => $request->current_line1,
            'line2'   => $request->current_line2,
            'city'    => $request->current_city,
            'state'   => $request->current_state,
        ]);
        if ($request->qualifications) {
            foreach ($request->qualifications as $q) {
                if ($q) {
                    Qualification::create([
                        'user_id' => $user->id,
                        'title'   => $q,
                    ]);
                }
            }
        }


        if ($request->experiences) {
            foreach ($request->experiences as $e) {
                if ($e) {
                    Experience::create([
                        'user_id' => $user->id,
                        'title'   => $e,
                    ]);
                }
            }
        }

        Auth::login($user);
        return redirect()->route('profile.show');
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

        //         if (Auth::attempt($credentials)) {
        //     $request->session()->regenerate();
        //     return redirect()->route('profile.show');
        // }

        $user = User::where('email', $credentials['email'])->first();

        if ($user && Hash::check($credentials['password'], $user->password)) {

            if ($user->is_admin) {
                return redirect()->route('admin.login')
                    ->with('msg', 'Please login from Admin Panel');
            }


            Auth::login($user);
            $request->session()->regenerate();

            return redirect()->route('profile.show');
        }

        return back()->withErrors([
            'email' => 'Invalid credentials.',
        ]);
    }


    public function profile()
    {
        return "profile";
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    // public function search(Request $request)
    // {

    //     $employees = User::where('is_admin', 0)->where('name', 'like', "%{$request->search}%")->get();
    //     return view('admin.employees', compact('employees'));
    // }
}
