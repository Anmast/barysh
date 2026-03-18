<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Category;
use App\Models\ServiceTariff;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServicesController extends Controller
{
    public function index()
    {
        $query = Service::active()->with('category');

        if (request('category')) {
            $query->whereHas('category', fn($q) =>
                $q->where('slug', request('category'))
            );
        }

        $services   = $query->paginate(12);
        $categories = Category::ofType('services')->get();

        return view('services.index', compact('services', 'categories'));
    }

    public function showOrCategory(string $slug)
    {
        $category = Category::where('slug', $slug)->where('type', 'services')->first();

        if ($category) {
            $services   = Service::active()->where('category_id', $category->id)->with('category')->paginate(12);
            $categories = Category::ofType('services')->get();
            return view('services.index', compact('services', 'categories', 'category'));
        }

        $service = Service::where('slug', $slug)->with('category')->firstOrFail();

        // Неопубликованные — только владелец
        if ($service->status !== 'published') {
            abort_unless(auth()->check() && auth()->id() === $service->user_id, 404);
        }

        return view('services.show', compact('service'));
    }

    public function create()
    {
        $categories = Category::ofType('services')->get();
        $tariffs    = ServiceTariff::active()->get();

        // Предзаполняем контакты
        $prefill = [];
        if (auth()->check()) {
            $u = auth()->user();
            $prefill = [
                'contact_name'  => $u->name,
                'contact_email' => $u->email,
            ];
        }

        return view('services.create', compact('categories', 'tariffs', 'prefill'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id'   => 'required|exists:categories,id',
            'title'         => 'required|string|max:200',
            'description'   => 'required|string',
            'contact_name'  => 'required|string|max:100',
            'contact_phone' => 'nullable|string|max:50',
            'contact_email' => 'nullable|email|max:100',
            'website'       => 'nullable|url|max:200',
            'tariff_id'     => 'nullable|exists:service_tariffs,id',
            'images.*'      => 'nullable|image|max:5120',
        ]);

        // Генерируем slug
        $slug = Str::slug($data['title']);
        $originalSlug = $slug;
        $count = 1;
        while (Service::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }
        $data['slug']    = $slug;
        $data['user_id'] = auth()->id();
        $data['status']  = 'pending';

        // Загружаем изображения
        $images = [];
        if ($request->hasFile('images')) {
            $imageService = new ImageService();
            foreach ($request->file('images') as $image) {
                $images[] = $imageService->store($image, 'services', 1000, 80);
            }
        }
        $data['images'] = $images;

        Service::create($data);

        return redirect('/profile/services')
            ->with('success', 'Услуга отправлена на модерацию. После проверки вы получите уведомление.');
    }

    public function edit(string $slug)
    {
        $service = Service::where('slug', $slug)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $categories = Category::ofType('services')->get();
        $tariffs    = ServiceTariff::active()->get();

        return view('services.create', compact('service', 'categories', 'tariffs'));
    }

    public function update(Request $request, string $slug)
    {
        $service = Service::where('slug', $slug)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $data = $request->validate([
            'category_id'   => 'required|exists:categories,id',
            'title'         => 'required|string|max:200',
            'description'   => 'required|string',
            'contact_name'  => 'required|string|max:100',
            'contact_phone' => 'nullable|string|max:50',
            'contact_email' => 'nullable|email|max:100',
            'website'       => 'nullable|url|max:200',
            'images.*'      => 'nullable|image|max:5120',
        ]);

        // После редактирования — повторная модерация
        $canSkip = auth()->user()->canPublic('can_skip_moderation');
        $data['status'] = $canSkip ? 'published' : 'pending';

        if ($request->hasFile('images')) {
            $imageService = new ImageService();
            $images = [];
            foreach ($request->file('images') as $image) {
                $images[] = $imageService->store($image, 'services', 1000, 80);
            }
            $data['images'] = $images;
        }

        $service->update($data);

        return redirect('/profile/services')
            ->with('success', $canSkip ? 'Услуга обновлена.' : 'Услуга отправлена на повторную модерацию.');
    }
}
