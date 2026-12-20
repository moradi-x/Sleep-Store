<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class StoreSaleDashboardDemoSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            // حذف فاکتورهای آزمایشی اجرای قبلی
            $oldSaleIds = DB::table('store_sales')
                ->where('invoice_number', 'like', 'DEMO-%')
                ->pluck('id');

            if ($oldSaleIds->isNotEmpty()) {
                DB::table('store_sale_items')
                    ->whereIn('store_sale_id', $oldSaleIds)
                    ->delete();

                DB::table('store_sales')
                    ->whereIn('id', $oldSaleIds)
                    ->delete();
            }

            // دسته‌بندی‌های موجود
            $categoryIds = DB::table('categories')
                ->pluck('id')
                ->values();

            // محصولات آزمایشی
            $productNames = [
                'تشک طبی یک نفره',
                'بالش مموری فوم',
                'بالش الیاف',
                'لحاف دو نفره',
                'روتختی دونفره',
                'محافظ تشک',
                'ملحفه کشدار',
                'پتو یک نفره',
                'روبالشی پنبه‌ای',
                'تشک کودک',
                'خوشخواب دونفره',
                'ست کاور لحاف',
            ];

            $products = collect();

            foreach ($productNames as $index => $name) {

                $code = 'DEMO-DASH-' . str_pad(
                    $index + 1,
                    3,
                    '0',
                    STR_PAD_LEFT
                );

                $product = DB::table('store_products')
                    ->where('code', $code)
                    ->first();

                if (!$product) {

                    $sellingPrice = random_int(500000, 8000000);

                    $productId = DB::table('store_products')
                        ->insertGetId([
                            'category_id' => $categoryIds->isNotEmpty()
                                ? $categoryIds[$index % $categoryIds->count()]
                                : null,

                            'name' => $name,
                            'code' => $code,
                            'purchase_price' => (int) ($sellingPrice * 0.65),
                            'selling_price' => $sellingPrice,

                            // چند محصول برای تست موجودی صفر
                            'stock' => $index === 10 ? 0 : ($index === 9 ? 2 : 20),

                            'description' => 'محصول آزمایشی داشبورد',
                            'is_active' => true,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);

                    $product = DB::table('store_products')
                        ->where('id', $productId)
                        ->first();
                }

                $products->push($product);
            }

            // تولید فاکتور در ۱۲ ماه اخیر
            $now = Carbon::now();

            $firstMonth = $now->copy()
                ->startOfMonth()
                ->subMonths(11);

            for ($monthIndex = 0; $monthIndex < 12; $monthIndex++) {

                $month = $firstMonth->copy()->addMonths($monthIndex);

                // تعداد فاکتورهای هر ماه
                $invoiceCount = random_int(6, 10);

                for ($invoiceIndex = 1; $invoiceIndex <= $invoiceCount; $invoiceIndex++) {

                    $soldAt = $month->copy()
                        ->addDays(random_int(0, $month->daysInMonth - 1))
                        ->setTime(
                            random_int(9, 21),
                            random_int(0, 59)
                        );

                    // انتخاب ۱ تا ۴ محصول متفاوت
                    $selectedProducts = $products->random(
                        random_int(1, 4)
                    );

                    $items = [];
                    $totalAmount = 0;

                    foreach ($selectedProducts as $product) {

                        $quantity = random_int(1, 3);

                        // قیمت فروش واقعی
                        $sellingPrice = (int) round(
                            $product->selling_price *
                            random_int(85, 100) / 100
                        );

                        $purchasePrice = (int) $product->purchase_price;

                        $itemTotal = $quantity * $sellingPrice;

                        $totalAmount += $itemTotal;

                        $items[] = [
                            'store_product_id' => $product->id,
                            'product_name' => $product->name,
                            'product_code' => $product->code,
                            'quantity' => $quantity,
                            'purchase_price' => $purchasePrice,
                            'selling_price' => $sellingPrice,
                            'total_price' => $itemTotal,
                            'created_at' => $soldAt,
                            'updated_at' => $soldAt,
                        ];
                    }

                    // تخفیف فاکتور
                    $discountPercent = random_int(0, 15);

                    $discountAmount = (int) round(
                        $totalAmount * $discountPercent / 100
                    );

                    $finalAmount = $totalAmount - $discountAmount;

                    // حدود ۱۰ درصد فاکتورها لغوشده باشند
                    $isCancelled = random_int(1, 10) === 1;

                    $invoiceNumber = 'DEMO-' .
                        $month->format('Ym') . '-' .
                        str_pad($invoiceIndex, 4, '0', STR_PAD_LEFT);

                    $saleId = DB::table('store_sales')
                        ->insertGetId([
                            'invoice_number' => $invoiceNumber,
                            'total_amount' => $totalAmount,
                            'discount_amount' => $discountAmount,
                            'final_amount' => $finalAmount,
                            'sold_at' => $soldAt,
                            'is_cancelled' => $isCancelled,
                            'created_at' => $soldAt,
                            'updated_at' => $soldAt,
                        ]);

                    foreach ($items as $item) {
                        $item['store_sale_id'] = $saleId;

                        DB::table('store_sale_items')->insert($item);
                    }
                }
            }

        });

        $this->command->info('اطلاعات آزمایشی داشبورد فروش حضوری با موفقیت ایجاد شد.');
    }
}
