<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Color;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ColorController extends Controller
{
    // نمایش فهرست رنگ‌ها
    public function index()
    {
        $colors = Color::query()
            ->withCount('variants')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.colors.index', compact('colors'));
    }

    // فرم افزودن رنگ
    public function create()
    {
        return view('admin.colors.create');
    }

    // ثبت رنگ جدید
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'unique:colors,name',
            ],
            'hex_code' => [
                'required',
                'string',
                'regex:/^#[0-9A-Fa-f]{6}$/',
            ],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['hex_code'] = strtoupper($validated['hex_code']);
        $validated['is_active'] = $request->boolean('is_active');

        $color = Color::create($validated);

        return redirect()
            ->route('admin.colors.index')
            ->with('success', 'رنگ «' . $color->name . '» با موفقیت اضافه شد.');
    }

    // فرم ویرایش رنگ
    public function edit(Color $color)
    {
        return view('admin.colors.edit', compact('color'));
    }

    // ویرایش رنگ
    public function update(Request $request, Color $color)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('colors', 'name')->ignore($color->id),
            ],
            'hex_code' => [
                'required',
                'string',
                'regex:/^#[0-9A-Fa-f]{6}$/',
            ],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['hex_code'] = strtoupper($validated['hex_code']);
        $validated['is_active'] = $request->boolean('is_active');

        $color->update($validated);

        return redirect()
            ->route('admin.colors.index')
            ->with('success', 'رنگ «' . $color->name . '» با موفقیت ویرایش شد.');
    }

    // حذف رنگ
    public function destroy(Color $color)
    {
        if ($color->variants()->exists()) {
            return redirect()
                ->route('admin.colors.index')
                ->with('error', ' 
                این رنگ به یک محصول اختصاص داده شده است. ابتدا محصول مربوطه را حذف کنید، سپس می‌توانید این رنگ را حذف کنید.'
                );
        }

        $colorName = $color->name;

        $color->delete();

        return redirect()
            ->route('admin.colors.index')
            ->with('deleted', 'رنگ «' . $colorName . '» با موفقیت حذف شد.');
    }
}
