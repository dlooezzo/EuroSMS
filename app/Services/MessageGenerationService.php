<?php

namespace App\Services;

use App\Models\MessageTemplate;
use App\Models\PhoneNumber;
use App\Models\SmsMessage;
use Illuminate\Support\Facades\DB;

class MessageGenerationService
{
    public function generate(?PhoneNumber $number = null): SmsMessage
    {
        return DB::transaction(function () use ($number): SmsMessage {
            $number ??= PhoneNumber::query()
                ->where('status', 'active')
                ->inRandomOrder()
                ->lockForUpdate()
                ->firstOrFail();

            $template = MessageTemplate::query()
                ->where('is_active', true)
                ->where(function ($query) use ($number): void {
                    $query->whereNull('phone_number_id')
                        ->whereNull('country_id')
                        ->orWhere('phone_number_id', $number->id)
                        ->orWhere('country_id', $number->country_id);
                })
                ->inRandomOrder()
                ->firstOrFail();

            $code = $this->uniqueCode($number);
            $body = str_replace(
                ['{code}', '{service}', '{sender}'],
                [$code, $template->sender, $template->sender],
                $template->body,
            );

            return SmsMessage::create([
                'phone_number_id' => $number->id,
                'sender' => $template->sender,
                'body' => $body,
                'verification_code' => $code,
                'status' => 'delivered',
                'received_at' => now(),
                'expires_at' => now()->addMinutes(10),
            ]);
        });
    }

    private function uniqueCode(PhoneNumber $number): string
    {
        $previousCode = $number->messages()->value('verification_code');

        do {
            $code = (string) random_int(100000, 999999);
        } while ($code === $previousCode);

        return $code;
    }
}
