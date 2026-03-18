<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\CommentReaction;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    private const TYPES = [
        'post'  => \App\Models\Post::class,
        'place' => \App\Models\Place::class,
        'event' => \App\Models\Event::class,
    ];

    public function store(Request $request)
    {
        if (!auth()->check()) {
            return back()->with('comment_error', 'Войдите в аккаунт чтобы оставить комментарий');
        }

        $user = auth()->user();

        if ($user->isBanned()) {
            return back()->with('comment_error', $user->ban_message);
        }

        if (!$user->canPublic('can_comment')) {
            return back()->with('comment_error', 'Комментирование для вашего аккаунта ограничено');
        }

        $data = $request->validate([
            'body'             => 'required|string|min:2|max:2000',
            'commentable_type' => 'required|in:post,place,event',
            'commentable_id'   => 'required|integer',
            'parent_id'        => 'nullable|integer|exists:comments,id',
            'captcha_answer'   => 'required|integer',
        ], [
            'body.required'           => 'Напишите комментарий',
            'body.min'                => 'Слишком короткий комментарий',
            'body.max'                => 'Слишком длинный (макс. 2000 символов)',
            'captcha_answer.required' => 'Ответьте на вопрос',
        ]);

        // Проверяем капчу
        $captchaKey = 'captcha_' . $data['commentable_type'] . '_' . $data['commentable_id'];
        if ($request->session()->get($captchaKey) !== (int) $data['captcha_answer']) {
            return back()->withInput()
                ->with('comment_error', 'Неверный ответ на вопрос. Попробуйте ещё раз.')
                ->with('scroll_to_comments', true);
        }
        $request->session()->forget($captchaKey);

        $modelClass = self::TYPES[$data['commentable_type']];
        $model = $modelClass::findOrFail($data['commentable_id']);

        // Первые 3 комментария пользователя идут на модерацию (антиспам)
        $userCommentsCount = Comment::where('user_id', $user->id)
            ->where('status', 'approved')
            ->count();
        $status = $userCommentsCount >= 3 ? 'approved' : 'pending';

        Comment::create([
            'user_id'          => $user->id,
            'commentable_type' => $modelClass,
            'commentable_id'   => $model->id,
            'parent_id'        => $data['parent_id'] ?: null,
            'body'             => strip_tags($data['body']),
            'status'           => $status,
            'approved_at'      => $status === 'approved' ? now() : null,
        ]);

        $msg = $status === 'approved'
            ? 'Комментарий опубликован'
            : 'Комментарий отправлен на проверку — появится после одобрения модератором';

        return back()
            ->with('comment_success', $msg)
            ->with('scroll_to_comments', true);
    }

    public function destroy(Comment $comment)
    {
        $user = auth()->user();
        abort_unless($user->isAdmin() || $user->id === $comment->user_id, 403);
        $comment->replies()->delete();
        $comment->delete();
        return back()->with('comment_success', 'Комментарий удалён');
    }

    // AJAX: лайк/дизлайк
    public function react(Request $request, Comment $comment)
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $request->validate(['type' => 'required|in:like,dislike']);

        $existing = CommentReaction::where('comment_id', $comment->id)
            ->where('user_id', auth()->id())
            ->first();

        if ($existing) {
            if ($existing->type === $request->type) {
                $existing->delete();
            } else {
                $existing->update(['type' => $request->type]);
            }
        } else {
            CommentReaction::create([
                'comment_id' => $comment->id,
                'user_id'    => auth()->id(),
                'type'       => $request->type,
            ]);
        }

        $comment->load('reactions');

        return response()->json([
            'likes'         => $comment->likes_count,
            'dislikes'      => $comment->dislikes_count,
            'user_reaction' => $comment->user_reaction,
        ]);
    }

    // AJAX: капча
    public function captcha(Request $request)
    {
        $request->validate([
            'type' => 'required|in:post,place,event',
            'id'   => 'required|integer',
        ]);

        [$question, $answer] = $this->generateCaptcha();
        $key = 'captcha_' . $request->type . '_' . $request->id;
        $request->session()->put($key, $answer);

        return response()->json(['question' => $question]);
    }

    private function generateCaptcha(): array
    {
        $ops = [
            function() { $a=rand(2,15); $b=rand(2,15); return ["$a + $b", $a+$b]; },
            function() { $a=rand(8,20); $b=rand(1,$a); return ["$a − $b", $a-$b]; },
            function() { $a=rand(2,9);  $b=rand(2,9);  return ["$a × $b", $a*$b]; },
        ];
        [$expr, $answer] = $ops[array_rand($ops)]();
        return ["Сколько будет $expr?", $answer];
    }
}
