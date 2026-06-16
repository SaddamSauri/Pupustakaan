<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Profile;

class UserController extends Controller
{
    public function create()
    {
        return view('user.create');
    }

    public function store(Request $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email'=> $request->email,
            'password' => bcrypt('password')
        ]);

        $user->profile()->create([
            'alamat' => $request->alamat,
            'telepon' => $request->telepon,
            'tanggal_lahir' => $request->tanggal_lahir
        ]);

        return back();
    }
    public function profile($id)
    {
        $user = User::with('profile')->findOrFail($id);

        return view('user.profile', compact('user'));
    }
}
