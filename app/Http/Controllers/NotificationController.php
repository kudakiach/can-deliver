<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
{
    $user = auth()->user();

    $notifications = $user->notifications()
        ->latest()
        ->paginate(15);

    $unreadCount = $user->unreadNotifications()->count();

    $totalCount = $user->notifications()->count();

    $readCount = $totalCount - $unreadCount;

    return view('admin.notifications.index', compact(
        'notifications',
        'unreadCount',
        'totalCount',
        'readCount'
    ));
}
}
