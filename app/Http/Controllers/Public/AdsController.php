<?php

namespace App\Http\Controllers\Public;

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
        $query = Ad::approved()->with('category');

        if ($request->type) {
            $query->where('ad_type', $request->type);
        }

        if ($request->q) {
            $query->where('title', 'like', "%{$request->q}%");
        }

        $ads        = $query->paginate(20)->withQueryString();
        $categories = Category::ofType('ads')->get();

        return view('ads.index', compact('ads', 'categories'));
    }

    public function showOrCategory(string $slug)
    {
        $category = Category::where('slug', $slug)->where('type', 'ads')->first();

        if ($category) {
            return $this->showCategory($category);
        }

        return $this->showAd($slug);
    }

    private function showCategory(Category $category)
    {
        $ads        = Ad::approved()->where('category_id', $category->id)->with('category')->paginate(20);
        $categories = Category::ofType('ads')->get();

        return view('ads.index', compact('ads', 'categories', 'category'));
    }

    private function showAd(string $slug)
    {
        $ad = Ad::where('slug', $slug)
            ->with('category')
            ->firstOrFail();

        // Неопубликованные — только владелец
        if ($ad->status !== 'approved') {
            abort_unless(auth()->check() && auth()->id() === $ad->user_id, 404);
        }

        return view('ads.show', compact('ad'));
    }

    public function create()
    {
        $categories = Category::ofType('ads')->get();

        $prefill = [];
        if (auth()->check()) {
            $u = auth()->user();
            $prefill = [
                'contact_name'  => $u->name,
                'contact_email' => $u->email,
            ];
        }

        return view('ads.create', compact('categories', 'prefill'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id'   => 'required|exists:categories,id',
            'title'         => 'required|string|max:150',
            'description'   => 'required|string|max:3000',
            'price'         => 'nullable|numeric|min:0',
            'price_label'   => 'nullable|string|max:50',
            'ad_type'       => 'required|in:sell,buy,rent,service,give',
            'contact_name'  => 'required|string|max:100',
            'contact_phone' => 'nullable|string|max:30',
            'contact_email' => 'nullable|email|max:100',
            'images.*'      => 'nullable|image|max:5120',
        ]);

        $data['slug']    = $this->generateSlug($data['title']);
        $data['user_id'] = auth()->id();
        $data['status']  = 'pending';
        $data['images']  = $this->uploadImages($request, 'ads');

        // Форматируем телефон
        if (!empty($data['contact_phone'])) {
            $data['contact_phone'] = $this->formatPhone($data['contact_phone']);
        }

        Ad::create($data);

        return redirect('/profile/ads')
            ->with('success', 'Объявление отправлено на модерацию. Обычно это занимает до 24 часов.');
    }

    // Редактирование своего объявления
    public function edit(string $slug)
    {
        $ad = Ad::where('slug', $slug)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $categories = Category::ofType('ads')->get();

        return view('ads.create', compact('ad', 'categories'));
    }

    public function update(Request $request, string $slug)
    {
        $ad = Ad::where('slug', $slug)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $data = $request->validate([
            'category_id'   => 'required|exists:categories,id',
            'title'         => 'required|string|max:150',
            'description'   => 'required|string|max:3000',
            'price'         => 'nullable|numeric|min:0',
            'price_label'   => 'nullable|string|max:50',
            'ad_type'       => 'required|in:sell,buy,rent,service,give',
            'contact_name'  => 'required|string|max:100',
            'contact_phone' => 'nullable|string|max:30',
            'contact_email' => 'nullable|email|max:100',
            'images.*'      => 'nullable|image|max:5120',
        ]);

        if (!empty($data['contact_phone'])) {
            $data['contact_phone'] = $this->formatPhone($data['contact_phone']);
        }

        // Новые фото
        if ($request->hasFile('images')) {
            $data['images'] = $this->uploadImages($request, 'ads');
        }

        // После редактирования — снова на модерацию
        $data['status'] = 'pending';

        $ad->update($data);

        return redirect('/profile/ads')
            ->with('success', 'Объявление обновлено и отправлено на повторную модерацию.');
    }

    // ── Helpers ──────────────────────────────────────────────

    private function generateSlug(string $title): string
    {
        $slug = Str::slug($title);
        $orig = $slug;
        $i    = 1;
        while (Ad::where('slug', $slug)->exists()) {
            $slug = $orig . '-' . $i++;
        }
        return $slug;
    }

    private function uploadImages(Request $request, string $folder): array
    {
        $paths = [];
        if ($request->hasFile('images')) {
            $imageService = new ImageService();
            foreach ($request->file('images') as $image) {
                $paths[] = $imageService->store($image, $folder, 800, 78);
            }
        }
        return $paths;
    }

    private function formatPhone(string $phone): string
    {
        // Оставляем только цифры
        $digits = preg_replace('/\D/', '', $phone);

        // Если начинается с 8 — заменяем на 7
        if (strlen($digits) === 11 && $digits[0] === '8') {
            $digits = '7' . substr($digits, 1);
        }

        // Если 10 цифр — добавляем 7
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
