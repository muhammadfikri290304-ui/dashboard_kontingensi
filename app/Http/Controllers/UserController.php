<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function store(Request $request)
{
    $request->validate([
        'username' => 'required',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:6',
        'role' => 'required'
    ]);

    $user = User::create([
        'username' => $request->username,
        'email' => $request->email,
         'password' => $request->password, // WAJIB HASH
        'role' => $request->role
    ]);

    return response()->json([
        'message' => 'User berhasil ditambahkan',
        'data' => $user
    ]);
}
}
