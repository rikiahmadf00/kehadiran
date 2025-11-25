<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['result'] = User::find(Auth::user()->id);
        return view('profile.form',$data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$id],
        ]);

        if(isset($request->password)){
            $request->validate([
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ]);
        }

        $data = User::find($id);
        $data->name     = $request->name;
        $data->email    = $request->email;
        if(isset($request->password)){
            $data->password = Hash::make($request->password);
        }
        $data->save();

        return redirect()->back()->with('success','Data Berhasil Diubah.');
    }

}
