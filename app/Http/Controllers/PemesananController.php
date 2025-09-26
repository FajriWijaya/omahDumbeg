<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class PemesananController extends Controller
{
    public function index()
    {
        $pelanggan = User::with('orders')->where('role_id', 3)
        ->whereHas('orders', function ($query) {
            $query->where('user_id', '!=', null);
        })->get();
        return view('dashboard.pemesanan.index', compact('pelanggan'));
    }

    public function show($id)
    {

        $user = User::with('orders')->findOrFail($id);
        dd($user);
        return view('dashboard.pemesanan.show', compact('user'));
    }

    public function create()
    {
        $pelanggan = User::where('role_id', 3)->get();
        return view('dashboard.pemesanan.create', compact('pelanggan'));
    }
}
