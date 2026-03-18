<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use App\Models\Category;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdsController extends Controller
{
    public function index(Request $request)
    {
        abort_unless(auth()->user()->canAccess('ads', 'can_view'), 403);

        $filter = $request->get('filter', 'pending');

        $pending  = Ad::pending()->with('category')->get();

        $query = Ad::with('category');

        switch ($filter) {
            case 'approved':
                $query->where('status', 'approved')->whereNull('archived_at')
                      ->where(fn($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
                      ->orderByDesc('created_at');
                break;
            case 'expired':
                $query->where('status', 'approved')
                      ->whereNotNull('expires_at')
                      ->where('expires_at', '<', now())
                      ->whereNull('archived_at')
                      ->orderBy('expires_at');
                break;
            case 'rejected':
                $query->where('status', 'rejected')->orderByDesc('updated_at');
                break;
            case 'archived':
                $query->whereNotNull('archived_at')->orderByDesc('archived_at');
                break;
            default: // pending
                $query->where('status', 'pending')->orderBy('created_at');
                break;
        }

        // Поиск
        if ($request->q) {
            $query->where('title', 'like', "%{$request->q}%");
        }

        // Категория
        if ($request->category) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }

        $ads = $query->paginate(20)->withQueryString();

        // Счётчики для табов
        $counts = [
            'pending'  => Ad::pending()->count(),
            'approved' => Ad::where('status', 'approved')->whereNull('archived_at')
                           ->where(fn($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))->count(),
            'expired'  => Ad::where('status', 'approved')->whereNotNull('expires_at')
                           ->where('expires_at', '<', now())->whereNull('archived_at')->count(),
            'rejected' => Ad::where('status', 'rejected')->count(),
            'archived' => Ad::whereNotNull('archived_at')->count(),
        ];

        $categories = \App\Models\Category::ofType('ads')
            ->withCount('ads')
            ->get();
        $totalCount     = Ad::count();
        $currentCatSlug = $request->get('category');

        return view('admin.ads.index', compact('pending', 'ads', 'filter', 'counts', 'categories', 'totalCount', 'currentCatSlug'));
    }

    public function show(Ad $ad)
    {
        abort_unless(auth()->user()->canAccess('ads', 'can_view'), 403);
        return view('admin.ads.show', compact('ad'));
    }

    public function create()
    {
        abort_unless(auth()->user()->canAccess('ads', 'can_create'), 403);
        $categories = Category::ofType('ads')->get();
        $ad = null;
        return view('admin.ads.form', compact('ad', 'categories'));
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->canAccess('ads', 'can_create'), 403);

        $data = $request->validate([
            'title'         => 'required|string|max:200',
            'category_id'   => 'nullable|exists:categories,id',
            'ad_type'       => 'required|in:sell,buy,rent,service,give',
            'description'   => 'nullable|string',
            'price'         => 'nullable|numeric|min:0',
            'price_label'   => 'nullable|string|max:50',
            'contact_name'  => 'nullable|string|max:100',
            'contact_phone' => 'nullable|string|max:30',
            'contact_email' => 'nullable|email|max:100',
            'status'        => 'required|in:pending,approved,rejected',
            'images.*'      => 'nullable|image|max:5120',
        ]);

        // Slug
        $slug = Str::slug($data['title']);
        $orig = $slug; $i = 1;
        while (Ad::where('slug', $slug)->exists()) {
            $slug = $orig . '-' . $i++;
        }
        $data['slug'] = $slug;

        // Форматируем телефон
        if (!empty($data['contact_phone'])) {
            $data['contact_phone'] = $this->formatPhone($data['contact_phone']);
        }

        // Фото
        $images = [];
        if ($request->hasFile('images')) {
            $imageService = new ImageService();
            foreach ($request->file('images') as $image) {
                $images[] = $imageService->store($image, 'ads', 800, 78);
            }
        }
        $data['images'] = $images;

        if (($data['status'] ?? '') === 'approved') {
            $data['moderated_by'] = auth()->id();
            $data['moderated_at'] = now();
            $data['expires_at']   = now()->addDays(30);
        }

        Ad::create($data);

        return redirect()->route('admin.ads.index')
            ->with('success', 'Объявление создано');
    }

    public function edit(Ad $ad)
    {
        abort_unless(auth()->user()->canAccess('ads', 'can_edit'), 403);
        $categories = Category::ofType('ads')->get();
        return view('admin.ads.form', compact('ad', 'categories'));
    }

    public function update(Request $request, Ad $ad)
    {
        abort_unless(auth()->user()->canAccess('ads', 'can_edit'), 403);

        $data = $request->validate([
            'title'         => 'required|string|max:200',
            'category_id'   => 'nullable|exists:categories,id',
            'ad_type'       => 'required|in:sell,buy,rent,service,give',
            'description'   => 'required|string',
            'price'         => 'nullable|numeric|min:0',
            'price_label'   => 'nullable|string|max:100',
            'contact_name'  => 'required|string|max:100',
            'contact_phone' => 'nullable|string|max:50',
            'contact_email' => 'nullable|email|max:100',
            'status'        => 'required|in:pending,approved,rejected',
            'reject_reason' => 'nullable|string|max:500',
            'images.*'      => 'nullable|image|max:5120',
            'delete_images' => 'nullable|array',
        ]);

        // Обрабатываем удаление отмеченных фото
        $currentImages = $ad->images ?? [];
        if (!empty($data['delete_images'])) {
            $imageService = new ImageService();
            foreach ($data['delete_images'] as $path) {
                $imageService->delete($path);
                $currentImages = array_filter($currentImages, fn($img) => $img !== $path);
            }
        }
        unset($data['delete_images']);

        // Добавляем новые фото
        if ($request->hasFile('images')) {
            $imageService = new ImageService();
            foreach ($request->file('images') as $file) {
                $currentImages[] = $imageService->store($file, 'ads', 1000, 80);
            }
        }
        $data['images'] = array_values($currentImages);

        // Если статус меняется на approved и не был — ставим moderated
        if ($data['status'] === 'approved' && $ad->status !== 'approved') {
            $data['moderated_by'] = auth()->id();
            $data['moderated_at'] = now();
            if (!$ad->expires_at) {
                $data['expires_at'] = now()->addDays(30);
            }
        }

        // Если статус меняется на rejected — фиксируем модератора
        if ($data['status'] === 'rejected' && $ad->status !== 'rejected') {
            $data['moderated_by'] = auth()->id();
            $data['moderated_at'] = now();
        }

        // Если убираем из архива через смену статуса — снимаем archived_at
        if (in_array($data['status'], ['approved', 'pending']) && $ad->archived_at) {
            $data['archived_at'] = null;
        }

        $ad->update($data);

        return redirect()->route('admin.ads.show', $ad)
            ->with('success', 'Объявление обновлено');
    }

    public function approve(Ad $ad)
    {
        abort_unless(auth()->user()->canAccess('ads', 'can_edit'), 403);
        $ad->approve(auth()->user());
        return back()->with('success', "Объявление «{$ad->title}» опубликовано");
    }

    public function reject(Request $request, Ad $ad)
    {
        abort_unless(auth()->user()->canAccess('ads', 'can_edit'), 403);
        $request->validate(['reason' => 'required|string|max:500']);
        $ad->reject(auth()->user(), $request->reason);
        return back()->with('success', 'Объявление отклонено');
    }

    public function extend(Request $request, Ad $ad)
    {
        abort_unless(auth()->user()->canAccess('ads', 'can_edit'), 403);
        $request->validate(['days' => 'required|integer|in:7,14,30,60,90']);

        $base = $ad->expires_at && $ad->expires_at->isFuture() ? $ad->expires_at : now();
        $ad->update(['expires_at' => $base->addDays($request->days)]);

        return back()->with('success', "Объявление продлено на {$request->days} дней");
    }


    public function archive(Ad $ad)
    {
        abort_unless(auth()->user()->canAccess('ads', 'can_edit'), 403);
        $ad->archive();
        return back()->with('success', 'Объявление перемещено в архив');
    }

    public function delete(Ad $ad)
    {
        abort_unless(auth()->user()->canAccess('ads', 'can_delete'), 403);
        $ad->delete();
        return redirect()->route('admin.ads.index')->with('success', 'Объявление удалено');
    }

    private function formatPhone(string $phone): string
    {
        $digits = preg_replace('/\D/', '', $phone);
        if (strlen($digits) === 11 && $digits[0] === '8') {
            $digits = '7' . substr($digits, 1);
        }
        if (strlen($digits) === 10) {
            $digits = '7' . $digits;
        }
        if (strlen($digits) === 11 && $digits[0] === '7') {
            return '+7 ' . substr($digits, 1, 3) . ' ' .
                   substr($digits, 4, 3) . ' ' .
                   substr($digits, 7, 2) . ' ' .
                   substr($digits, 9, 2);
        }
        return '+' . $digits;
    }
}
