<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreProduct;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StoreProductController extends Controller
{
    // فهرست محصولات حضوری
    public function index(Request $request)
    {
        $search = trim($request->input('search', ''));
        $status = $request->input('status', '');
        $inventory = $request->input('inventory', '');
        $sort = $request->input('sort', 'newest');

        if (!in_array($status, ['', '0', '1'], true)) {
            $status = '';
        }

        if (!in_array($inventory, ['', 'available', 'empty'], true)) {
            $inventory = '';
        }

        if (!in_array($sort, ['newest', 'oldest', 'name'], true)) {
            $sort = 'newest';
        }

        $query = StoreProduct::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($status !== '') {
            $query->where('is_active', (bool) $status);
        }

        if ($inventory === 'available') {
            $query->where('stock', '>', 0);
        } elseif ($inventory === 'empty') {
            $query->where('stock', '<=', 0);
        }

        if ($sort === 'name') {
            $query->orderBy('name');
        } else {
            $query->orderBy(
                'created_at',
                $sort === 'oldest' ? 'asc' : 'desc'
            )->orderBy('id', $sort === 'oldest' ? 'asc' : 'desc');
        }

        $products = $query->paginate(15)->withQueryString();

        $totalProducts = StoreProduct::count();
        $activeProducts = StoreProduct::where('is_active', true)->count();
        $inactiveProducts = StoreProduct::where('is_active', false)->count();
        $emptyProducts = StoreProduct::where('stock', '<=', 0)->count();

        return view('admin.store-products.index', compact(
            'products',
            'totalProducts',
            'activeProducts',
            'inactiveProducts',
            'emptyProducts',
            'search',
            'status',
            'inventory',
            'sort'
        ));
    }

    // صفحه افزودن محصول
    public function create()
    {
        return view('admin.store-products.create');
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
        return view('admin.store-products.edit', compact('storeProduct'));
    }

    // ویرایش محصول
  public function update(Request $request, StoreProduct $storeProduct)
{
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'code' => [
            'required',
            'string',
            'max:100',
            Rule::unique('store_products', 'code')->ignore($storeProduct->id),
        ],
        'purchase_price' => ['required', 'numeric', 'min:0'],
        'selling_price' => ['required', 'numeric', 'min:0'],
        'description' => ['nullable', 'string'],
        'is_active' => ['required', 'boolean'],
    ]);

    $storeProduct->update($validated);

    return redirect()
        ->route('admin.store-products.index')
        ->with('success', "محصول «{$storeProduct->name}» با موفقیت ویرایش شد.");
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
                ? 'محصول با موفقیت فعال شد.'
                : 'محصول با موفقیت غیرفعال شد.',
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
