<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreProduct;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class StoreProductController extends Controller
{
    // فهرست محصولات حضوری
   
public function index(Request $request)
{
    $search = trim($request->input('search', ''));
    $status = $request->input('status', '');
    $categoryId = $request->input('category_id', '');
    $sort = $request->input('sort', 'newest');
    $inventory = $request->input('inventory', '');

    if (!in_array($status, ['', '0', '1'], true)) {
        $status = '';
    }

    if (!in_array($sort, ['newest', 'oldest', 'name'], true)) {
        $sort = 'newest';
    }

    if ($inventory !== 'empty') {
        $inventory = '';
    }

    $query = StoreProduct::with('category.parent');

    if ($search !== '') {
        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
                ->orWhere('code', 'like', "%{$search}%");
        });
    }

    if ($status !== '') {
        $query->where('is_active', (bool) $status);
    }

    if ($categoryId !== '' && ctype_digit((string) $categoryId)) {
        $query->where('category_id', $categoryId);
    } else {
        $categoryId = '';
    }

    // نمایش محصولات با موجودی صفر
    if ($inventory === 'empty') {
        $query->where('stock', '<=', 0);
    }

    if ($sort === 'name') {
        $query->orderBy('name');
    } else {
        $query->orderBy(
            'created_at',
            $sort === 'oldest' ? 'asc' : 'desc'
        )->orderBy(
            'id',
            $sort === 'oldest' ? 'asc' : 'desc'
        );
    }

    $products = $query->paginate(15)->withQueryString();

    $categories = Category::with('parent')
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->orderBy('name')
        ->get();

    $totalProducts = StoreProduct::count();
    $activeProducts = StoreProduct::where('is_active', true)->count();
    $inactiveProducts = StoreProduct::where('is_active', false)->count();
    $emptyProducts = StoreProduct::where('stock', '<=', 0)->count();

    return view('admin.store-products.index', compact(
        'products',
        'categories',
        'totalProducts',
        'activeProducts',
        'inactiveProducts',
        'emptyProducts',
        'search',
        'status',
        'categoryId',
        'sort',
        'inventory'
    ));
}


    // صفحه افزودن محصول
    public function create()
    {
        $categories = Category::with('parent')
            ->where('is_active', true)
            ->orderByRaw('COALESCE(parent_id, id)')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.store-products.create', compact('categories'));
    }
    // ثبت محصول جدید

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'category_id' => ['required', 'exists:categories,id'],
            'is_active' => ['required', 'boolean'],
        ]);

        $product = \Illuminate\Support\Facades\DB::transaction(function () use ($validated) {

            $now = now();

            \Illuminate\Support\Facades\DB::table('store_product_sequences')
                ->insertOrIgnore([
                    'id' => 1,
                    'last_number' => 999,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

            $sequence = \Illuminate\Support\Facades\DB::table('store_product_sequences')
                ->where('id', 1)
                ->lockForUpdate()
                ->first();

            $nextNumber = $sequence->last_number + 1;

            $code = 'E-' . $nextNumber;

            // جلوگیری از تکرار کدهای قبلی
            while (StoreProduct::where('code', $code)->exists()) {
                $nextNumber++;
                $code = 'E-' . $nextNumber;
            }

            \Illuminate\Support\Facades\DB::table('store_product_sequences')
                ->where('id', 1)
                ->update([
                    'last_number' => $nextNumber,
                    'updated_at' => $now,
                ]);

            $validated['code'] = $code;

            return StoreProduct::create($validated);
        });

        return redirect()
            ->route('admin.store-products.index')
            ->with('success', "محصول «{$product->name}» با کد {$product->code} با موفقیت ثبت شد.");
    }


    // صفحه ویرایش محصول
    public function edit(StoreProduct $storeProduct)
    {
        $categories = Category::with('parent')
            ->where('is_active', true)
            ->orderByRaw('COALESCE(parent_id, id)')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.store-products.edit', compact(
            'storeProduct',
            'categories'
        ));
    }

    // ویرایش محصول

    public function update(Request $request, StoreProduct $storeProduct)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
        ]);

        $storeProduct->update($validated);

        return redirect()
            ->route('admin.store-products.index')
            ->with('success', "محصول «{$storeProduct->name}» با کد {$storeProduct->code} با موفقیت ویرایش شد.");
    }

    // صفحه نمایش جزئیات محصول
    public function show(StoreProduct $storeProduct)
    {
        $storeProduct->load('category.parent');
        return view('admin.store-products.show', compact('storeProduct'));
    }

    // حذف محصول
    public function destroy(StoreProduct $storeProduct)
    {
        if ($storeProduct->saleItems()->exists()) {
            return redirect()
                ->route('admin.store-products.index')
                ->with('danger', 'این محصول سابقه فروش دارد و قابل حذف نیست. می‌توانید آن را غیرفعال کنید.');
        }

        $productName = $storeProduct->name;

        $storeProduct->delete();

        return redirect()
            ->route('admin.store-products.index')
            ->with('success', "محصول «{$productName}» با موفقیت حذف شد.");
    }

    // تغییر وضعیت فعال و غیرفعال
    public function toggleStatus(StoreProduct $storeProduct)
    {
        $storeProduct->is_active = !$storeProduct->is_active;
        $storeProduct->save();

        return response()->json([
            'success' => true,
            'message' => $storeProduct->is_active
                ? 'محصول فعال شد.'
                : 'محصول غیرفعال شد.',
            'is_active' => (bool) $storeProduct->is_active,
        ]);
    }

    // افزایش موجودی محصول
    public function addStock(Request $request, StoreProduct $storeProduct)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
            'purchase_price' => ['nullable', 'numeric', 'min:0'],
        ]);

        $storeProduct->increment('stock', $validated['quantity']);

        // در صورت وارد کردن قیمت خرید جدید، آخرین قیمت خرید به‌روزرسانی می‌شود.
        if (
            array_key_exists('purchase_price', $validated) &&
            $validated['purchase_price'] !== null
        ) {
            $storeProduct->update([
                'purchase_price' => $validated['purchase_price'],
            ]);
        }

        return redirect()
            ->route('admin.store-products.index')
            ->with('success', "موجودی محصول «{$storeProduct->name}» افزایش یافت.");
    }
}
