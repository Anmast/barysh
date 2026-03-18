<?php

// ============================================================
// app/Http/Controllers/Admin/EventsController.php
// ============================================================

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Place;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Services\ImageService;

class EventsController extends Controller
{
    public function index()
    {
        $events = Event::with('place')->orderByDesc('starts_at')->paginate(20);
        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        abort_unless(auth()->user()->canAccess('events', 'can_create'), 403, 'Нет прав на создание событий');
        $places = Place::active()->orderBy('name')->get();
        return view('admin.events.form', compact('places'));
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->canAccess('events', 'can_create'), 403, 'Нет прав на создание событий');
        $data = $this->validateEvent($request);

        if ($request->hasFile('cover_image')) {
            $imageService = new ImageService();
            $data['cover_image'] = $imageService->store($request->file('cover_image'), 'events');
        }

        $data['user_id'] = auth()->id();
        
        $slug = Str::slug($data['title']);
        // Проверяем уникальность, если дубль — добавляем порядковый номер
        $originalSlug = $slug;
        $count = 1;
        while (Event::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }
        $data['slug'] = $slug;

        Event::create($data);

        return redirect()->route('admin.events.index')->with('success', 'Событие добавлено');
    }

    public function edit(Event $event)
    {
        abort_unless(auth()->user()->canAccess('events', 'can_edit'), 403, 'Нет прав на редактирование событий');
        $places = Place::active()->orderBy('name')->get();
        return view('admin.events.form', compact('event', 'places'));
    }

    public function update(Request $request, Event $event)
    {
        abort_unless(auth()->user()->canAccess('events', 'can_edit'), 403, 'Нет прав на редактирование событий');
        $data = $this->validateEvent($request);

        if ($request->hasFile('cover_image')) {
            $imageService = new ImageService();
            $imageService->delete($event->cover_image);
            $data['cover_image'] = $imageService->store($request->file('cover_image'), 'events');
        }

        $event->update($data);

        return redirect()->route('admin.events.index')->with('success', 'Событие обновлено');
    }

    public function destroy(Event $event)
    {
        abort_unless(auth()->user()->canAccess('events', 'can_delete'), 403, 'Нет прав на удаление событий');
        if ($event->cover_image) \Storage::disk('public')->delete($event->cover_image);
        $event->delete();
        return back()->with('success', 'Событие удалено');
    }

    private function validateEvent(Request $request): array
    {
        return $request->validate([
            'title'         => 'required|string|max:200',
            'description'   => 'required|string',
            'cover_image'   => 'nullable|image|max:8192',
            'price'         => 'nullable|numeric|min:0',
            'starts_at'     => 'required|date',
            'ends_at'       => 'nullable|date|after:starts_at',
            'location_text' => 'nullable|string|max:300',
            'place_id'      => 'nullable|exists:places,id',
            'status'        => 'required|in:draft,published,cancelled',
        ]);
    }
}
