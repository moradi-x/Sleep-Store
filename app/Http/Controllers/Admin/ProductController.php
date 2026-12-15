<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Color;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    // فهرست محصولات
    public function index(Request $request)
    {
        $query = Product::with(['category', 'brand'])
            ->withCount('variants');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        if (
            $request->filled('status') &&
            in_array($request->status, ['0', '1'], true)
        ) {
            $query->where('is_active', $request->status);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $products = $query->latest()
            ->paginate(15)
            ->withQueryString();

        $categories = Category::with('parent')
            ->orderBy('name')
            ->get();

        return view('admin.products.index', compact(
            'products',
            'categories'
        ));
    }

    // صفحه افزودن محصول
    public function create()
    {
        $categories = Category::with('features')
            ->orderBy('name')
            ->get();

        $brands = Brand::orderBy('name')->get();

        $colors = Color::orderBy('name')->get();

        return view('admin.products.create', compact(
            'categories',
            'brands',
            'colors'
        ));
    }

    // ثبت محصول جدید
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'name' => ['required', 'string', 'max:255'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],

            'features' => ['nullable', 'array'],
            'features.*' => ['nullable', 'string', 'max:1000'],

            'variants' => ['nullable', 'array'],
            'variants.*.id' => ['nullable', 'integer'],
            'variants.*.color_id' => ['nullable', 'integer', 'exists:colors,id'],
            'variants.*.price' => ['required', 'integer', 'min:0'],
            'variants.*.stock' => ['required', 'integer', 'min:0'],
        ]);

        $product = DB::transaction(function () use ($validated) {

            $features = $validated['features'] ?? [];
            $variants = $validated['variants'] ?? [];

            unset(
                $validated['features'],
                $validated['variants']
            );

            $validated['slug'] = $this->generateUniqueSlug(
                $validated['name']
            );

            $product = Product::create($validated);

            $this->syncProductFeatures(
                $product,
                $product->category_id,
                $features
            );

            $this->syncProductVariants(
                $product,
                $variants
            );

            return $product;
        });

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'محصول با موفقیت ثبت شد.',
                'product_id' => $product->id,

                'image_routes' => [
                    'main' => route(
                        'admin.products.images.main.update',
                        $product
                    ),

                    'gallery' => route(
                        'admin.products.images.gallery.store',
                        $product
                    ),

                    'index' => route(
                        'admin.products.images.index',
                        $product
                    ),
                ],

                'redirect_url' => route('admin.products.index'),
            ]);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'محصول با موفقیت ثبت شد.');
    }

    // صفحه ویرایش محصول
    public function edit(Product $product)
    {
        $product->load([
            'features',
            'variants.color',
        ]);

        $categories = Category::with('features')
            ->orderBy('name')
            ->get();

        $brands = Brand::orderBy('name')->get();

        $colors = Color::orderBy('name')->get();

        return view('admin.products.edit', compact(
            'product',
            'categories',
            'brands',
            'colors'
        ));
    }

    // ویرایش اطلاعات محصول
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'name' => ['required', 'string', 'max:255'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],

            'features' => ['nullable', 'array'],
            'features.*' => ['nullable', 'string', 'max:1000'],

            'variants' => ['nullable', 'array'],
            'variants.*.id' => ['nullable', 'integer'],
            'variants.*.color_id' => ['nullable', 'integer', 'exists:colors,id'],
            'variants.*.price' => ['required', 'integer', 'min:0'],
            'variants.*.stock' => ['required', 'integer', 'min:0'],
        ]);

        DB::transaction(function () use ($validated, $product) {

            $features = $validated['features'] ?? [];
            $variants = $validated['variants'] ?? [];

            unset(
                $validated['features'],
                $validated['variants'],
                $validated['slug']
            );

            $product->update($validated);

            $this->syncProductFeatures(
                $product,
                $product->category_id,
                $features
            );

            $this->syncProductVariants(
                $product,
                $variants
            );
        });

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'اطلاعات محصول با موفقیت ویرایش شد.',
                'product_id' => $product->id,

                'image_routes' => [
                    'main' => route(
                        'admin.products.images.main.update',
                        $product
                    ),

                    'gallery' => route(
                        'admin.products.images.gallery.store',
                        $product
                    ),

                    'index' => route(
                        'admin.products.images.index',
                        $product
                    ),
                ],

                'redirect_url' => route('admin.products.index'),
            ]);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'اطلاعات محصول با موفقیت ویرایش شد.');
    }

    // حذف محصول
    public function destroy(Product $product)
    {
        $mainImage = $product->main_image;

        $galleryImages = $product->images()
            ->pluck('image')
            ->all();

        DB::transaction(function () use ($product) {
            $product->delete();
        });

        $paths = array_filter(array_merge(
            [$mainImage],
            $galleryImages
        ));

        if (!empty($paths)) {
            Storage::disk('public')->delete($paths);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'محصول با موفقیت حذف شد.');
    }

    // ثبت و ویرایش واریشن‌های محصول
    private function syncProductVariants(
        Product $product,
        array $variantRows
    ): void {
        $existingVariants = $product->variants()
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        $plannedColors = [];

        foreach ($existingVariants as $id => $variant) {
            $plannedColors[(string) $id] = $variant->color_id;
        }

        $seenIds = [];

       foreach ($variantRows as $row) {

    $variantId = $row['id'] ?? null;

    $data = [
        'color_id' => !empty($row['color_id'])
            ? (int) $row['color_id']
            : null,

        'price' => (int) $row['price'],
        'stock' => (int) $row['stock'],
    ];

    if ($variantId) {

        $variant = $existingVariants->get((int) $variantId);

        $variant->update($data);

    } else {

    // تولید SKU جدید
    $sku = $this->generateNextSku();

    // ساخت واریشن بدون ذخیره در دیتابیس
    $newVariant = $product->variants()->make($data);

    // تعیین SKU قبل از ذخیره
    $newVariant->sku = $sku;

    // ذخیره واریشن همراه با SKU
    $newVariant->save();
}
}

// واریشن‌هایی که در فرم ارسال نشده‌اند حذف نمی‌شوند.
        // جلوگیری از ثبت رنگ تکراری برای یک محصول
        $usedColors = [];

        foreach ($plannedColors as $colorId) {

            if ($colorId === null || $colorId === '') {
                continue;
            }

            $colorId = (int) $colorId;

            if (isset($usedColors[$colorId])) {
                throw ValidationException::withMessages([
                    'variants' =>
                        'هر رنگ فقط یک‌بار برای هر محصول قابل ثبت است.',
                ]);
            }

            $usedColors[$colorId] = true;
        }

        foreach ($variantRows as $row) {

            $variantId = $row['id'] ?? null;

            $data = [
                'color_id' => !empty($row['color_id'])
                    ? (int) $row['color_id']
                    : null,

                'price' => (int) $row['price'],
                'stock' => (int) $row['stock'],
            ];

            if ($variantId) {

                $variant = $existingVariants->get((int) $variantId);

                $variant->update($data);

            } else {

                $sku = $this->generateNextSku();

                $product->variants()->create(array_merge(
                    $data,
                    ['sku' => $sku]
                ));
            }
        }

        // واریشن‌هایی که در فرم ارسال نشده‌اند حذف نمی‌شوند.
    }

    // تولید SKU یکتا و متوالی
    private function generateNextSku(): int
    {
        DB::table('variant_sku_counters')->insertOrIgnore([
            'id' => 1,
            'next_sku' => 1001,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $counter = DB::table('variant_sku_counters')
            ->where('id', 1)
            ->lockForUpdate()
            ->first();

        if (!$counter) {
            throw new \RuntimeException(
                'خطا در دریافت شمارنده SKU.'
            );
        }

        $sku = (int) $counter->next_sku;

        DB::table('variant_sku_counters')
            ->where('id', 1)
            ->update([
                'next_sku' => $sku + 1,
                'updated_at' => now(),
            ]);

        return $sku;
    }

    // اتصال ویژگی‌ها و مقادیر آن‌ها به محصول
    private function syncProductFeatures(
        Product $product,
        int $categoryId,
        array $featureValues
    ): void {
        $allowedFeatureIds = Category::findOrFail($categoryId)
            ->features()
            ->pluck('features.id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $syncData = [];

        foreach ($featureValues as $featureId => $value) {

            if (
                !ctype_digit((string) $featureId) ||
                !in_array((int) $featureId, $allowedFeatureIds, true)
            ) {
                throw ValidationException::withMessages([
                    'features' =>
                        'یکی از ویژگی‌های انتخاب‌شده متعلق به این دسته‌بندی نیست.',
                ]);
            }

            $value = trim((string) $value);

            if ($value === '') {
                continue;
            }

            $syncData[(int) $featureId] = [
                'value' => $value,
            ];
        }

        $product->features()->sync($syncData);
    }

    // ساخت اسلاگ یکتا
    private function generateUniqueSlug(string $name): string
    {
        $slug = Str::slug($name);

        if ($slug === '') {
            $slug = 'product';
        }

        $originalSlug = $slug;
        $counter = 1;

        while (Product::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
