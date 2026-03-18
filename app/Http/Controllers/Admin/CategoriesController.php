<?php
// ============================================================
// app/Http/Controllers/Admin/CategoriesController.php
// ============================================================

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoriesController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->canAccess('categories', 'can_view'), 403);
        $news     = Category::ofType('news')->get();
        $ads      = Category::ofType('ads')->get();
        $places   = Category::ofType('places')->get();
        $services = Category::ofType('services')->get();

        return view('admin.categories.index', compact('news', 'ads', 'places', 'services'));
    }

    public function create()
    {
        abort_unless(auth()->user()->canAccess('categories', 'can_create'), 403);
        return view('admin.categories.form');
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->canAccess('categories', 'can_create'), 403);
        $data = $this->validateCategory($request);
        $data['slug'] = Str::slug($data['name'] . '-' . $data['type']);
        if ($request->hasFile('image')) {
            $imageService = new \App\Services\ImageService();
            $data['image'] = $imageService->store($request->file('image'), 'categories', 800, 82);
        }

        // Проверяем уникальность slug
        $originalSlug = $data['slug'];
        $count = 1;
        while (Category::where('slug', $data['slug'])->exists()) {
            $data['slug'] = $originalSlug . '-' . $count;
            $count++;
        }

        Category::create($data);

        return redirect()->route('admin.sections.index')->with('success', 'Категория создана');
    }

    public function edit(Category $category)
    {
        abort_unless(auth()->user()->canAccess('categories', 'can_edit'), 403);
        return view('admin.categories.form', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        abort_unless(auth()->user()->canAccess('categories', 'can_edit'), 403);
        $data = $this->validateCategory($request);
        if ($request->hasFile('image')) {
            $imageService = new \App\Services\ImageService();
            if ($category->image) $imageService->delete($category->image);
            $data['image'] = $imageService->store($request->file('image'), 'categories', 1200, 82);
        } elseif ($request->delete_image) {
            $imageService = new \App\Services\ImageService();
            $imageService->delete($category->image);
            $data['image'] = null;
        }
        $category->update($data);

        return redirect()->route('admin.sections.index')->with('success', 'Категория обновлена');
    }

    public function destroy(Category $category)
    {
        abort_unless(auth()->user()->canAccess('categories', 'can_delete'), 403);
        $category->delete();
        return back()->with('success', 'Категория удалена');
    }

    private function validateCategory(Request $request): array
    {
        return $request->validate([
            'type'            => 'required|in:news,ads,places,services',
            'name'            => 'required|string|max:100',
            'h1'     => 'nullable|string|max:200',
            'slogan' => 'nullable|string|max:200',
            'icon'            => 'nullable|string|max:10',
            'image'           => 'nullable|image|max:5120',
            'sort_order'      => 'nullable|integer',
            'description'     => 'nullable|string|max:500',
            'seo_title'       => 'nullable|string|max:60',
            'seo_description' => 'nullable|string|max:160',
            'seo_keywords'    => 'nullable|string|max:200',
        ]);
    }
}
