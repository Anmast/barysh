<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceTariff;
use App\Models\Category;
use Illuminate\Http\Request;

class ServiceTariffsController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $tariffs = ServiceTariff::with('category')->orderBy('sort_order')->get();
        return view('admin.service_tariffs.index', compact('tariffs'));
    }

    public function create()
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $categories = Category::ofType('services')->get();
        return view('admin.service_tariffs.form', compact('categories'));
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $data = $request->validate([
            'name'          => 'required|string|max:100',
            'slug'          => 'required|string|max:50',
            'description'   => 'nullable|string|max:500',
            'duration_days' => 'required|integer|min:1|max:365',
            'price'         => 'required|numeric|min:0',
            'category_id'   => 'nullable|exists:categories,id',
            'is_featured'   => 'boolean',
            'is_top'        => 'boolean',
            'sort_order'    => 'integer',
            'is_active'     => 'boolean',
        ]);

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_top']      = $request->boolean('is_top');
        $data['is_active']   = $request->boolean('is_active');

        ServiceTariff::create($data);

        return redirect()->route('admin.service_tariffs.index')
            ->with('success', 'Тариф создан');
    }

    public function edit(ServiceTariff $serviceTariff)
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $categories = Category::ofType('services')->get();
        return view('admin.service_tariffs.form', [
            'tariff'     => $serviceTariff,
            'categories' => $categories,
        ]);
    }

    public function update(Request $request, ServiceTariff $serviceTariff)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $data = $request->validate([
            'name'          => 'required|string|max:100',
            'slug'          => 'required|string|max:50',
            'description'   => 'nullable|string|max:500',
            'duration_days' => 'required|integer|min:1|max:365',
            'price'         => 'required|numeric|min:0',
            'category_id'   => 'nullable|exists:categories,id',
            'is_featured'   => 'boolean',
            'is_top'        => 'boolean',
            'sort_order'    => 'integer',
            'is_active'     => 'boolean',
        ]);

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_top']      = $request->boolean('is_top');
        $data['is_active']   = $request->boolean('is_active');

        $serviceTariff->update($data);

        return redirect()->route('admin.service_tariffs.index')
            ->with('success', 'Тариф обновлён');
    }

    public function destroy(ServiceTariff $serviceTariff)
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $serviceTariff->delete();
        return back()->with('success', 'Тариф удалён');
    }
}
