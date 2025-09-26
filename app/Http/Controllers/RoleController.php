<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class RoleController extends Controller
{
    public function index(){
        $roles = Role::all();
    return view('role.index', compact('roles'));
    }

    public function store(Request $request){
       $request->validate([
           'name' => 'required|string|max:255',
            'description' => 'required|string|max:255'
       ]);

       Role::create($request->all());
       return redirect()->route('dashboard.role.index')->with('success', 'Role berhasil ditambahkan.');
    }

    public function update(Request $request, Role $role){
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255'
        ]);

        $role->update($request->all());
        return redirect()->route('dashboard.role.index')->with('success', 'Role berhasil diupdate.');
    }
    
    public function destroy(Role $role){
        $role->delete();
        return redirect()->route('dashboard.role.index')->with('success', 'Role berhasil dihapus.');
    }

}
