<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsSubmission;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NewsSubmissionsController extends Controller
{
    public function index(Request $request)
    {
        abort_unless(auth()->user()->canAccess('news', 'can_view'), 403);

        $filter = $request->get('filter', 'pending');

        $query = NewsSubmission::with(['user', 'category'])->orderByDesc('created_at');

        if ($filter !== 'all') {
            $query->where('status', $filter);
        }

        $submissions = $query->paginate(20)->withQueryString();

        $counts = [
            'all'      => NewsSubmission::count(),
            'pending'  => NewsSubmission::where('status', 'pending')->count(),
            'approved' => NewsSubmission::where('status', 'approved')->count(),
            'rejected' => NewsSubmission::where('status', 'rejected')->count(),
        ];

        return view('admin.news.submissions', compact('submissions', 'filter', 'counts'));
    }

    public function show(NewsSubmission $submission)
    {
        abort_unless(auth()->user()->canAccess('news', 'can_view'), 403);
        $categories = Category::ofType('news')->get();
        return view('admin.news.submission_show', compact('submission', 'categories'));
    }

    // Одобрить и создать Post из заявки
    public function approve(Request $request, NewsSubmission $submission)
    {
        abort_unless(auth()->user()->canAccess('news', 'can_create'), 403);

        $data = $request->validate([
            'title'       => 'required|string|max:200',
            'category_id' => 'nullable|exists:categories,id',
            'body'        => 'required|string',
            'status'      => 'required|in:draft,published',
        ]);

        // Генерируем slug
        $slug = Str::slug($data['title']);
        $originalSlug = $slug;
        $i = 1;
        while (Post::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $i++;
        }

        // Создаём Post
        $post = Post::create([
            'user_id'      => auth()->id(),
            'category_id'  => $data['category_id'],
            'title'        => $data['title'],
            'slug'         => $slug,
            'body'         => $data['body'],
            'cover_image'  => $submission->cover_image,
            'status'       => $data['status'],
            'published_at' => $data['status'] === 'published' ? now() : null,
        ]);

        // Обновляем заявку
        $submission->update([
            'status'            => 'approved',
            'published_post_id' => $post->id,
            'reviewed_by'       => auth()->id(),
            'reviewed_at'       => now(),
        ]);

        return redirect()->route('admin.news.submissions.index')
            ->with('success', "Новость «{$post->title}» создана и " . ($data['status'] === 'published' ? 'опубликована' : 'сохранена в черновики'));
    }

    // Отклонить заявку
    public function reject(Request $request, NewsSubmission $submission)
    {
        abort_unless(auth()->user()->canAccess('news', 'can_edit'), 403);

        $request->validate([
            'reject_reason' => 'required|string|max:500',
        ]);

        $submission->update([
            'status'        => 'rejected',
            'reject_reason' => $request->reject_reason,
            'reviewed_by'   => auth()->id(),
            'reviewed_at'   => now(),
        ]);

        return redirect()->route('admin.news.submissions.index')
            ->with('success', 'Заявка отклонена');
    }
}
