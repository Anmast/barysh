<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\NewsSubmission;
use App\Services\ImageService;
use Illuminate\Http\Request;

class NewsSubmissionController extends Controller
{
    public function create()
    {
        $categories = Category::ofType('news')->get();
        return view('news.submit', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:200',
            'category_id' => 'nullable|exists:categories,id',
            'body'        => 'required|string|min:50',
            'source_url'  => 'nullable|url|max:500',
            'cover_image' => 'nullable|image|max:5120',
        ], [
            'title.required'  => 'Укажите заголовок',
            'body.required'   => 'Напишите текст новости',
            'body.min'        => 'Текст должен быть не короче 50 символов',
            'source_url.url'  => 'Некорректный URL источника',
        ]);

        $data['user_id'] = auth()->id();
        $data['status']  = 'pending';

        if ($request->hasFile('cover_image')) {
            $imageService = new ImageService();
            $data['cover_image'] = $imageService->store($request->file('cover_image'), 'submissions', 1200, 85);
        }

        NewsSubmission::create($data);

        return redirect('/profile/news')
            ->with('success', 'Спасибо! Ваша новость отправлена на рассмотрение редактору.');
    }
}
