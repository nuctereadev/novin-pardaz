<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'messages' => ContactMessage::latest()->take(6)->get(),
            'unread' => ContactMessage::where('is_read', false)->count(),
            'total' => ContactMessage::count(),
        ]);
    }
}
