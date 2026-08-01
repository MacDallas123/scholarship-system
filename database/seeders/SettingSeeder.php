<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'application_fee', 'value' => '50'],
            ['key' => 'currency', 'value' => 'USD'],
            ['key' => 'payment_methods', 'value' => 'card,mobile_money,ussd'],
            ['key' => 'max_applications_per_student', 'value' => '10'],
            ['key' => 'maintenance_mode', 'value' => '0'],
            ['key' => 'application_deadline', 'value' => null],
            ['key' => 'currency_symbol', 'value' => '$'],
            ['key' => 'site_name', 'value' => 'Scholarship Platform'],
            ['key' => 'support_email', 'value' => 'support@scholarship.com'],
            ['key' => 'max_file_size_mb', 'value' => '5'],
            ['key' => 'allowed_file_types', 'value' => 'pdf,doc,docx,jpg,png'],
            ['key' => 'auto_verify_payment', 'value' => '0'],
            ['key' => 'notify_admin_on_application', 'value' => '1'],
            ['key' => 'notify_student_on_status_change', 'value' => '1'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                ['value' => $setting['value']]
            );
        }

        $this->command->info('Default settings seeded successfully.');
    }
}

