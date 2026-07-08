<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class ProfileController extends Controller
{
    public function index()
    {
        return view('profile', [
            'user' => Auth::user()
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect('/profile')->with('error', 'User belum login');
        }

        $request->validate([
            'name' => 'required',
            'nip' => 'nullable',
            'photo' => 'nullable|image'
        ]);

        $user->name = $request->name;
        $user->nip = $request->nip;

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $filename);
            $user->photo = $filename;
        }

        $user->save();

        return redirect('/profile')->with('success', 'Profile berhasil diupdate');
    }
}