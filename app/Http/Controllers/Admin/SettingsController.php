<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\ContactMessage;
use App\Models\Motor;
use App\Models\User;

class SettingsController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => User::count(),
            'motors' => Motor::count(),
            'applications' => Application::count(),
            'unread_messages' => ContactMessage::where('is_read', false)->count(),
        ];

        return view('admin.settings', compact('stats'));
    }
}
