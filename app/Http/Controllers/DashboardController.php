<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Item;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $data = [];

        if ($user->role == 'admin') {
            $data = [
                'total_users' => User::count(),
                'total_items' => Item::count(),
                'total_borrowings' => Borrowing::count(),
                'pending_borrowings' => Borrowing::where('status', 'pending')->count(),
                'active_borrowings' => Borrowing::whereIn('status', ['approved', 'partially_returned'])->count(),
                'recent_borrowings' => Borrowing::with('user')->latest()->take(5)->get(),
                'low_stock_items' => Item::where('available_stock', '<', 5)->get(),
            ];
        } elseif ($user->role == 'officer') {
            $data = [
                'pending_borrowings' => Borrowing::where('status', 'pending')->count(),
                'active_borrowings' => Borrowing::whereIn('status', ['approved', 'partially_returned'])->count(),
                'today_returns' => Borrowing::whereDate('expected_return_date', today())
                    ->whereIn('status', ['approved', 'partially_returned'])
                    ->count(),
                'overdue_borrowings' => Borrowing::where('expected_return_date', '<', today())
                    ->whereIn('status', ['approved', 'partially_returned'])
                    ->count(),
                'recent_borrowings' => Borrowing::with('user')
                    ->where('status', 'pending')
                    ->latest()
                    ->take(5)
                    ->get(),
            ];
        } else {
            $data = [
                'my_borrowings' => Borrowing::where('user_id', $user->id)->count(),
                'pending_borrowings' => Borrowing::where('user_id', $user->id)
                    ->where('status', 'pending')
                    ->count(),
                'active_borrowings' => Borrowing::where('user_id', $user->id)
                    ->whereIn('status', ['approved', 'partially_returned'])
                    ->count(),
                'recent_borrowings' => Borrowing::where('user_id', $user->id)
                    ->latest()
                    ->take(5)
                    ->get(),
            ];
        }

        return view('dashboard', $data);
    }

    public function notifications()
    {
        // Notifikasi untuk user
        $notifications = auth()->user()->unreadNotifications ?? [];
        return view('notifications.index', compact('notifications'));
    }

    public function markAsRead(Request $request)
    {
        auth()->user()->unreadNotifications->markAsRead();
        return back()->with('success', 'Notifikasi telah ditandai sebagai dibaca.');
    }
}