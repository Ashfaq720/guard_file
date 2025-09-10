<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Admin extends Controller
{
    public function dashboard()
    {
        $data = [
            'title' => 'Admin Dashboard',
            'welcome_message' => 'Welcome to Admin Panel'
        ];

        return view('admin.dashboard', $data);
    }
}
