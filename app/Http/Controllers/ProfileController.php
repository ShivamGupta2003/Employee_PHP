<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Address;
use App\Models\Qualification;
use App\Models\Experience;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PhpParser\Node\Expr\Print_;

class ProfileController extends Controller
{


    public function show($id = null)
    {
        if ($id) {

            $user = User::with([
                'qualifications',
                'experiences',
                'permanentAddress',
                'currentAddress'
            ])->findOrFail($id);
        } else {

            $user = Auth::user()->load([
                'qualifications',
                'experiences',
                'permanentAddress',
                'currentAddress'
            ]);
            return view('profile.show', compact('user'));
        }

        return view('admin.show', compact('user'));
    }

    // User::with('qualifications')->find($id);



    public function updates()
    {
        $users = User::whereNotNull('dob')
            ->orderBy('dob', 'desc')
            ->skip(1)
            ->take(1)
            ->get();


        // $users = User::whereDate('dob', '>', '2002-11-17')->get();

        // foreach ($users as $u) {
        //     $u->dob = '2002-11-11';
        //     $u->save();
        // }

        // $users = User::whereDate('dob', '>', '2002-11-10')->get();
        // // $users = User::all();

        // error_log(print_r($users->toArray(), true));



        return response()->json([
            'status' => $users->isNotEmpty()  ? 'success' : 'error',
            'message' => $users->isNotEmpty()  ? $users : 'No second DOB found',
        ]);
    }




    public function update(Request $request)
    {


        $user = Auth::user();

        // if ($user->is_admin) {
        //     $user = User::findorfail($id);
        // }

        $request->validate([
            'name' => 'required|string|max:255',
            'dob'  => 'required|date',
            'profile_picture' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'qualifications.*' => 'nullable|string|max:255',
            'experiences.*'    => 'nullable|string|max:255',
        ]);

        $user->name = $request->name;
        $user->dob  = $request->dob;

        if ($request->hasFile('profile_picture')) {
            $path = $request->file('profile_picture')->store('profile_pictures', 'public');
            $user->profile_picture = $path;
        }

        $user->save();


        $permanent = $user->permanentAddress ?: new Address();
        $permanent->user_id = $user->id;
        $permanent->type = 'permanent';
        $permanent->line1 = $request->permanent_line1;
        $permanent->line2 = $request->permanent_line2;
        $permanent->city  = $request->permanent_city;
        $permanent->state = $request->permanent_state;
        $permanent->save();


        $current = $user->currentAddress ?: new Address();
        $current->user_id = $user->id;
        $current->type = 'current';
        $current->line1 = $request->current_line1;
        $current->line2 = $request->current_line2;
        $current->city  = $request->current_city;
        $current->state = $request->current_state;
        $current->save();

        $user->qualifications()->delete();
        if ($request->qualifications) {
            foreach ($request->qualifications as $q) {
                if ($q) {
                    $user->qualifications()->create(['title' => $q]);
                }
            }
        }

        $user->experiences()->delete();
        if ($request->experiences) {
            foreach ($request->experiences as $e) {
                if ($e) {
                    $user->experiences()->create(['title' => $e]);
                }
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Profile updated successfully',
            'name' => $user->name,
            'image' => $user->profile_picture
                ? asset('storage/' . $user->profile_picture)
                : null
        ]);
    }


    // public function pshow($id)
    // {
    //     $user = User::findorfail($id);
    //     return view('admin.update', compact('user'));
    // }
}
