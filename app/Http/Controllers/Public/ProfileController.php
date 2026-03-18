<?php
// ============================================================
// app/Http/Controllers/Public/ProfileController.php
// ============================================================

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use App\Models\Service;
use App\Models\NewsSubmission;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Главная страница профиля
    public function index()
    {
        $user = auth()->user();

        $stats = [
            'ads'       => Ad::where('user_id', $user->id)->count(),
            'services'  => Service::where('user_id', $user->id)->count(),
            'news'      => NewsSubmission::where('user_id', $user->id)->count(),
        ];

        $recentAds = Ad::where('user_id', $user->id)
            ->with('category')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        $recentServices = Service::where('user_id', $user->id)
            ->with('category')
            ->orderByDesc('created_at')
            ->limit(3)
            ->get();

        return view('profile.index', compact('user', 'stats', 'recentAds', 'recentServices'));
    }

    // Редактирование профиля
    public function edit()
    {
        return view('profile.edit', ['user' => auth()->user()]);
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $data = $request->validate([
            'name'   => 'required|string|max:100|min:2',
            'email'  => 'nullable|email|max:150|unique:users,email,' . $user->id,
            'phone'  => 'nullable|string|max:20',
            'avatar' => 'nullable|image|max:2048',
        ], [
            'name.required' => 'Укажите имя',
            'email.unique'  => 'Этот email уже используется',
            'avatar.image'  => 'Аватар должен быть изображением',
            'avatar.max'    => 'Аватар не должен превышать 2 МБ',
        ]);

        if ($request->hasFile('avatar')) {
            $imageService = new ImageService();
            // Удаляем старый если он не от OAuth
            if ($user->avatar && !str_starts_with($user->avatar, 'http')) {
                $imageService->delete($user->avatar);
            }
            $data['avatar'] = $imageService->store($request->file('avatar'), 'avatars', 300, 85);
        }

        $user->update($data);

        return back()->with('success', 'Профиль обновлён');
    }

    // Смена пароля
    public function updatePassword(Request $request)
    {
        $user = auth()->user();

        // OAuth-пользователи без пароля могут установить новый без подтверждения старого
        $rules = ['new_password' => ['required', 'confirmed', Password::min(8)]];

        if ($user->password && !$user->hasOAuth()) {
            $rules['current_password'] = 'required';
        }

        $request->validate($rules, [
            'current_password.required' => 'Введите текущий пароль',
            'new_password.required'     => 'Введите новый пароль',
            'new_password.confirmed'    => 'Пароли не совпадают',
            'new_password.min'          => 'Пароль не менее 8 символов',
        ]);

        if (isset($rules['current_password'])) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Неверный текущий пароль']);
            }
        }

        $user->update(['password' => Hash::make($request->new_password)]);

        return back()->with('success', 'Пароль изменён');
    }

    // Мои объявления
    public function ads(Request $request)
    {
        $user = auth()->user();

        $filter = $request->get('filter', 'all');

        $query = Ad::where('user_id', $user->id)->with('category')->orderByDesc('created_at');

        if ($filter !== 'all') {
            if ($filter === 'archived') {
                $query->whereNotNull('archived_at');
            } else {
                $query->where('status', $filter)->whereNull('archived_at');
            }
        }

        $ads = $query->paginate(15)->withQueryString();

        $counts = [
            'all'      => Ad::where('user_id', $user->id)->count(),
            'pending'  => Ad::where('user_id', $user->id)->where('status', 'pending')->whereNull('archived_at')->count(),
            'approved' => Ad::where('user_id', $user->id)->where('status', 'approved')->whereNull('archived_at')->count(),
            'rejected' => Ad::where('user_id', $user->id)->where('status', 'rejected')->count(),
            'archived' => Ad::where('user_id', $user->id)->whereNotNull('archived_at')->count(),
        ];

        return view('profile.ads', compact('ads', 'filter', 'counts'));
    }

    // Мои услуги
    public function services(Request $request)
    {
        $user   = auth()->user();
        $filter = $request->get('filter', 'all');

        $query = Service::where('user_id', $user->id)->with(['category', 'tariff'])->orderByDesc('created_at');

        if ($filter !== 'all') {
            $query->where('status', $filter);
        }

        $services = $query->paginate(15)->withQueryString();

        $counts = [
            'all'              => Service::where('user_id', $user->id)->count(),
            'draft'            => Service::where('user_id', $user->id)->where('status', 'draft')->count(),
            'pending'          => Service::where('user_id', $user->id)->where('status', 'pending')->count(),
            'approved_unpaid'  => Service::where('user_id', $user->id)->where('status', 'approved_unpaid')->count(),
            'published'        => Service::where('user_id', $user->id)->where('status', 'published')->count(),
            'rejected'         => Service::where('user_id', $user->id)->where('status', 'rejected')->count(),
        ];

        return view('profile.services', compact('services', 'filter', 'counts'));
    }

    // Предложенные новости
    public function news(Request $request)
    {
        $user   = auth()->user();
        $filter = $request->get('filter', 'all');

        $query = NewsSubmission::where('user_id', $user->id)
            ->with('category')
            ->orderByDesc('created_at');

        if ($filter !== 'all') {
            $query->where('status', $filter);
        }

        $submissions = $query->paginate(15)->withQueryString();

        $counts = [
            'all'      => NewsSubmission::where('user_id', $user->id)->count(),
            'pending'  => NewsSubmission::where('user_id', $user->id)->where('status', 'pending')->count(),
            'approved' => NewsSubmission::where('user_id', $user->id)->where('status', 'approved')->count(),
            'rejected' => NewsSubmission::where('user_id', $user->id)->where('status', 'rejected')->count(),
        ];

        return view('profile.news', compact('submissions', 'filter', 'counts'));
    }
}
