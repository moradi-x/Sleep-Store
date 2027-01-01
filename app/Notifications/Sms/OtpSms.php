<?php

namespace App\Notifications\Sms;

use App\Channels\SmsChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OtpSms extends Notification
{
    use Queueable;

    public function __construct(
        public string $code
    ) {}

    public function via(object $notifiable): array
    {
        return [SmsChannel::class];
    }

    public function toSms(object $notifiable): array
    {
        return [
            'template_id' => config('services.smsir.otp_template_id'),
            'parameters' => [
                [
                    'name' => 'Code',
                    'value' => $this->code,
                ],
            ],
        ];
    }
}