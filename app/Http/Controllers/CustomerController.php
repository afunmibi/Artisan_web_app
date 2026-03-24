<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Booking;

class CustomerController extends Controller
{


    /**
     * Display customer dashboard
     */
    public function dashboard()
    {
        $user = Auth::user();
        
        // Get booking statistics
        $totalBookings = Booking::where('customer_id', $user->id)->count();
        $pendingBookings = Booking::where('customer_id', $user->id)->where('status', 'pending')->count();
        $confirmedBookings = Booking::where('customer_id', $user->id)->where('status', 'confirmed')->count();
        $completedBookings = Booking::where('customer_id', $user->id)->where('status', 'completed')->count();
        
        // Get recent bookings
        $recentBookings = Booking::where('customer_id', $user->id)
            ->with(['artisan.user', 'artisan.skills'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('customer.dashboard', compact(
            'totalBookings',
            'pendingBookings', 
            'confirmedBookings',
            'completedBookings',
            'recentBookings'
        ));
    }
}
