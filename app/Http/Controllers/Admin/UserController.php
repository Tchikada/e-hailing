<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        // Fetch all users to display
        $users = User::all();

        // Pass users to the view
        return view('admin.users.index', compact('users'));
    }

    // You can add more methods like create, store, edit, update, delete here later
}
