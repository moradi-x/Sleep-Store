<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Feature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    // نمایش دسته‌بندی‌ها
    public function index()
    {
        $categories = Category::parents()
            ->with([
                'features:id,name',
                'children' => function ($query) {
                    $query->with('features:id,name')
                        ->orderBy('id', 'asc');
                },
            ])
            ->orderBy('id', 'asc')
            ->paginate(15);

        return view('admin.categories.index', compact('categories'));
    }

    // فرم ایجاد دسته‌بندی
    public function create()
    {
        $parents = Category::parents()
            ->orderBy('name')
            ->get();

        $features = Feature::orderBy('name')->get();

        return view('admin.categories.create', compact('parents', 'features'));
    }

    // ذخیره دسته‌بندی جدید
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')->whereNull('parent_id'),
            ],

            'is_active' => ['required', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0'],

            'features' => ['nullable', 'array'],
            'features.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('features', 'id'),
            ],
        ]);

        $featureIds = $validated['features'] ?? [];

        unset($validated['features']);

        // ذخیره تصویر دسته‌بندی
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('categories', 'public');
        }

        $category = Category::create($validated);

        $category->features()->sync($featureIds);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', "دسته «{$category->name}» با موفقیت ایجاد شد.");
    }

    // فرم ویرایش دسته‌بندی
    public function edit(Category $category)
    {
        $parents = Category::parents()
            ->where('id', '!=', $category->id)
            ->orderBy('name')
            ->get();

        $features = Feature::orderBy('name')->get();

        $category->load('features');

        return view(
            'admin.categories.edit',
            compact('category', 'parents', 'features')
        );
    }

    // به‌روزرسانی دسته‌بندی
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'remove_image' => ['nullable', 'boolean'],

            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')->whereNull('parent_id'),
            ],

            'is_active' => ['required', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0'],

            'features' => ['nullable', 'array'],
            'features.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('features', 'id'),
            ],
        ]);

        // دسته دارای زیر‌دسته نمی‌تواند زیر‌دسته شود
        if (
            $category->children()->exists() &&
            !empty($validated['parent_id'])
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'parent_id' => 'دسته دارای زیر‌دسته نمی‌تواند زیر‌دسته دسته دیگری شود.',
                ]);
        }

        // جلوگیری از انتخاب خود دسته به عنوان والد
        if (
            isset($validated['parent_id']) &&
            (int) $validated['parent_id'] === $category->id
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'parent_id' => 'یک دسته نمی‌تواند والد خودش باشد.',
                ]);
        }

        $featureIds = $validated['features'] ?? [];

        unset(
            $validated['features'],
            $validated['remove_image']
        );

        // اگر تصویر جدید انتخاب شده باشد
        if ($request->hasFile('image')) {

            // حذف تصویر قبلی
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }

            // ذخیره تصویر جدید
            $validated['image'] = $request->file('image')
                ->store('categories', 'public');
        }

        // اگر تصویر جدید انتخاب نشده و درخواست حذف تصویر وجود داشته باشد
        elseif ($request->boolean('remove_image')) {

            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }

            $validated['image'] = null;
        }

        $category->update($validated);

        $category->features()->sync($featureIds);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', "دسته «{$category->name}» با موفقیت ویرایش شد.");
    }

    // حذف دسته‌بندی
    public function destroy(Category $category)
    {
        // بررسی وجود زیردسته
        if ($category->children()->exists()) {
            return back()->with(
                'error',
                'ابتدا زیردسته‌های این دسته را حذف کنید.'
            );
        }

        // بررسی اتصال به محصولات فروش آنلاین
        if ($category->products()->exists()) {
            return back()->with(
                'error',
                'این دسته‌بندی به محصولات فروش آنلاین متصل است و امکان حذف آن وجود ندارد.'
            );
        }

        // بررسی اتصال به محصولات فروش حضوری
        if ($category->storeProducts()->exists()) {
            return back()->with(
                'error',
                'این دسته‌بندی به محصولات فروش حضوری متصل است و امکان حذف آن وجود ندارد.'
            );
        }

        $categoryName = $category->name;

        // حذف تصویر دسته‌بندی
        if ($category->image) {
            Storage::disk('public')->delete($category->image);
        }

        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('deleted', "دسته «{$categoryName}» با موفقیت حذف شد.");
    }
}
