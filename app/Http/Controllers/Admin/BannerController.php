<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    private function positionName(string $position): string
    {
        return [
            'top' => 'بالای سایت',
            'hero' => 'اسلایدر اصلی',
            'bottom' => 'پایین سایت',
        ][$position] ?? 'نامشخص';
    }

    public function index()
    {
        $banners = Banner::with(['categories', 'brands'])
            ->latest()
            ->get();

        return view('admin.banners.index', compact('banners'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();

        return view('admin.banners.create', compact(
            'categories',
            'brands'
        ));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'position' => 'required|in:top,hero,bottom',
            'destination_type' => 'required|in:all_products,discounted,latest',

            'categories' => 'nullable|array',
            'categories.*' => 'required|integer|distinct|exists:categories,id',

            'brands' => 'nullable|array',
            'brands.*' => 'required|integer|distinct|exists:brands,id',

            'image' => 'required|image|mimes:jpg,jpeg,png,webp,gif|max:5120',
            'is_active' => 'nullable|boolean',
            'link' => 'nullable|string|max:2048',
        ], [
            'position.required' => 'لطفاً جایگاه نمایش بنر را انتخاب کنید.',
            'destination_type.required' => 'لطفاً نوع مقصد بنر را انتخاب کنید.',
            'image.required' => 'لطفاً تصویر بنر را انتخاب کنید.',
        ]);

        // حداقل یکی از فیلترها باید انتخاب شده باشد
        if (
            empty($validated['categories']) &&
            empty($validated['brands']) &&
            $validated['destination_type'] === 'all_products'
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'destination_type' => 'برای بنر باید دسته‌بندی، برند یا مقصدی غیر از همه محصولات انتخاب کنید.',
                ]);
        }

        $limit = [
            'top' => 3,
            'bottom' => 4,
        ];

        if (isset($limit[$validated['position']])) {
            $count = Banner::where('position', $validated['position'])->count();

            if ($count >= $limit[$validated['position']]) {
                return back()
                    ->withInput()
                    ->with('error', 'ظرفیت این جایگاه تکمیل شده است.');
            }
        }

        $banner = DB::transaction(function () use ($request, $validated) {
            $image = $request->file('image')->store('banners', 'public');

            $banner = Banner::create([
                'image' => $image,
                'link' => $validated['link'] ?? null,
                'position' => $validated['position'],
                'destination_type' => $validated['destination_type'],
                'is_active' => $request->boolean('is_active'),
            ]);

            $banner->categories()->sync($validated['categories'] ?? []);
            $banner->brands()->sync($validated['brands'] ?? []);

            return $banner;
        });

        return redirect()
            ->route('admin.banners.index')
            ->with(
                'success',
                'بنر جایگاه «' . $this->positionName($banner->position) . '» با موفقیت اضافه شد.'
            );
    }


    public function edit(Banner $banner)
    {
        $banner->load(['categories', 'brands']);

        $categories = Category::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();

        return view('admin.banners.edit', compact(
            'banner',
            'categories',
            'brands'
        ));
    }



    public function update(Request $request, Banner $banner)
    {
        $validated = $request->validate([
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:5120',
            'link' => 'nullable|string|max:2048',
            'position' => 'required|in:top,hero,bottom',
            'destination_type' => 'required|in:all_products,discounted,latest',
            'is_active' => 'nullable|boolean',

            'categories' => 'nullable|array',
            'categories.*' => 'required|integer|distinct|exists:categories,id',

            'brands' => 'nullable|array',
            'brands.*' => 'required|integer|distinct|exists:brands,id',
        ], [
            'position.required' => 'لطفاً جایگاه نمایش بنر را انتخاب کنید.',
            'destination_type.required' => 'لطفاً نوع مقصد بنر را انتخاب کنید.',
            'image.image' => 'فایل انتخاب‌شده باید تصویر باشد.',
            'image.mimes' => 'فرمت تصویر باید JPG، PNG، WEBP یا GIF باشد.',
            'image.max' => 'حجم تصویر نباید بیشتر از ۵ مگابایت باشد.',
        ]);

        // حداقل یکی از فیلترها باید انتخاب شده باشد
        if (
            empty($validated['categories']) &&
            empty($validated['brands']) &&
            $validated['destination_type'] === 'all_products'
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'destination_type' => 'برای بنر باید دسته‌بندی، برند یا مقصدی غیر از همه محصولات انتخاب کنید.',
                ]);
        }

        $limit = [
            'top' => 3,
            'bottom' => 4,
        ];

        if (
            isset($limit[$validated['position']]) &&
            $validated['position'] !== $banner->position
        ) {
            $count = Banner::where('position', $validated['position'])->count();

            if ($count >= $limit[$validated['position']]) {
                return back()
                    ->withInput()
                    ->with('error', 'ظرفیت جایگاه انتخاب‌شده تکمیل شده است.');
            }
        }

        $oldImage = $banner->image;   

        DB::transaction(function () use ($request, $validated, $banner) {
            $data = [
                'link' => $validated['link'] ?? null,
                'position' => $validated['position'],
                'destination_type' => $validated['destination_type'],
                'is_active' => $request->boolean('is_active'),
            ];

            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('banners', 'public');
            }

            $banner->update($data);

            $banner->categories()->sync($validated['categories'] ?? []);
            $banner->brands()->sync($validated['brands'] ?? []);
        });

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('admin.banners.index')
            ->with(
                'success',
                'بنر جایگاه «' . $this->positionName($banner->position) . '» با موفقیت ویرایش شد.'
            );
    }



    public function destroy(Banner $banner)
    {
        $positionName = $this->positionName($banner->position);

        DB::transaction(function () use ($banner) {
            $banner->categories()->detach();
            $banner->brands()->detach();

            $banner->delete();
        });

        Storage::disk('public')->delete($banner->image);

        return redirect()
            ->route('admin.banners.index')
            ->with(
                'success',
                'بنر جایگاه «' . $positionName . '» با موفقیت حذف شد.'
            );
    }
}
