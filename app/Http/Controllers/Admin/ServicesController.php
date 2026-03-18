<?php
// ============================================================
// app/Http/Controllers/Admin/ServicesController.php
// ============================================================

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Services\ImageService;

class ServicesController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::ofType('services')
            ->withCount('services')
            ->get();

        $query = Service::with('category')->orderByDesc('created_at');

        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }

        if ($request->filled('q')) {
            $query->where('title', 'like', "%{$request->q}%");
        }

        if ($request->filled('active') && $request->active !== '') {
            $query->where('is_active', (bool) $request->active);
        }

        $services       = $query->paginate(20)->withQueryString();
        $totalCount     = Service::count();
        $currentCatSlug = $request->get('category');

        return view('admin.services.index', compact('services', 'categories', 'totalCount', 'currentCatSlug'));
    }

    public function create()
    {
        abort_unless(auth()->user()->canAccess('services', 'can_create'), 403, 'Нет прав на создание услуг');
        $categories = Category::ofType('services')->get();
        return view('admin.services.form', compact('categories'));
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->canAccess('services', 'can_create'), 403, 'Нет прав на создание услуг');
        $data = $this->validateService($request);

        $images = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imageService = new ImageService();
                $images[] = $imageService->store($image, 'services', 1000, 80);
            }
        }
        $data['images'] = $images;
        
        $slug = Str::slug($data['title']);
        // Проверяем уникальность, если дубль — добавляем порядковый номер
        $originalSlug = $slug;
        $count = 1;
        while (Service::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }
        $data['slug'] = $slug;

        Service::create($data);

        return redirect()->route('admin.services.index')->with('success', 'Услуга добавлена');
    }

    public function edit(Service $service)
    {
        abort_unless(auth()->user()->canAccess('services', 'can_edit'), 403, 'Нет прав на редактирование услуг');
        $categories = Category::ofType('services')->get();
        return view('admin.services.form', compact('service', 'categories'));
    }

    public function update(Request $request, Service $service)
    {
        abort_unless(auth()->user()->canAccess('services', 'can_edit'), 403, 'Нет прав на редактирование услуг');
        $data = $this->validateService($request);

        if ($request->hasFile('images')) {
            $images = [];
            foreach ($request->file('images') as $image) {
                $imageService = new ImageService();
                $images[] = $imageService->store($image, 'services', 1000, 80);
            }
            $data['images'] = $images;
        }

        $service->update($data);

        return redirect()->route('admin.services.index')->with('success', 'Услуга обновлена');
    }

    public function destroy(Service $service)
    {
        abort_unless(auth()->user()->canAccess('services', 'can_delete'), 403, 'Нет прав на удаление услуг');
        $service->delete();
        return back()->with('success', 'Услуга удалена');
    }

    private function validateService(Request $request): array
    {
        return $request->validate([
            'category_id'   => 'nullable|exists:categories,id',
            'title'         => 'required|string|max:200',
            'description'   => 'required|string',
            'contact_name'  => 'required|string|max:100',
            'contact_phone' => 'nullable|string|max:50',
            'contact_email' => 'nullable|email|max:100',
            'website'       => 'nullable|url|max:200',
            'images.*'      => 'nullable|image|max:5120',
            'is_active'     => 'boolean',
        ]);
    }

    // ── МОДЕРАЦИЯ ─────────────────────────────────────────────

    public function show(Service $service)
    {
        abort_unless(auth()->user()->canAccess('services', 'can_view'), 403);
        $tariffs = \App\Models\ServiceTariff::where('is_active', true)->orderBy('sort_order')->get();
        return view('admin.services.show', compact('service', 'tariffs'));
    }

    public function approve(Request $request, Service $service)
    {
        abort_unless(auth()->user()->canAccess('services', 'can_edit'), 403);

        $request->validate([
            'tariff_id'    => 'required|exists:service_tariffs,id',
            'duration_days'=> 'required|integer|min:1|max:365',
        ]);

        $tariff = \App\Models\ServiceTariff::findOrFail($request->tariff_id);

        // Если тариф бесплатный — сразу публикуем
        if ($tariff->price == 0) {
            $service->update([
                'status'       => 'published',
                'tariff_id'    => $tariff->id,
                'published_at' => now(),
                'expires_at'   => now()->addDays($request->duration_days),
                'moderated_by' => auth()->id(),
                'moderated_at' => now(),
                'is_active'    => true,
            ]);
            $msg = "Услуга «{$service->title}» опубликована";
        } else {
            $service->update([
                'status'       => 'approved_unpaid',
                'tariff_id'    => $tariff->id,
                'moderated_by' => auth()->id(),
                'moderated_at' => now(),
            ]);
            $msg = "Услуга одобрена, ожидает оплаты от пользователя";
        }

        return redirect()->route('admin.services.index')
            ->with('success', $msg);
    }

    public function reject(Request $request, Service $service)
    {
        abort_unless(auth()->user()->canAccess('services', 'can_edit'), 403);

        $request->validate([
            'reject_reason' => 'required|string|max:500',
        ]);

        $service->update([
            'status'        => 'rejected',
            'reject_reason' => $request->reject_reason,
            'moderated_by'  => auth()->id(),
            'moderated_at'  => now(),
        ]);

        return redirect()->route('admin.services.index')
            ->with('success', "Услуга «{$service->title}» отклонена");
    }

    public function publish(Request $request, Service $service)
    {
        abort_unless(auth()->user()->canAccess('services', 'can_edit'), 403);

        $request->validate([
            'duration_days' => 'required|integer|min:1|max:365',
        ]);

        $service->update([
            'status'       => 'published',
            'published_at' => now(),
            'expires_at'   => now()->addDays($request->duration_days),
            'is_active'    => true,
        ]);

        return redirect()->route('admin.services.index')
            ->with('success', "Услуга «{$service->title}» опубликована");
    }

    public function expire(Service $service)
    {
        abort_unless(auth()->user()->canAccess('services', 'can_edit'), 403);
        $service->update(['status' => 'expired', 'is_active' => false]);
        return back()->with('success', 'Услуга снята с публикации');
    }
}
