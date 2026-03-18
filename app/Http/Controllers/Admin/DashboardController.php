<?php 
// ============================================================
// app/Http/Controllers/Admin/DashboardController.php
// ============================================================

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Ad;
use App\Models\Place;
use App\Models\Event;
use App\Models\NewsSubmission;

class DashboardController extends Controller
{
    public function index()
    {
        $user  = auth()->user();
        $stats = [];
        $pending_ads         = collect();
        $draft_posts         = collect();
        $pending_submissions = collect();
    
        if ($user->isAdmin() || $user->canAccess('news', 'can_view')) {
            $stats['posts_total'] = \App\Models\Post::count();
            $stats['posts_draft'] = \App\Models\Post::where('status', 'draft')->count();
            $stats['submissions_pending'] = NewsSubmission::where('status', 'pending')->count();
            $draft_posts = \App\Models\Post::where('status', 'draft')
                ->with(['author', 'category'])->limit(5)->get();
            $pending_submissions = NewsSubmission::where('status', 'pending')
                ->with('user')->limit(5)->get();
        }
    
        if ($user->isAdmin() || $user->canAccess('ads', 'can_view')) {
            $stats['ads_pending'] = \App\Models\Ad::pending()->count();
            $stats['ads_total']   = \App\Models\Ad::where('status', 'approved')->count();
            $pending_ads = \App\Models\Ad::pending()->with('category')->limit(5)->get();
        }
    
        if ($user->isAdmin() || $user->canAccess('places', 'can_view')) {
            $stats['places_total'] = \App\Models\Place::count();
        }
    
        if ($user->isAdmin() || $user->canAccess('events', 'can_view')) {
            $stats['events_upcoming'] = \App\Models\Event::upcoming()->count();
        }
    
        return view('admin.dashboard', compact('stats', 'pending_ads', 'draft_posts', 'pending_submissions'));
    }
}