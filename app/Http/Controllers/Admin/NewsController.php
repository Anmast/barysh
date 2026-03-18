<?php 
// ============================================================
// app/Http/Controllers/Admin/NewsController.php
// ============================================================

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Services\ImageService;

class NewsController extends Controller
{
    
    public function index(Request $request)
    {
        $categories = Category::ofType('news')
            ->withCount('posts')
            ->get();

        $query = Post::with(['author', 'category'])->orderByDesc('created_at');

        // Фильтр по категории
        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }

        // Фильтр по статусу
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Поиск
        if ($request->filled('q')) {
            $query->where('title', 'like', "%{$request->q}%");
        }

        $posts      = $query->paginate(20)->withQueryString();
        $totalCount = Post::count();
        $currentCatSlug = $request->get('category');

        return view('admin.news.index', compact('posts', 'categories', 'totalCount', 'currentCatSlug'));
    }

    public function create()
    {
        abort_unless(auth()->user()->canAccess('news', 'can_create'), 403, 'Нет прав на создание новостей');
        $categories = Category::ofType('news')->get();
        return view('admin.news.form', compact('categories'));
    }


    public function store(Request $request)
    {
        abort_unless(auth()->user()->canAccess('news', 'can_create'), 403, 'Нет прав на создание новостей');
        $data = $this->validatePost($request);

        if ($request->hasFile('cover_image')) {
            $imageService = new ImageService();
            $data['cover_image'] = $imageService->store($request->file('cover_image'), 'posts');
        }
        if ($request->hasFile('og_image')) {
            if (isset($post) && $post->og_image) {
                \Storage::disk('public')->delete($post->og_image);
            }
            $data['og_image'] = $request->file('og_image')->store('seo', 'public');
        }

        $data['published_at'] = $data['status'] === 'published' ? ($data['published_at'] ?? now()) : null;
        $data['user_id']      = auth()->id();
        $slug                 = Str::slug($data['title']);
        // Проверяем уникальность, если дубль — добавляем порядковый номер
        $originalSlug = $slug;
        $count = 1;
        while (Post::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }
        $data['slug'] = $slug;

        Post::create($data);

        
        return redirect()->route('admin.news.index')->with('success', 'Новость сохранена');

        return redirect()->route('admin.news.index')->with('success', 'Новость сохранена');
    }

    public function edit(Post $post)
    {
        abort_unless(auth()->user()->canAccess('news', 'can_edit'), 403, 'Нет прав на редактирование новостей');
        $categories = Category::ofType('news')->get();
        return view('admin.news.form', compact('post', 'categories'));
    }

    public function update(Request $request, Post $post)
    {
        abort_unless(auth()->user()->canAccess('news', 'can_edit'), 403, 'Нет прав на редактирование новостей');
        $data = $this->validatePost($request);

        if ($request->hasFile('cover_image')) {
            $imageService = new ImageService();
            $imageService->delete($post->cover_image);
            $data['cover_image'] = $imageService->store($request->file('cover_image'), 'posts');
        }
        if ($request->hasFile('og_image')) {
            if (isset($post) && $post->og_image) {
                \Storage::disk('public')->delete($post->og_image);
            }
            $data['og_image'] = $request->file('og_image')->store('seo', 'public');
        }
        if ($data['status'] === 'published' && !$post->published_at) {
            $data['published_at'] = now();
        }

        $post->update($data);

        
        return redirect()->route('admin.news.index')->with('success', 'Новость обновлена');

        return redirect()->route('admin.news.index')->with('success', 'Новость обновлена');
    }

    public function destroy(Post $post)
    {
        abort_unless(auth()->user()->canAccess('news', 'can_delete'), 403, 'Нет прав на удаление новостей');
        if ($post->cover_image) \Storage::disk('public')->delete($post->cover_image);
        $post->delete();
        return back()->with('success', 'Новость удалена');
    }

    private function validatePost(Request $request): array
    {
        return $request->validate([
            'category_id'  => 'nullable|exists:categories,id',
            'title'        => 'required|string|max:200',
            'excerpt'      => 'nullable|string|max:500',
            'body'         => 'required|string',
            'cover_image'  => 'nullable|image|max:8192',
            'is_featured'  => 'boolean',
            'status'       => 'required|in:draft,published,archived',
            'published_at' => 'nullable|date',

            'seo_title'       => 'nullable|string|max:60',
            'seo_description' => 'nullable|string|max:160',
            'seo_keywords'    => 'nullable|string|max:200',
            'og_image'        => 'nullable|image|max:4096',
            'canonical_url'   => 'nullable|url|max:200',
        ]);
    }
}

