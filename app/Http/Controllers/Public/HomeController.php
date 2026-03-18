<?php
// ============================================================
// app/Http/Controllers/Public/HomeController.php
// ============================================================

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Ad;
use App\Models\Event;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'featured_post'   => Post::featured()->with('category')->first(),
            'latest_posts'    => Post::published()->with('category')->where('is_featured', false)->limit(4)->get(),
            'latest_ads'      => Ad::approved()->with('category')->limit(5)->get(),
            'upcoming_events' => Event::upcoming()->with('place')->limit(3)->get(),
        ]);
    }
}
