<?php

namespace App\Services;

use App\Models\PhoneOtp;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class PhoneOtpService
{
    /**
     * ایجاد کد جدید و ذخیره هش آن در دیتابیس
     */
    public function issue(string $phone, string $purpose): string
    {
        $key = 'phone_otp_requests:' . $phone;

        // محدودیت فاصله دو دقیقه‌ای
        if (Cache::has($key . ':cooldown')) {
            throw ValidationException::withMessages([
                'phone' => 'برای دریافت کد جدید باید دو دقیقه صبر کنید.',
            ]);
        }

        // محدودیت حداکثر 3 درخواست در یک ساعت
        $requests = Cache::get($key . ':hourly', []);

        $requests = array_values(array_filter(
            $requests,
            fn($timestamp) => $timestamp > now()->subHour()->timestamp
        ));

        if (count($requests) >= 3) {

            $retryAfter = max(
                1,
                min($requests) + 3600 - now()->timestamp
            );

            throw new \Illuminate\Http\Exceptions\HttpResponseException(
                response()->json([
                    'message' => 'به دلیل تلاش بیش از حد، بعداً دوباره تلاش کنید.',
                    'error' => 'hourly_limit',
                    'retry_after' => $retryAfter,
                ], 429)
            );
        }

        // تولید کد تصادفی ۶ رقمی
        $code = (string) random_int(100000, 999999);

        DB::transaction(function () use ($phone, $purpose, $code) {

            PhoneOtp::where('phone', $phone)
                ->where('purpose', $purpose)
                ->delete();

            PhoneOtp::create([
                'phone' => $phone,
                'code' => Hash::make($code),
                'purpose' => $purpose,
                'expires_at' => now()->addMinutes(2),
            ]);
        });

        // ثبت زمان درخواست موفق
        $requests[] = now()->timestamp;

        Cache::put(
            $key . ':hourly',
            $requests,
            now()->addHour()
        );

        // محدودیت ارسال مجدد تا ۲ دقیقه
        Cache::put(
            $key . ':cooldown',
            true,
            now()->addMinutes(2)
        );

        // ارسال کد اصلی برای ارسال پیامک
        return $code;
    }

    /**
     * بررسی اعتبار کد پیامکی
     */
    public function verify(
        string $phone,
        string $code,
        string $purpose
    ): bool {
        return DB::transaction(function () use ($phone, $code, $purpose) {

            $otp = PhoneOtp::where('phone', $phone)
                ->where('purpose', $purpose)
                ->whereNull('verified_at')
                ->latest('id')
                ->lockForUpdate()
                ->first();

            if (!$otp) {
                return false;
            }

            // بررسی انقضای کد
            if ($otp->expires_at->isPast()) {
                return false;
            }

            // بررسی کد واردشده با هش دیتابیس
            if (!Hash::check($code, $otp->code)) {
                $otp->increment('attempts');
                return false;
            }

            // تأیید موفق کد
            $otp->update([
                'verified_at' => now(),
            ]);

            return true;
        });
    }
}