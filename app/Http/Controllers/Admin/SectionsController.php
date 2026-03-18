<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Section;
use App\Services\ImageService;
use Illuminate\Http\Request;

class SectionsController extends Controller
{
    public function index()
    {
        $sections = Section::orderBy('sort_order')->get();
        return view('admin.sections.index', compact('sections'));
    }

    public function create()
    {
        return view('admin.sections.form');
    }

    public function store(Request $request)
    {
        $data = $this->validateSection($request);

        if ($request->hasFile('image')) {
            $imageService = new ImageService();
            $data['image'] = $imageService->store($request->file('image'), 'sections', 1200, 82);
        }

        Section::create($data);

        return redirect()->route('admin.sections.index')->with('success', 'Раздел создан');
    }

    public function edit(Section $section)
    {
        return view('admin.sections.form', compact('section'));
    }

    public function update(Request $request, Section $section)
    {
        $data = $this->validateSection($request);

        if ($request->hasFile('image')) {
            $imageService = new ImageService();
            if ($section->image) $imageService->delete($section->image);
            $data['image'] = $imageService->store($request->file('image'), 'sections', 1200, 82);
        } elseif ($request->delete_image) {
            $imageService = new ImageService();
            $imageService->delete($section->image);
            $data['image'] = null;
        }

        $section->update($data);

        return redirect()->route('admin.sections.index')->with('success', 'Раздел обновлён');
    }
    public function categories(Section $section)
    {
        $categories = \App\Models\Category::ofType($section->slug)->get();
        $html = view('admin.sections.categories_partial', compact('section', 'categories'))->render();
    
        return response()->json([
            'section_name' => $section->name,
            'section_slug' => $section->slug,
            'html'         => $html,
        ]);
    }
    public function destroy(Section $section)
    {
        if ($section->image) {
            (new ImageService())->delete($section->image);
        }
        $section->delete();
        return back()->with('success', 'Раздел удалён');
    }

    private function validateSection(Request $request): array
    {
        return $request->validate([
            'name'            => 'required|string|max:100',
            'slug'            => 'required|string|max:100',
            'h1'              => 'nullable|string|max:200',
            'slogan'          => 'nullable|string|max:200',
            'description'     => 'nullable|string',
            'icon'            => 'nullable|string|max:10',
            'url'             => 'required|string|max:200',
            'image'           => 'nullable|image|max:5120',
            'in_menu'         => 'boolean',
            'is_active'       => 'boolean',
            'sort_order'      => 'nullable|integer',
            'seo_title'       => 'nullable|string|max:60',
            'seo_description' => 'nullable|string|max:160',
            'seo_keywords'    => 'nullable|string|max:200',
        ]);
    }
}
