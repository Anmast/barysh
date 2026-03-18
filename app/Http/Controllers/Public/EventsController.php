<?php

// ============================================================
// app/Http/Controllers/Public/EventsController.php
// ============================================================

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Event;

class EventsController extends Controller
{
    public function index()
    {
        $events = Event::upcoming()->with('place')->paginate(15);
        return view('events.index', compact('events'));
    }

    public function show(string $slug)
    {
        $event = Event::where('slug', $slug)
            ->where('status', 'published')
            ->with('place')
            ->firstOrFail();

        return view('events.show', compact('event'));
    }
}

