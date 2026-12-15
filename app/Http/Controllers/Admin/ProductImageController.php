<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ProductImageController extends Controller
{
    // نمایش صفحه مدیریت تصاویر محصول
    public function index(Product $product)
    {
        $product->load('images');

        return view('admin.products.images.index', compact('product'));
    }

    // ثبت یا جایگزینی تصویر اصلی
    public function updateMainImage(Request $request, Product $product)
    {
        $validated = $request->validate([
            'main_image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $newPath = $validated['main_image']->store(
            'products/main',
            'public'
        );

        if (!$newPath) {
            return $this->errorResponse(
                $request,
                'آپلود تصویر اصلی با خطا مواجه شد.',
                500
            );
        }

        $oldPath = $product->main_image;

        try {
            $product->update([
                'main_image' => $newPath,
            ]);
        } catch (Throwable $e) {
            Storage::disk('public')->delete($newPath);
            throw $e;
        }

        if ($oldPath) {
            Storage::disk('public')->delete($oldPath);
        }

        return $this->successResponse(
            $request,
            'تصویر اصلی محصول با موفقیت ثبت شد.'
        );
    }

    // حذف تصویر اصلی
    public function destroyMainImage(Request $request, Product $product)
    {
        $oldPath = $product->main_image;

        $product->update([
            'main_image' => null,
        ]);

        if ($oldPath) {
            Storage::disk('public')->delete($oldPath);
        }

        return $this->successResponse(
            $request,
            'تصویر اصلی محصول حذف شد.'
        );
    }

    // ثبت تصاویر گالری
    public function storeGallery(Request $request, Product $product)
    {
        $validated = $request->validate([
            'images' => ['required', 'array', 'max:20'],
            'images.*' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $storedPaths = [];

        try {
            DB::transaction(function () use (
                $validated,
                $product,
                &$storedPaths
            ) {
                foreach ($validated['images'] as $image) {
                    $path = $image->store(
                        'products/gallery',
                        'public'
                    );

                    if (!$path) {
                        throw new \RuntimeException(
                            'ذخیره تصویر گالری ناموفق بود.'
                        );
                    }

                    $storedPaths[] = $path;

                    $product->images()->create([
                        'image' => $path,
                    ]);
                }
            });
        } catch (Throwable $e) {
            Storage::disk('public')->delete($storedPaths);
            throw $e;
        }

        return $this->successResponse(
            $request,
            'تصاویر گالری با موفقیت ثبت شدند.'
        );
    }

    // حذف تصویر از گالری
    public function destroyGallery(
        Request $request,
        Product $product,
        ProductImage $image
    ) {
        // اطمینان از تعلق تصویر به همین محصول
        $image = $product->images()
            ->whereKey($image->id)
            ->firstOrFail();

        $path = $image->image;

        $image->delete();

        if ($path) {
            Storage::disk('public')->delete($path);
        }

        return $this->successResponse(
            $request,
            'تصویر گالری حذف شد.'
        );
    }

    // پاسخ موفق برای درخواست عادی و AJAX
    private function successResponse(Request $request, string $message)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }

    // پاسخ خطا برای درخواست AJAX
    private function errorResponse(
        Request $request,
        string $message,
        int $status = 422
    ) {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => $message,
            ], $status);
        }

        return back()->withErrors([
            'image' => $message,
        ]);
    }
}
