<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;


class AccountController extends Controller
{
    public function dashboard()
    {
        /** @var User $user */
        $user = auth()->user();

        $user->load('address');

        return view('home.account.dashboard', compact('user'));
    }

    public function profile()
    {
        /** @var User $user */
        $user = auth()->user();

        return view('home.account.profile', compact('user'));
    }


    public function updateProfile(Request $request)
    {
        /** @var User $user */
        $user = auth()->user();

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'current_password' => [
                'nullable',
                'required_with:password',
                'current_password',
            ],
            'password' => [
                'nullable',
                'required_with:current_password',
                'string',
                'min:8',
                'confirmed',
            ],
        ], [
            'first_name.required' => 'وارد کردن نام الزامی است.',
            'last_name.required' => 'وارد کردن نام خانوادگی الزامی است.',
            'current_password.required_with' => 'برای تغییر رمز، رمز فعلی را وارد کنید.',
            'current_password.current_password' => 'رمز عبور فعلی صحیح نیست.',
            'password.required_with' => 'رمز عبور جدید را وارد کنید.',
            'password.min' => 'رمز عبور جدید باید حداقل ۸ کاراکتر باشد.',
            'password.confirmed' => 'تکرار رمز عبور با رمز جدید مطابقت ندارد.',
        ]);

        $user->first_name = $validated['first_name'];
        $user->last_name = $validated['last_name'];

        if (!empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        return back()->with('success', 'اطلاعات حساب کاربری با موفقیت به‌روزرسانی شد.');
    }


    public function updatePassword(Request $request)
    {
        /** @var User $user */
        $user = auth()->user();

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'رمز عبور فعلی را وارد کنید.',
            'current_password.current_password' => 'رمز عبور فعلی صحیح نیست.',
            'password.required' => 'رمز عبور جدید را وارد کنید.',
            'password.min' => 'رمز عبور جدید باید حداقل ۸ کاراکتر باشد.',
            'password.confirmed' => 'تکرار رمز عبور با رمز جدید مطابقت ندارد.',
        ]);

        $user->update([
            'password' => $validated['password'],
        ]);

        return back()->with('password_success', 'رمز عبور با موفقیت تغییر کرد.');
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')
            ->with('success', 'با موفقیت از حساب کاربری خارج شدید.');
    }
}
