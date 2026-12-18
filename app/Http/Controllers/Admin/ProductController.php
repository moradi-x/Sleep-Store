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
        // دریافت فیلترها
        $search = trim($request->input('search', ''));
        $categoryId = $request->input('category_id');
        $status = $request->input('status');
        $sort = $request->input('sort', 'newest');

        // اعتبارسنجی مقادیر فیلتر
        if (!in_array($sort, ['newest', 'oldest'], true)) {
            $sort = 'newest';
        }

        if (!in_array($status, ['', '0', '1'], true)) {
            $status = '';
        }

        $query = Product::with([
            'category',
            'brand',
            'variants.color',
        ])->withCount('variants');

        // جستجو فقط بر اساس نام محصول و SKU
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhereHas('variants', function ($variantQuery) use ($search) {
                        $variantQuery->where('sku', 'like', "%{$search}%");
                    });
            });
        }

        // فیلتر دسته‌بندی
        if ($categoryId !== null && $categoryId !== '') {
            $query->where('category_id', $categoryId);
        }

        // فیلتر وضعیت
        if ($status !== '') {
            $query->where('is_active', (bool) $status);
        }
        $inventory = $request->input('inventory', '');

        // فیلتر محصولات نیازمند بررسی موجودی
        if ($inventory === 'needs_review') {
            $query->where(function ($q) {
                $q->whereDoesntHave('variants')
                    ->orWhereHas('variants', function ($variantQuery) {
                        $variantQuery->where('stock', '<=', 0);
                    });
            });
        }

        $inventory = $request->input('inventory', '');

        if (!in_array($inventory, ['', 'needs_review'], true)) {
            $inventory = '';
        }


        // فیلتر محصولات نیازمند بررسی موجودی
        if ($inventory === 'needs_review') {
            $query->where(function ($q) {
                $q->whereDoesntHave('variants')
                    ->orWhereHas('variants', function ($variantQuery) {
                        $variantQuery->where('stock', '<=', 0);
                    });
            });
        }

        // مرتب‌سازی
        $query->orderBy(
            'created_at',
            $sort === 'oldest' ? 'asc' : 'desc'
        )->orderBy('id', $sort === 'oldest' ? 'asc' : 'desc');

        // دریافت محصولات
        $products = $query->paginate(15)->withQueryString();

        // آمار محصولات
        $totalProducts = Product::count();

        $activeProducts = Product::where('is_active', true)->count();

        $inactiveProducts = Product::where('is_active', false)->count();

        $needsReviewProducts = Product::whereDoesntHave('variants')
            ->orWhereHas('variants', function ($query) {
                $query->where('stock', '<=', 0);
            })
            ->count();

        $needsReviewProducts = Product::where(function ($query) {
            $query->whereDoesntHave('variants')
                ->orWhereHas('variants', function ($variantQuery) {
                    $variantQuery->where('stock', '<=', 0);
                });
        })->count();


        $categories = Category::with('parent')
            ->orderByRaw('COALESCE(parent_id, id)')
            ->orderByRaw('CASE WHEN parent_id IS NULL THEN 0 ELSE 1 END')
            ->orderBy('name')
            ->get();



        return view('admin.products.index', compact(
            'products',
            'totalProducts',
            'activeProducts',
            'inactiveProducts',
            'categories',
            'inventory',
            'needsReviewProducts',
            'search',
            'categoryId',
            'status',
            'sort',
            'inventory',
            'needsReviewProducts',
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


    // مشاهده جزئیات محصول
    public function show(Product $product)
    {
        $product->load([
            'category',
            'brand',
            'features',
            'variants.color',
            'images',
        ]);

        return view('admin.products.show', compact('product'));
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

            session()->put(
                'success',
                "محصول «{$product->name}» با موفقیت ایجاد شد."
            );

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
            ->with('success', "محصول «{$product->name}» با موفقیت ایجاد شد.");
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

            session()->put(
                'success',
                "محصول «{$product->name}» با موفقیت ویرایش شد."
            );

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
            ->with('success', "محصول «{$product->name}» با موفقیت ویرایش شد.");
    }

    // حذف محصول
    public function destroy(Product $product)
    {
        // ذخیره نام محصول قبل از حذف
        $productName = $product->name;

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
            ->with('danger', "محصول «{$productName}» با موفقیت حذف شد.");
    }
    // تغییر وضعیت فعال و غیرفعال محصول
    public function toggleStatus(Product $product)
    {
        $product->is_active = !$product->is_active;
        $product->save();

        return response()->json([
            'success' => true,
            'message' => $product->is_active
                ? 'محصول با موفقیت فعال شد.'
                : 'محصول با موفقیت غیرفعال شد.',
            'is_active' => (bool) $product->is_active,
        ]);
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

        // بررسی شناسه و رنگ واریشن‌ها
        foreach ($variantRows as $index => $row) {
            $variantId = $row['id'] ?? null;
            $colorId = $row['color_id'] ?? null;

            if ($variantId) {
                $variantId = (int) $variantId;

                if (
                    !$existingVariants->has($variantId) ||
                    isset($seenIds[$variantId])
                ) {
                    throw ValidationException::withMessages([
                        "variants.{$index}.id" =>
                        'واریشن انتخاب‌شده معتبر نیست.',
                    ]);
                }

                $seenIds[$variantId] = true;

                $plannedColors[(string) $variantId] = $colorId ?: null;
            } else {
                $plannedColors['new_' . $index] = $colorId ?: null;
            }
        }

        // جلوگیری از ثبت رنگ تکراری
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

        // ثبت و ویرایش واریشن‌ها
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
                // ویرایش واریشن موجود
                $variant = $existingVariants->get((int) $variantId);

                $variant->update($data);
            } else {
                // تولید SKU جدید
                $sku = $this->generateNextSku();

                // ساخت واریشن بدون ذخیره فوری
                $newVariant = $product->variants()->make($data);

                // ثبت SKU قبل از ذخیره در دیتابیس
                $newVariant->forceFill([
                    'sku' => $sku,
                ]);

                $newVariant->save();
            }
        }

        // واریشن‌هایی که از فرم ارسال نشده‌اند حذف نمی‌شوند.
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
            ->map(fn($id) => (int) $id)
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
