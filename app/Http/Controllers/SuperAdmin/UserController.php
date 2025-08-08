<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->paginate(10);
        return view('super_admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        return view('super_admin.users.show', compact('user'));
    }
}