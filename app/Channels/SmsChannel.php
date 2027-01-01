<?php

namespace App\Channels;

use Illuminate\Notifications\Notification;
use Ipe\Sdk\Facades\SmsIr;

class SmsChannel
{
    public function send($notifiable, Notification $notification): void
    {
        $phone = $notifiable->routeNotificationFor('sms');

        $data = $notification->toSms($notifiable);

        SmsIr::verifySend(
            $phone,
            $data['template_id'],
            $data['parameters']
        );
    }
}