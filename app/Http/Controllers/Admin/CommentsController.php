<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Http\Request;

class CommentsController extends Controller
{
    public function index(Request $request)
    {
        $filter  = $request->get('filter', 'all');
        $section = $request->get('section', 'all'); // all | post | place | event

        $query = Comment::with(['user', 'commentable', 'parent'])
            ->orderByDesc('created_at');

        if ($filter !== 'all') {
            $query->where('status', $filter);
        }

        // Фильтр по разделу
        if ($section !== 'all') {
            $modelClass = match($section) {
                'post'  => \App\Models\Post::class,
                'place' => \App\Models\Place::class,
                'event' => \App\Models\Event::class,
                default => null,
            };
            if ($modelClass) {
                $query->where('commentable_type', $modelClass);
            }
        }

        $comments = $query->paginate(25)->withQueryString();

        $counts = [
            'all'      => Comment::count(),
            'approved' => Comment::where('status', 'approved')->count(),
            'pending'  => Comment::where('status', 'pending')->count(),
            'rejected' => Comment::where('status', 'rejected')->count(),
        ];

        $sectionCounts = [
            'all'   => Comment::count(),
            'post'  => Comment::where('commentable_type', \App\Models\Post::class)->count(),
            'place' => Comment::where('commentable_type', \App\Models\Place::class)->count(),
            'event' => Comment::where('commentable_type', \App\Models\Event::class)->count(),
        ];

        return view('admin.comments.index', compact('comments', 'filter', 'counts', 'section', 'sectionCounts'));
    }

    public function approve(Comment $comment)
    {
        $comment->approve(auth()->user());
        return back()->with('success', 'Комментарий одобрен');
    }

    public function reject(Comment $comment)
    {
        $comment->reject(auth()->user());
        return back()->with('success', 'Комментарий скрыт');
    }

    public function destroy(Comment $comment)
    {
        $comment->replies()->delete();
        $comment->delete();
        return back()->with('success', 'Комментарий удалён');
    }

    // Бан пользователя
    public function ban(Request $request, User $user)
    {
        $request->validate([
            'duration' => 'required|in:1,3,7,30,permanent',
            'reason'   => 'required|string|max:300',
        ]);

        $until = $request->duration === 'permanent'
            ? now()->addYears(100)
            : now()->addDays((int) $request->duration);

        $user->update([
            'banned_until' => $until,
            'ban_reason'   => $request->reason,
        ]);

        return back()->with('success', "Пользователь {$user->name} заблокирован");
    }

    // Разбан
    public function unban(User $user)
    {
        $user->update(['banned_until' => null, 'ban_reason' => null]);
        return back()->with('success', "Пользователь {$user->name} разблокирован");
    }
}
