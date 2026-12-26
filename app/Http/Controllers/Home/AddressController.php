<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    /**
     * نمایش نشانی کاربر
     */
    public function index()
    {
        $address = Address::where('user_id', Auth::id())->first();

        return view('home.account.address', compact('address'));
    }

    /**
     * ثبت یا ویرایش نشانی کاربر
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'province' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:1000'],
            'plaque' => ['nullable', 'string', 'max:20'],
            'unit' => ['nullable', 'string', 'max:20'],
            'recipient_name' => ['required', 'string', 'max:150'],
            'recipient_phone' => ['required', 'string', 'max:20'],
        ], [
            'province.required' => 'استان را وارد کنید.',
            'city.required' => 'شهر را وارد کنید.',
            'postal_code.required' => 'کد پستی را وارد کنید.',
            'address.required' => 'آدرس را وارد کنید.',
            'recipient_name.required' => 'نام گیرنده را وارد کنید.',
            'recipient_phone.required' => 'شماره موبایل گیرنده را وارد کنید.',
        ]);

        Address::updateOrCreate(
            ['user_id' => Auth::id()],
            $validated
        );

        return back()->with('success', 'نشانی شما با موفقیت ذخیره شد.');
    }

    /**
     * حذف نشانی کاربر
     */
    public function destroy()
    {
        Address::where('user_id', Auth::id())->delete();

        return back()->with('success', 'نشانی شما حذف شد.');
    }
}
