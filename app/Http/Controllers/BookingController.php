<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Artisan;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{


    /**
     * Store a new booking request
     */
    public function store(Request $request)
    {
        $request->validate([
            'artisan_id' => 'required|exists:artisans,id',
            'service_type' => 'required|string|max:255',
            'booking_date' => 'required|date|after:today',
            'booking_time' => 'required|date_format:H:i',
            'description' => 'required|string|max:1000',
        ]);

        // Check if artisan is available
        $artisan = Artisan::findOrFail($request->artisan_id);
        
        // Check for existing bookings at the same time
        $existingBooking = Booking::where('artisan_id', $artisan->id)
            ->where('booking_date', $request->booking_date)
            ->where('booking_time', $request->booking_time)
            ->whereIn('status', ['pending', 'confirmed'])
            ->first();

        if ($existingBooking) {
            return back()->with('error', 'This artisan is already booked at the selected time. Please choose a different time.');
        }

        // Create booking
        $booking = Booking::create([
            'customer_id' => Auth::id(),
            'artisan_id' => $artisan->id,
            'service_type' => $request->service_type,
            'booking_date' => $request->booking_date,
            'booking_time' => $request->booking_time,
            'description' => $request->description,
            'status' => 'pending',
        ]);

        return redirect()->route('customer.bookings')
            ->with('success', 'Booking request sent successfully! The artisan will review and confirm your booking.');
    }

    /**
     * Display all bookings for the logged-in customer
     */
    public function index()
    {
        $bookings = Booking::where('customer_id', Auth::id())
            ->with(['artisan.user', 'artisan.skills'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('customer.bookings', compact('bookings'));
    }

    /**
     * Show booking details
     */
    public function show(Booking $booking)
    {
        // Check if user owns this booking
        if ($booking->customer_id !== Auth::id()) {
            abort(403);
        }

        $booking->load(['artisan.user', 'artisan.skills']);

        return view('customer.booking-details', compact('booking'));
    }

    /**
     * Cancel a booking
     */
    public function cancel(Booking $booking)
    {
        // Check if user owns this booking
        if ($booking->customer_id !== Auth::id()) {
            abort(403);
        }

        // Only allow cancellation of pending or confirmed bookings
        if (!in_array($booking->status, ['pending', 'confirmed'])) {
            return back()->with('error', 'This booking cannot be cancelled.');
        }

        $booking->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'cancelled_by' => 'customer',
        ]);

        return back()->with('success', 'Booking cancelled successfully.');
    }

    /**
     * Add review to completed booking
     */
    public function addReview(Request $request, Booking $booking)
    {
        // Check if user owns this booking
        if ($booking->customer_id !== Auth::id()) {
            abort(403);
        }

        // Check if booking is completed
        if ($booking->status !== 'completed') {
            return back()->with('error', 'You can only review completed bookings.');
        }

        // Check if review already exists
        if ($booking->review) {
            return back()->with('error', 'You have already reviewed this booking.');
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:500',
        ]);

        $booking->review()->create([
            'customer_id' => Auth::id(),
            'artisan_id' => $booking->artisan_id,
            'booking_id' => $booking->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        // Update artisan's average rating
        $artisan = $booking->artisan;
        $avgRating = $artisan->reviews()->avg('rating') ?: 0;
        $artisan->update(['average_rating' => $avgRating]);

        return back()->with('success', 'Review submitted successfully!');
    }

    /**
     * Display artisan's calendar for booking
     */
    public function calendar($artisanId)
    {
        $artisan = Artisan::findOrFail($artisanId);
        
        // Get existing bookings for this artisan
        $bookings = Booking::where('artisan_id', $artisanId)
            ->whereIn('status', ['pending', 'confirmed'])
            ->get(['booking_date', 'booking_time']);

        $bookedSlots = $bookings->map(function($booking) {
            return [
                'date' => $booking->booking_date->format('Y-m-d'),
                'time' => $booking->booking_time->format('H:i'),
            ];
        });

        return response()->json($bookedSlots);
    }
    /**
     * Display all bookings for the logged-in artisan
     */
    public function artisanIndex()
    {
        $user = Auth::user();
        
        if (!$user->artisan) {
            return redirect()->route('artisan.registration');
        }

        $bookings = Booking::where('artisan_id', $user->artisan->id)
            ->with(['customer']) 
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // We need to confirm the relationship name on Booking model for 'customer'.
        // In store() method: 'customer_id' => Auth::id()
        // So likely: public function customer() { return $this->belongsTo(User::class, 'customer_id'); }
        
        return view('artisan.bookings', compact('bookings'));
    }
}
