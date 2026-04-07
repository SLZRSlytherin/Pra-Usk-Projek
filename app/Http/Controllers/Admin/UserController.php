<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Menampilkan daftar semua user (pelanggan).
     */
    public function index()
    {
        // Ambil semua data user yang role-nya adalah 'user' (bukan admin)
        $users = User::where('role', 'user')->latest()->get();
        return view('admin.users.index', compact('users'));
    }
}