<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function create()
    {
        return view('formularios');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role'     => 'required|in:usuario,vendedor',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        // Redirigir según rol
        if ($user->role === 'usuario') {
            return redirect()->route('home')->with('success', 'Bienvenido usuario');
        } elseif ($user->role === 'vendedor') {
            return redirect()->route('dashboard')->with('success', 'Bienvenido vendedor');
        }elseif($user->role === 'perito'){
          return redirect()->route('dashboard')->with('success', 'Bienvenido perito');
        }elseif($user->role === 'administrador'){
          return redirect()->route('dashboard')->with('success', 'Bienvenido administrador');
        }

        return redirect()->route('home');
    }
}

