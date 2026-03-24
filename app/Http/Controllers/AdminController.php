<?php

namespace App\Http\Controllers;

use App\Models\Artisan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalArtisans = Artisan::count();
        $pendingArtisans = Artisan::where('status', 'pending')->count();
        $approvedArtisans = Artisan::where('status', 'approved')->count();
        $rejectedArtisans = Artisan::where('status', 'rejected')->count();
        $totalCustomers = User::where('role', 'customer')->count();

        return view('admin.dashboard', compact(
            'totalArtisans',
            'pendingArtisans',
            'approvedArtisans',
            'rejectedArtisans',
            'totalCustomers'
        ));
    }

    public function pendingArtisans()
    {
        $artisans = Artisan::with('user')
            ->where('status', 'pending')
            ->latest()
            ->paginate(10);

        return view('admin.pending-artisans', compact('artisans'));
    }

    public function showArtisan(Artisan $artisan)
    {
        $artisan->load(['user', 'artisanSkills.skill']);
        return view('admin.artisan-detail', compact('artisan'));
    }

    public function approveArtisan(Request $request, Artisan $artisan)
    {
        $request->validate([
            'message' => 'nullable|string|max:1000',
        ]);

        $artisan->update([
            'status' => 'approved',
            'nin_verified' => true,
            'phone_verified' => true,
            'rejection_reason' => null,
        ]);

        // Send approval email to artisan
        // Mail::to($artisan->user->email)->send(new ArtisanApproved($artisan, $request->message));

        return redirect()->back()->with('success', 'Artisan has been approved successfully.');
    }

    public function rejectArtisan(Request $request, Artisan $artisan)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $artisan->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
        ]);

        // Send rejection email to artisan
        // Mail::to($artisan->user->email)->send(new ArtisanRejected($artisan, $request->rejection_reason));

        return redirect()->back()->with('success', 'Artisan has been rejected.');
    }

    public function allArtisans(Request $request)
    {
        $query = Artisan::with('user');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search by name or business name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%");
                })
                ->orWhere('business_name', 'like', "%{$search}%");
            });
        }

        $artisans = $query->latest()->paginate(10);

        return view('admin.all-artisans', compact('artisans'));
    }

    public function customers()
    {
        $customers = User::where('role', 'customer')
            ->latest()
            ->paginate(10);

        return view('admin.customers', compact('customers'));
    }

    public function deleteArtisan(Artisan $artisan)
    {
        // Delete associated user account if needed, or just the artisan profile?
        // Usually, deleting the artisan profile involves deleting the user or downgrading them.
        // For now, let's delete the artisan profile and the user to be clean, or just the artisan profile.
        // IF we delete the artisan profile, the user becomes a regular user (if role is updated) or just user without artisan profile.
        // Let's assume full deletion for "CRUD" on artisans effectively means removing them from the platform.
        
        $user = $artisan->user;
        $artisan->delete();
        
        // Optionally delete the user too, or keep them as customer. 
        // Let's keep them as user but maybe update role if they were 'artisan' role.
        if ($user->role === 'artisan') {
            $user->update(['role' => 'customer']);
        }

        return redirect()->back()->with('success', 'Artisan deleted successfully.');
    }

    public function deleteCustomer(User $user)
    {
        // Ensure we don't delete admins or ourselves
        if ($user->role === 'admin') {
            return redirect()->back()->with('error', 'Cannot delete admin users.');
        }

        $user->delete();

        return redirect()->back()->with('success', 'Customer deleted successfully.');
    }

    public function editArtisan(Artisan $artisan)
    {
        $artisan->load(['user', 'artisanSkills.skill']);
        return view('admin.edit-artisan', compact('artisan'));
    }

    public function updateArtisan(Request $request, Artisan $artisan)
    {
        $request->validate([
            'business_name' => 'nullable|string|max:255',
            'location' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'status' => 'required|in:pending,approved,rejected,suspended',
        ]);

        $artisan->update($request->only(['business_name', 'location', 'bio', 'status']));

        // Also update user name if provided
        if ($request->filled('name')) {
            $artisan->user->update(['name' => $request->name]);
        }

        return redirect()->route('admin.artisans')->with('success', 'Artisan updated successfully.');
    }

    public function editCustomer(User $user)
    {
        if ($user->role === 'admin') {
            return redirect()->back()->with('error', 'Cannot edit admin users.');
        }

        return view('admin.edit-customer', compact('user'));
    }

    public function updateCustomer(Request $request, User $user)
    {
        if ($user->role === 'admin') {
            return redirect()->back()->with('error', 'Cannot edit admin users.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'status' => 'nullable|in:active,inactive',
        ]);

        $user->update($request->only(['name', 'email', 'phone', 'status']));

        return redirect()->route('admin.customers')->with('success', 'Customer updated successfully.');
    }

    public function bookings()
    {
        $bookings = \App\Models\Booking::with(['customer', 'artisan.user'])
            ->latest()
            ->paginate(15);

        return view('admin.bookings', compact('bookings'));
    }
}
