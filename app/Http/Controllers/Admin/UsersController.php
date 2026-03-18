<?php
// ============================================================
// app/Http/Controllers/Admin/UsersController.php
// ============================================================

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserSectionPermission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsersController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'staff'); // staff | users

        if ($tab === 'users') {
            $users = User::where('role', 'user')
                ->orderByDesc('created_at')
                ->paginate(30);
        } else {
            $users = User::with('sectionPermissions')
                ->whereIn('role', ['admin', 'editor', 'moderator'])
                ->orderBy('role')->orderBy('name')
                ->get();
        }

        $stats = [
            'total'      => User::count(),
            'admins'     => User::where('role', 'admin')->count(),
            'editors'    => User::where('role', 'editor')->count(),
            'moderators' => User::where('role', 'moderator')->count(),
            'site_users' => User::where('role', 'user')->count(),
            'active'     => User::where('is_active', true)->count(),
        ];

        return view('admin.users.index', compact('users', 'stats', 'tab'));
    }

    public function create()
    {
        return view('admin.users.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:100',
            'email'     => 'required|email|unique:users,email',
            'password'  => 'required|string|min:8|confirmed',
            'role'      => 'required|in:admin,editor,moderator',
            'is_active' => 'boolean',
        ]);

        $data['password']  = Hash::make($data['password']);
        $data['is_active'] = $request->boolean('is_active', true);

        $user = User::create($data);

        $sections = ['news', 'ads', 'places', 'services', 'events', 'categories'];
        foreach ($sections as $section) {
            UserSectionPermission::create([
                'user_id'    => $user->id,
                'section'    => $section,
                'can_view'   => $request->boolean("perm_{$section}_view"),
                'can_create' => $request->boolean("perm_{$section}_create"),
                'can_edit'   => $request->boolean("perm_{$section}_edit"),
                'can_delete' => $request->boolean("perm_{$section}_delete"),
            ]);
        }

        return redirect()->route('admin.users.index')->with('success', "Пользователь {$data['name']} создан");
    }

    public function edit(User $user)
    {
        $postCount  = \App\Models\Post::where('user_id', $user->id)->count();
        $eventCount = \App\Models\Event::where('user_id', $user->id)->count();
        $user->load('sectionPermissions');

        return view('admin.users.form', compact('user', 'postCount', 'eventCount'));
    }

    public function update(Request $request, User $user)
    {
        $rules = [
            'name'      => 'required|string|max:100',
            'email'     => 'required|email|unique:users,email,' . $user->id,
            'role'      => 'required|in:admin,editor,moderator,user',
            'is_active' => 'boolean',
        ];

        if ($request->filled('password')) {
            $rules['password'] = 'string|min:8|confirmed';
        }

        $data = $request->validate($rules);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $data['is_active']     = $request->boolean('is_active');
        $data['admin_access']  = $request->boolean('admin_access');

        if ($user->id === auth()->id() && !$data['is_active']) {
            return back()->with('error', 'Нельзя деактивировать собственный аккаунт');
        }

        if ($user->id === auth()->id() && $data['role'] !== 'admin') {
            $adminCount = User::where('role', 'admin')->where('is_active', true)->count();
            if ($adminCount <= 1) {
                return back()->with('error', 'Нельзя убрать роль админа — вы единственный администратор');
            }
        }

        $user->update($data);

        // Права разделов — только для staff-ролей
        if (in_array($data['role'], ['editor', 'moderator'])) {
            $sections = ['news', 'ads', 'places', 'services', 'events', 'categories'];
            foreach ($sections as $section) {
                UserSectionPermission::updateOrCreate(
                    ['user_id' => $user->id, 'section' => $section],
                    [
                        'can_view'   => $request->boolean("perm_{$section}_view"),
                        'can_create' => $request->boolean("perm_{$section}_create"),
                        'can_edit'   => $request->boolean("perm_{$section}_edit"),
                        'can_delete' => $request->boolean("perm_{$section}_delete"),
                    ]
                );
            }
        }

        // Публичные права — для всех ролей
        \App\Models\UserPublicPermission::updateOrCreate(
            ['user_id' => $user->id],
            [
                'can_comment'           => $request->boolean('can_comment'),
                'can_post_ads'          => $request->boolean('can_post_ads'),
                'can_post_services'     => $request->boolean('can_post_services'),
                'can_submit_news'       => $request->boolean('can_submit_news'),
                'can_edit_own_ads'      => $request->boolean('can_edit_own_ads'),
                'can_edit_own_services' => $request->boolean('can_edit_own_services'),
                'can_skip_moderation'   => $request->boolean('can_skip_moderation'),
            ]
        );

        return redirect()->route('admin.users.index')->with('success', "Пользователь {$user->name} обновлён");
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Нельзя удалить собственный аккаунт');
        }

        if ($user->role === 'admin') {
            $adminCount = User::where('role', 'admin')->where('is_active', true)->count();
            if ($adminCount <= 1) {
                return back()->with('error', 'Нельзя удалить последнего администратора');
            }
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Пользователь удалён');
    }

    public function toggleActive(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Нельзя деактивировать себя');
        }

        $user->update(['is_active' => !$user->is_active]);
        $status = $user->is_active ? 'активирован' : 'деактивирован';

        return back()->with('success', "Пользователь {$user->name} {$status}");
    }
}
