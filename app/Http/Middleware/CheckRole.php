<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (Auth::guest()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // simpan ke session
        $request->session()->put('jabatan', $user->role->name);
        $request->session()->put('anggota_id', $user->id);

        // cek role
        $roles = explode('|', $role);
        if (!in_array($user->role->name, $roles)) {
            abort(403);
        }

     

        return $next($request);
    }
}
