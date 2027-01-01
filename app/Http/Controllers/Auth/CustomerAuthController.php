<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\PhoneOtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use App\Notifications\Sms\OtpSms;
use Illuminate\Support\Facades\Notification;


class CustomerAuthController extends Controller
{

    /**
     * درخواست کد تأیید برای ثبت‌نام مشتری
     */

    public function requestRegisterOtp(
        Request $request,
        PhoneOtpService $otpService
    ) {
        $request->merge([
            'phone' => $this->normalizePhone($request->input('phone')),
        ]);

        $validated = $request->validate([
            'phone' => [
                'required',
                'regex:/^09[0-9]{9}$/',
            ],
        ], [
            'phone.required' => 'شماره موبایل را وارد کنید.',
            'phone.regex' => 'شماره موبایل معتبر نیست.',
        ]);

        $phone = $validated['phone'];

        if (User::where('phone', $phone)->exists()) {
            throw ValidationException::withMessages([
                'phone' => 'این شماره موبایل قبلاً ثبت‌نام کرده است.',
            ]);
        }

        // $otpService->issue($phone, 'register');

        $code = $otpService->issue($phone, 'register');

        Notification::route('sms', $phone)->notify(new OtpSms($code));

        return response()->json([
            'message' => 'درخواست کد تأیید ثبت شد.',
            'expires_in' => 120,
        ]);
    }
    /**
     * تأیید کد و تکمیل ثبت‌نام مشتری
     */
    public function verifyRegisterOtp(
        Request $request,
        PhoneOtpService $otpService
    ) {
        $request->merge([
            'phone' => $this->normalizePhone($request->input('phone')),
        ]);

        $validated = $request->validate([
            'phone' => ['required', 'regex:/^09[0-9]{9}$/'],
            'code' => ['required', 'digits:6'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'phone.required' => 'شماره موبایل را وارد کنید.',
            'phone.regex' => 'شماره موبایل معتبر نیست.',
            'code.required' => 'کد تأیید را وارد کنید.',
            'code.digits' => 'کد تأیید باید ۶ رقم باشد.',
            'password.required' => 'رمز عبور را وارد کنید.',
            'password.min' => 'رمز عبور باید حداقل ۸ کاراکتر باشد.',
            'password.confirmed' => 'تکرار رمز عبور مطابقت ندارد.',
        ]);

        if (User::where('phone', $validated['phone'])->exists()) {
            throw ValidationException::withMessages([
                'phone' => 'این شماره موبایل قبلاً ثبت‌نام کرده است.',
            ]);
        }

        $verified = $otpService->verify(
            $validated['phone'],
            $validated['code'],
            'register'
        );

        if (!$verified) {
            throw ValidationException::withMessages([
                'code' => 'کد تأیید نامعتبر یا منقضی شده است.',
            ]);
        }

        $user = User::create([
            'phone' => $validated['phone'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
            'is_active' => true,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return response()->json([
            'message' => 'ثبت‌نام با موفقیت انجام شد.',
        ]);
    }
    /**
     * یکسان‌سازی و استانداردسازی شماره موبایل
     */
    private function normalizePhone(?string $phone): string
    {
        $phone = trim($phone ?? '');

        // تبدیل ارقام فارسی و عربی به انگلیسی
        $persian = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
        $arabic  = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
        $english = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];

        $phone = str_replace($persian, $english, $phone);
        $phone = str_replace($arabic, $english, $phone);

        // حذف فاصله، خط تیره و پرانتز
        $phone = preg_replace('/[\s\-\(\)]/u', '', $phone);

        // تبدیل پیش‌شماره بین‌المللی به فرمت داخلی
        if (str_starts_with($phone, '+98')) {
            $phone = '0' . substr($phone, 3);
        } elseif (str_starts_with($phone, '0098')) {
            $phone = '0' . substr($phone, 4);
        } elseif (str_starts_with($phone, '98') && strlen($phone) === 12) {
            $phone = '0' . substr($phone, 2);
        }

        return $phone;
    }

    /**
     * درخواست کد تأیید برای ورود مشتری
     */
    public function requestLoginOtp(
        Request $request,
        PhoneOtpService $otpService
    ) {
        $request->merge([
            'phone' => $this->normalizePhone($request->input('phone')),
        ]);

        $validated = $request->validate([
            'phone' => ['required', 'regex:/^09[0-9]{9}$/'],
        ], [
            'phone.required' => 'شماره موبایل را وارد کنید.',
            'phone.regex' => 'شماره موبایل معتبر نیست.',
        ]);

        $user = User::where('phone', $validated['phone'])
            ->where('role', 'user')
            ->first();

        if (!$user || !$user->is_active) {
            throw ValidationException::withMessages([
                'phone' => 'حساب کاربری فعالی با این شماره موبایل پیدا نشد.',
            ]);
        }

        // $otpService->issue($validated['phone'], 'login');

        $phone = $validated['phone'];

        $code = $otpService->issue($phone, 'login');

        Notification::route('sms', $phone)->notify(new OtpSms($code));

        return response()->json([
            'message' => 'درخواست کد ورود ثبت شد.',
            'expires_in' => 120,
        ]);
    }

    /**
     * تأیید کد و ورود مشتری
     */
    public function verifyLoginOtp(
        Request $request,
        PhoneOtpService $otpService
    ) {
        $request->merge([
            'phone' => $this->normalizePhone($request->input('phone')),
        ]);

        $validated = $request->validate([
            'phone' => ['required', 'regex:/^09[0-9]{9}$/'],
            'code' => ['required', 'digits:6'],
        ], [
            'phone.required' => 'شماره موبایل را وارد کنید.',
            'phone.regex' => 'شماره موبایل معتبر نیست.',
            'code.required' => 'کد تأیید را وارد کنید.',
            'code.digits' => 'کد تأیید باید ۶ رقم باشد.',
        ]);

        $user = User::where('phone', $validated['phone'])
            ->where('role', 'user')
            ->where('is_active', true)
            ->first();

        if (!$user) {
            throw ValidationException::withMessages([
                'phone' => 'حساب کاربری فعالی با این شماره پیدا نشد.',
            ]);
        }

        $verified = $otpService->verify(
            $validated['phone'],
            $validated['code'],
            'login'
        );

        if (!$verified) {
            throw ValidationException::withMessages([
                'code' => 'کد تأیید نامعتبر یا منقضی شده است.',
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return response()->json([
            'message' => 'با موفقیت وارد حساب کاربری شدید.',
        ]);
    }

    /**
     * ورود مشتری با رمز عبور
     */
    public function loginWithPassword(Request $request)
    {
        $request->merge([
            'phone' => $this->normalizePhone($request->input('phone')),
        ]);

        $validated = $request->validate([
            'phone' => ['required', 'regex:/^09[0-9]{9}$/'],
            'password' => ['required', 'string'],
        ], [
            'phone.required' => 'شماره موبایل را وارد کنید.',
            'phone.regex' => 'شماره موبایل معتبر نیست.',
            'password.required' => 'رمز عبور را وارد کنید.',
        ]);

        $user = User::where('phone', $validated['phone'])
            ->where('role', 'user')
            ->where('is_active', true)
            ->first();

        if (!$user || !$user->password || !Hash::check($validated['password'], $user->password)) {
            throw ValidationException::withMessages([
                'phone' => 'شماره موبایل یا رمز عبور اشتباه است.',
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/')
            ->with('success', 'با موفقیت وارد حساب کاربری شدید.');
    }

    /**
     * درخواست کد تأیید برای بازیابی رمز عبور
     */
    public function requestPasswordResetOtp(
        Request $request,
        PhoneOtpService $otpService
    ) {
        $request->merge([
            'phone' => $this->normalizePhone($request->input('phone')),
        ]);

        $validated = $request->validate([
            'phone' => ['required', 'regex:/^09[0-9]{9}$/'],
        ], [
            'phone.required' => 'شماره موبایل را وارد کنید.',
            'phone.regex' => 'شماره موبایل معتبر نیست.',
        ]);

        $user = User::where('phone', $validated['phone'])
            ->where('role', 'user')
            ->where('is_active', true)
            ->first();

        if (!$user || !$user->password) {
            return response()->json([
                'message' => 'برای این شماره حساب کاربری فعالی یافت نشد.',
                'errors' => [
                    'phone' => [
                        'برای این شماره حساب کاربری فعالی یافت نشد.'
                    ],
                ],
            ], 422);
        }

        $phone = $validated['phone'];

        $code = $otpService->issue($phone, 'reset_password');

        Notification::route('sms', $phone)->notify(new OtpSms($code));

        return response()->json([
            'message' => 'کد تأیید با موفقیت درخواست شد.',
            'expires_in' => 120,
        ]);
    }


    /**
     * تأیید کد و تغییر رمز عبور
     */
    public function resetPassword(
        Request $request,
        PhoneOtpService $otpService
    ) {
        $request->merge([
            'phone' => $this->normalizePhone($request->input('phone')),
        ]);

        $validated = $request->validate([
            'phone' => ['required', 'regex:/^09[0-9]{9}$/'],
            'code' => ['required', 'digits:6'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'phone.required' => 'شماره موبایل را وارد کنید.',
            'phone.regex' => 'شماره موبایل معتبر نیست.',
            'code.required' => 'کد تأیید را وارد کنید.',
            'code.digits' => 'کد تأیید باید ۶ رقم باشد.',
            'password.required' => 'رمز عبور جدید را وارد کنید.',
            'password.min' => 'رمز عبور باید حداقل ۸ کاراکتر باشد.',
            'password.confirmed' => 'تکرار رمز عبور مطابقت ندارد.',
        ]);

        $user = User::where('phone', $validated['phone'])
            ->where('role', 'user')
            ->where('is_active', true)
            ->first();

        if (!$user) {
            throw ValidationException::withMessages([
                'phone' => 'حساب کاربری فعالی با این شماره پیدا نشد.',
            ]);
        }

        DB::transaction(function () use ($otpService, $validated, $user) {

            $verified = $otpService->verify(
                $validated['phone'],
                $validated['code'],
                'reset_password'
            );

            if (!$verified) {
                throw ValidationException::withMessages([
                    'code' => 'کد تأیید نامعتبر یا منقضی شده است.',
                ]);
            }

            $user->update([
                'password' => $validated['password'],
            ]);
        });

        return response()->json([
            'message' => 'رمز عبور با موفقیت تغییر کرد.',
        ]);
    }
}
