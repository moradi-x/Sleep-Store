<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BrandController extends Controller
{
   public function index()
{
    $brands = Brand::query()
        ->orderBy('sort_order', 'asc')
        ->orderBy('id', 'asc')
        ->paginate(15);

    return view('admin.brands.index', compact('brands'));
}

    public function create()
    {
        return view('admin.brands.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:brands,name'],
            'logo' => ['nullable', 'image', 'mimes:webp', 'mimetypes:image/webp', 'max:2048'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')
                ->store('brands', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active');

       $brand =  Brand::create($validated);

        return redirect()
            ->route('admin.brands.index')
            ->with('success', 'برند «' . $brand->name . '» با موفقیت اضافه شد.');
    }

    public function edit(Brand $brand)
    {
        return view('admin.brands.edit', compact('brand'));
    }

    public function update(Request $request, Brand $brand)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('brands', 'name')->ignore($brand->id),
            ],
            'logo' => ['nullable', 'image', 'mimes:webp', 'mimetypes:image/webp', 'max:2048'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        if ($request->hasFile('logo')) {
            if ($brand->logo) {
                Storage::disk('public')->delete($brand->logo);
            }

            $validated['logo'] = $request->file('logo')
                ->store('brands', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active');

        $brand->update($validated);

        return redirect()
            ->route('admin.brands.index')
            ->with('success', 'اطلاعات برند «' . $brand->name . '» با موفقیت ویرایش شد.');
    }

 public function destroy(Brand $brand)
{
    // if ($brand->products()->exists()) {
    //     return redirect()
    //         ->route('admin.brands.index')
    //         ->with('error', 'این برند دارای محصول است و امکان حذف آن وجود ندارد.');
    // }

    $brandName = $brand->name;

    if ($brand->logo) {
        Storage::disk('public')->delete($brand->logo);
    }

    $brand->delete();

  return redirect()
    ->route('admin.brands.index')
    ->with('deleted', 'برند «' . $brandName . '» با موفقیت حذف شد.');
}
}
