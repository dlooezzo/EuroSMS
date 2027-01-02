<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\MessageTemplate;
use App\Models\PhoneNumber;
use App\Models\SmsMessage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            'PayPal', 'Amazon', 'Microsoft', 'Google', 'Uber', 'Bolt', 'Instagram',
            'Facebook', 'LinkedIn', 'WhatsApp', 'Telegram', 'Discord', 'Slack',
            'Dropbox', 'Adobe', 'Netflix', 'Spotify', 'Airbnb', 'Booking.com',
            'Revolut', 'Wise', 'N26', 'GitHub', 'GitLab', 'Apple',
        ];

        foreach ($templates as $sender) {
            MessageTemplate::create([
                'name' => "{$sender} verification",
                'sender' => $sender,
                'body' => 'Your demonstration verification code is {code}. Never share this code.',
                'is_active' => true,
            ]);
        }

        $countries = [
            ['Germany', 'DE', '+49', '🇩🇪'],
            ['France', 'FR', '+33', '🇫🇷'],
            ['United Kingdom', 'GB', '+44', '🇬🇧'],
            ['Netherlands', 'NL', '+31', '🇳🇱'],
            ['Spain', 'ES', '+34', '🇪🇸'],
            ['Italy', 'IT', '+39', '🇮🇹'],
            ['Sweden', 'SE', '+46', '🇸🇪'],
            ['Norway', 'NO', '+47', '🇳🇴'],
            ['Finland', 'FI', '+358', '🇫🇮'],
            ['Poland', 'PL', '+48', '🇵🇱'],
            ['Belgium', 'BE', '+32', '🇧🇪'],
            ['Austria', 'AT', '+43', '🇦🇹'],
            ['Switzerland', 'CH', '+41', '🇨🇭'],
            ['Portugal', 'PT', '+351', '🇵🇹'],
            ['Denmark', 'DK', '+45', '🇩🇰'],
        ];

        foreach ($countries as $index => [$name, $iso, $dialingCode, $flag]) {
            $country = Country::create([
                'name' => $name,
                'slug' => Str::slug($name),
                'iso_code' => $iso,
                'dialing_code' => $dialingCode,
                'flag' => $flag,
                'description' => "Browse public demonstration numbers for {$name}.",
                'display_order' => $index,
            ]);

            for ($numberIndex = 1; $numberIndex <= 6; $numberIndex++) {
                $phoneNumber = PhoneNumber::create([
                    'country_id' => $country->id,
                    'phone_number' => "{$dialingCode} 555 01 {$numberIndex}",
                    'slug' => Str::slug("{$name} {$dialingCode} 555 01 {$numberIndex}"),
                    'status' => 'active',
                    'is_featured' => $index < 3 && $numberIndex === 1,
                    'display_order' => $numberIndex,
                ]);

                SmsMessage::create([
                    'phone_number_id' => $phoneNumber->id,
                    'sender' => ['PayPal', 'Amazon', 'Uber', 'Microsoft'][($numberIndex + $index) % 4],
                    'body' => 'Your demonstration verification code is ready. Never share it.',
                    'verification_code' => (string) random_int(100000, 999999),
                    'received_at' => now()->subMinutes($numberIndex * 7),
                ]);
            }
        }
    }
}
