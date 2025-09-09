<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Admin extends Controller
{
    // Admin dashboard page
    public function dashboard()
    {
        // এখানে আপনি যেকোনো data পাঠাতে পারেন view-এ
        $data = [
            'title' => 'Admin Dashboard',
            'welcome_message' => 'Welcome to Admin Panel'
        ];

        return view('admin.dashboard', $data);
    }
}
