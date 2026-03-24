<?php

namespace App\Http\Controllers;

use App\Models\Artisan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ArtisanProfileController extends Controller
{
    public function create()
    {
        $user = Auth::user();
        
        if ($user->artisan) {
            return redirect()->route('artisan.dashboard');
        }
        
        return view('artisan.registration');
    }

    public function store(Request $request)
    {
        $request->validate([
            'business_name' => ['required', 'string', 'max:255'],
            'nin_number' => ['required', 'string', 'max:20'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'location' => ['required', 'string', 'max:255'],
            'profile_image' => ['nullable', 'image', 'max:2048', 'mimes:jpeg,jpg,png'],
        ]);

        $user = Auth::user();
        
        $profileImagePath = null;
        if ($request->hasFile('profile_image')) {
            $profileImagePath = $request->file('profile_image')->store('profile-images', 'public');
        }

        $artisan = Artisan::create([
            'user_id' => $user->id,
            'business_name' => $request->business_name,
            'nin_number' => $request->nin_number,
            'bio' => $request->bio,
            'location' => $request->location,
            'profile_image' => $profileImagePath,
            'status' => 'pending',
        ]);

        return redirect()->route('artisan.skills')
            ->with('success', 'Your profile has been submitted for verification. Please complete your skills information.');
    }

    public function show()
    {
        $user = Auth::user();
        $artisan = $user->artisan;
        
        return view('artisan.profile', compact('artisan'));
    }

    public function skills()
    {
        $user = Auth::user();
        $artisan = $user->artisan;
        
        if (!$artisan) {
            return redirect()->route('artisan.registration');
        }
        
        return view('artisan.skills', compact('artisan'));
    }

    public function storeSkills(Request $request)
    {
        $user = Auth::user();
        $artisan = $user->artisan;
        
        if (!$artisan) {
            return redirect()->route('artisan.registration');
        }

        $request->validate([
            'skill_id.*' => ['required', 'exists:skills,id'],
            'price_per_service.*' => ['required', 'numeric', 'min:0'],
            'experience_years.*' => ['required', 'integer', 'min:0', 'max:50'],
            'description.*' => ['nullable', 'string', 'max:500'],
            'is_active.*' => ['boolean'],
        ]);

        // Remove existing skills for this artisan
        $artisan->artisanSkills()->delete();

        // Create new skills
        $skillIds = $request->input('skill_id');
        $prices = $request->input('price_per_service');
        $experiences = $request->input('experience_years');
        $descriptions = $request->input('description');
        $isActive = $request->input('is_active');

        if (is_array($skillIds)) {
            foreach ($skillIds as $index => $skillId) {
                $artisan->artisanSkills()->create([
                    'skill_id' => $skillId,
                    'price_per_service' => $prices[$index] ?? 0,
                    'experience_years' => $experiences[$index] ?? 0,
                    'description' => $descriptions[$index] ?? null,
                    'is_active' => isset($isActive[$index]) ? 1 : 0,
                ]);
            }
        }

        return redirect()->route('artisan.dashboard')
            ->with('success', 'Your skills have been saved successfully!');
    }

    public function edit()
    {
        $user = Auth::user();
        $artisan = $user->artisan;
        
        if (!$artisan) {
            return redirect()->route('artisan.registration');
        }
        
        return view('artisan.edit', compact('artisan'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $artisan = $user->artisan;
        
        if (!$artisan) {
            return redirect()->route('artisan.registration');
        }

        $request->validate([
            'business_name' => ['required', 'string', 'max:255'],
            'nin_number' => ['required', 'string', 'max:20'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'location' => ['required', 'string', 'max:255'],
            'profile_image' => ['nullable', 'image', 'max:2048', 'mimes:jpeg,jpg,png'],
        ]);
        
        $data = [
            'business_name' => $request->business_name,
            'nin_number' => $request->nin_number,
            'bio' => $request->bio,
            'location' => $request->location,
        ];

        if ($request->hasFile('profile_image')) {
            // Delete old image if exists
            if ($artisan->profile_image) {
                Storage::disk('public')->delete($artisan->profile_image);
            }
            $data['profile_image'] = $request->file('profile_image')->store('profile-images', 'public');
        }

        $artisan->update($data);

        return redirect()->route('artisan.profile')
            ->with('success', 'Profile updated successfully!');
    }
}
