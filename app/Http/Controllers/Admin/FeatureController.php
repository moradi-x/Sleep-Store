<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feature;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;


class FeatureController extends Controller
{
    public function index()
    {
        $features = Feature::query()
            ->withCount('values')
            ->orderBy('id', 'asc')
            ->paginate(15);

        return view('admin.features.index', compact('features'));
    }

    public function create()
    {
        return view('admin.features.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:features,name'],
        ]);

        $feature = Feature::create($validated);

        return redirect()
            ->route('admin.features.index')
            ->with('success', 'ویژگی «' . $feature->name . '» با موفقیت اضافه شد.');
    }

    public function edit(Feature $feature)
    {
        return view('admin.features.edit', compact('feature'));
    }

    public function update(Request $request, Feature $feature)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('features', 'name')->ignore($feature->id),
            ],
        ]);

        $feature->update($validated);

        return redirect()
            ->route('admin.features.index')
            ->with('success', 'ویژگی «' . $feature->name . '» با موفقیت ویرایش شد.');
    }

    public function destroy(Feature $feature)
    {
        $name = $feature->name;

        // بررسی اتصال ویژگی به محصولات
        $isUsed = DB::table('product_feature')
            ->where('feature_id', $feature->id)
            ->exists();

        if ($isUsed) {
            return redirect()
                ->route('admin.features.index')
                ->with('error', 'این ویژگی به یک یا چند محصول اختصاص داده شده است. ابتدا آن را از محصولات مربوطه حذف کنید، سپس می‌توانید ویژگی را حذف کنید.');
        }

        $feature->delete();

        return redirect()
            ->route('admin.features.index')
            ->with('deleted', 'ویژگی «' . $name . '» با موفقیت حذف شد.');
    }
}
