<?php

// ============================================================
// app/Http/Controllers/Public/PlacesController.php
// ============================================================

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Place;
use App\Models\Category;

class PlacesController extends Controller
{
   public function index()
    {
        $query = Place::active()->with('category');
    
        if (request('category')) {
            $query->whereHas('category', fn($q) =>
                $q->where('slug', request('category'))
            );
        }
    
        $places     = $query->orderBy('name')->get();
        $categories = Category::ofType('places')->get();
    
        $mapPlaces = $places->whereNotNull('lat')->whereNotNull('lng')
            ->map(fn($p) => [
                'id'   => $p->id,
                'name' => $p->name,
                'lat'  => $p->lat,
                'lng'  => $p->lng,
                'cat'  => $p->category?->name,
                'url'  => route('places.show', $p->slug),
            ])->values();
    
        return view('places.index', compact('places', 'categories', 'mapPlaces'));
    }
public function showOrCategory(string $slug)
{
    // Сначала проверяем категорию
    $category = Category::where('slug', $slug)->where('type', 'places')->first();

    if ($category) {
        $places     = Place::active()->where('category_id', $category->id)->with('category')->orderBy('name')->get();
        $categories = Category::ofType('places')->get();
        $mapPlaces  = $places->whereNotNull('lat')->whereNotNull('lng')
            ->map(fn($p) => [
                'id'   => $p->id,
                'name' => $p->name,
                'lat'  => $p->lat,
                'lng'  => $p->lng,
                'cat'  => $p->category?->name,
                'url'  => route('places.show', $p->slug),
            ])->values();

        return view('places.index', compact('places', 'categories', 'mapPlaces', 'category'));
    }

    // Иначе — конкретное место
    $place = Place::active()
        ->where('slug', $slug)
        ->with(['category', 'events' => fn($q) => $q->upcoming()])
        ->firstOrFail();

    return view('places.show', compact('place'));
}
}
