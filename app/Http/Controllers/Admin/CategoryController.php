<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    // نمایش دسته‌بندی‌ها
  public function index()
{
    $categories = Category::parents()
        ->with(['children' => function ($query) {
            $query->orderBy('id', 'asc');
        }])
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

        return view('admin.categories.create', compact('parents'));
    }

    // ذخیره دسته‌بندی جدید
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')
                    ->whereNull('parent_id'),
            ],
            'is_active' => ['required', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        $category =  Category::create($validated);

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

        return view(
            'admin.categories.edit',
            compact('category', 'parents')
        );
    }

    // به‌روزرسانی دسته‌بندی
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')
                    ->whereNull('parent_id'),
            ],
            'is_active' => ['required', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0'],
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

        $category->update($validated);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', "دسته «{$category->name}» با موفقیت ویرایش شد.");
    }

    // حذف دسته‌بندی
    public function destroy(Category $category)
    {
        if ($category->children()->exists()) {
            return back()->with(
                'error',
                'ابتدا زیر‌دسته‌های این دسته را حذف کنید.'
            );
        }

        $categoryName = $category->name;

        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('deleted', "دسته «{$categoryName}» با موفقیت حذف شد.");
    }
}
