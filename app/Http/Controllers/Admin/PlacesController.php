<?php
// ============================================================
// app/Http/Controllers/Admin/PlacesController.php
// ============================================================

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Place;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Services\ImageService;

class PlacesController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::ofType('places')
            ->withCount('places')
            ->get();

        $query = Place::with('category')->orderBy('name');

        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }

        if ($request->filled('q')) {
            $query->where('name', 'like', "%{$request->q}%");
        }

        if ($request->filled('active') && $request->active !== '') {
            $query->where('is_active', (bool) $request->active);
        }

        $places         = $query->paginate(20)->withQueryString();
        $totalCount     = Place::count();
        $currentCatSlug = $request->get('category');

        return view('admin.places.index', compact('places', 'categories', 'totalCount', 'currentCatSlug'));
    }

    public function create()
    {
        abort_unless(auth()->user()->canAccess('places', 'can_create'), 403, 'Нет прав на создание мест');
        $categories = Category::ofType('places')->get();
        return view('admin.places.form', compact('categories'));
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->canAccess('places', 'can_create'), 403, 'Нет прав на создание мест');
        $data = $this->validatePlace($request);

        if ($request->hasFile('cover_image')) {
            $imageService = new ImageService();
            $data['cover_image'] = $imageService->store($request->file('cover_image'), 'places', 1000, 80);
        }

        $images = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $images[] = $imageService->store($image, 'places', 1000, 80);
            }
        }
        $data['images'] = $images;
        
        $slug = Str::slug($data['name']);
        // Проверяем уникальность, если дубль — добавляем порядковый номер
        $originalSlug = $slug;
        $count = 1;
        while (Place::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }
        $data['slug'] = $slug;
        

        // Парсим рабочие часы
        $data['working_hours'] = $this->parseWorkingHours($request);

        Place::create($data);

        return redirect()->route('admin.places.index')->with('success', 'Место добавлено');
    }

    public function edit(Place $place)
    {
        abort_unless(auth()->user()->canAccess('places', 'can_edit'), 403, 'Нет прав на редактирование мест');
        $categories = Category::ofType('places')->get();
        return view('admin.places.form', compact('place', 'categories'));
    }

    public function update(Request $request, Place $place)
    {
        abort_unless(auth()->user()->canAccess('places', 'can_edit'), 403, 'Нет прав на редактирование мест');
        $data = $this->validatePlace($request);

        if ($request->hasFile('cover_image')) {
            $imageService = new ImageService();
            $imageService->delete($place->cover_image);
            $data['cover_image'] = $imageService->store($request->file('cover_image'), 'places', 1000, 80);
        }

        if ($request->hasFile('images')) {
            $images = [];
            foreach ($request->file('images') as $image) {
                $images[] = $imageService->store($image, 'places', 1000, 80);
            }
            $data['images'] = $images;
        }

        $data['working_hours'] = $this->parseWorkingHours($request);

        $place->update($data);

        return redirect()->route('admin.places.index')->with('success', 'Место обновлено');
    }

    public function destroy(Place $place)
    {
        abort_unless(auth()->user()->canAccess('places', 'can_delete'), 403, 'Нет прав на удаление мест');
        if ($place->cover_image) \Storage::disk('public')->delete($place->cover_image);
        $place->delete();
        return back()->with('success', 'Место удалено');
    }

    private function validatePlace(Request $request): array
    {
        return $request->validate([
            'category_id'  => 'nullable|exists:categories,id',
            'name'         => 'required|string|max:200',
            'description'  => 'nullable|string',
            'address'      => 'required|string|max:300',
            'lat'          => 'nullable|numeric',
            'lng'          => 'nullable|numeric',
            'phone'        => 'nullable|string|max:50',
            'website'      => 'nullable|url|max:200',
            'cover_image'  => 'nullable|image|max:8192',
            'images.*'     => 'nullable|image|max:5120',
            'is_active'    => 'boolean',
        ]);
    }

    private function parseWorkingHours(Request $request): array
    {
        $days = ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'];
        $hours = [];
        foreach ($days as $day) {
            $val = $request->input("hours_{$day}");
            if ($val) $hours[$day] = $val;
        }
        return $hours;
    }
}