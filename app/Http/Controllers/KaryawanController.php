<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Role;

class KaryawanController extends Controller
{
    public function index()
    {
        $karyawan = User::where('role_id', '!=' , 4)
                        ->with('role')
                        ->get();
        $roles = Role::where('id', '!=', 4)->get();

        
        return view('dashboard.karyawan.index', compact('karyawan', 'roles'));
    }

    public function store(Request $request){
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string',
            'phone' => 'required|string|max:15',
            'alamat' => 'required|string|max:255',
            'role_id' => 'required|exists:roles,id',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'phone' => $request->phone,
            'alamat' => $request->alamat,
            'role_id' => $request->role_id,
        ]);
        return redirect()->route('dashboard.karyawan.index')->with('success', 'Karyawan created successfully.');
    }
}
