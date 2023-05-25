<?php

namespace App\Http\Controllers\Admin;

use Auth;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', ['user' => Auth::user()]);
    }

    public function users()
    {
        return view('admin.user.list', ['users' => User::latest()->paginate(10)]);
    }
}
