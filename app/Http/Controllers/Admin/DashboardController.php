<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;  // Asumsi model User ada

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_paths' => 3,  // Bisa diganti dengan model LearningPath nanti
        ];
        return view('admin.dashboard', $stats);
    }
}
