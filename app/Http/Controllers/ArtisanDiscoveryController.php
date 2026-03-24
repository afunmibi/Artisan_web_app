<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Artisan;
use App\Models\Skill;
use App\Models\User;

class ArtisanDiscoveryController extends Controller
{
    /**
     * Display the artisan browsing page
     */
    public function index(Request $request)
    {
        $query = Artisan::where('status', 'approved')
            ->with(['user', 'skills']);

        // Search by artisan name
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('user', function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%");
            });
        }

        // Filter by skill
        if ($request->filled('skill')) {
            $skillId = $request->input('skill');
            $query->whereHas('skills', function($q) use ($skillId) {
                $q->where('skills.id', $skillId);
            });
        }

        // Filter by location
        if ($request->filled('location')) {
            $location = $request->input('location');
            $query->where('location', 'like', "%{$location}%");
        }

        // Filter by minimum rating
        if ($request->filled('min_rating')) {
            $minRating = $request->input('min_rating');
            $query->where('average_rating', '>=', $minRating);
        }

        // Sort options
        $sort = $request->input('sort', 'rating_desc');
        switch ($sort) {
            case 'rating_asc':
                $query->orderBy('average_rating', 'asc');
                break;
            case 'experience_desc':
                $query->orderBy('years_of_experience', 'desc');
                break;
            case 'price_asc':
                $query->orderBy('hourly_rate', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('hourly_rate', 'desc');
                break;
            default: // rating_desc
                $query->orderBy('average_rating', 'desc');
        }

        $artisans = $query->paginate(12);
        $skills = Skill::withCount('artisans')->get();
        $locations = Artisan::where('status', 'approved')
            ->distinct()
            ->pluck('location')
            ->filter();

        return view('artisans.browse', compact('artisans', 'skills', 'locations'));
    }

    /**
     * Display a specific artisan's profile
     */
    public function show($id)
    {
        $artisan = Artisan::where('status', 'approved')
            ->with(['user', 'skills', 'reviews' => function($query) {
                $query->latest()->limit(10);
            }, 'reviews.customer'])
            ->findOrFail($id);

        // Calculate rating distribution
        $ratingDistribution = [
            5 => $artisan->reviews()->where('rating', 5)->count(),
            4 => $artisan->reviews()->where('rating', 4)->count(),
            3 => $artisan->reviews()->where('rating', 3)->count(),
            2 => $artisan->reviews()->where('rating', 2)->count(),
            1 => $artisan->reviews()->where('rating', 1)->count(),
        ];

        return view('artisans.profile', compact('artisan', 'ratingDistribution'));
    }

    /**
     * Display search results page
     */
    public function search(Request $request)
    {
        $searchTerm = $request->input('q');
        
        $artisans = Artisan::where('status', 'approved')
            ->where(function($query) use ($searchTerm) {
                $query->whereHas('user', function($q) use ($searchTerm) {
                    $q->where('first_name', 'like', "%{$searchTerm}%")
                      ->orWhere('last_name', 'like', "%{$searchTerm}%");
                })
                ->orWhereHas('skills', function($q) use ($searchTerm) {
                    $q->where('name', 'like', "%{$searchTerm}%");
                })
                ->orWhere('bio', 'like', "%{$searchTerm}%")
                ->orWhere('location', 'like', "%{$searchTerm}%");
            })
            ->with(['user', 'skills'])
            ->paginate(12);

        $skills = Skill::withCount('artisans')->get();

        return view('artisans.search', compact('artisans', 'skills', 'searchTerm'));
    }

    /**
     * Display artisans by specific skill
     */
    public function bySkill($skillSlug)
    {
        $skill = Skill::where('slug', $skillSlug)->firstOrFail();
        
        $artisans = $skill->artisans()
            ->where('status', 'approved')
            ->with(['user'])
            ->orderBy('average_rating', 'desc')
            ->paginate(12);

        return view('artisans.by-skill', compact('artisans', 'skill'));
    }

    /**
     * Display artisans by location
     */
    public function byLocation($location)
    {
        $artisans = Artisan::where('status', 'approved')
            ->where('location', 'like', "%{$location}%")
            ->with(['user', 'skills'])
            ->orderBy('average_rating', 'desc')
            ->paginate(12);

        return view('artisans.by-location', compact('artisans', 'location'));
    }
}
