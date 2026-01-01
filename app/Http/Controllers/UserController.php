<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        // Ambil data user dari database jika diperlukan
        $users = \App\Models\User::all();

        // Kembalikan view, pastikan view users/index.blade.php ada
        return view('users.index', compact('users'));
    }
}
