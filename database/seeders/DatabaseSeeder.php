<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\FarmForecastingRecord;
use App\Models\FarmForecastingParty;
use App\Models\FarmForecastingCash;
use App\Models\FarmForecastingCrew;
use App\Models\FarmForecastingSupply;
use App\Models\FarmForecastingDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Orchardpost Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8100000541',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@farm-forecasting.test'],
            [
                'name' => 'Hana Sato Orchardpost',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+81000005411',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@farm-forecasting.test'],
            [
                'name' => 'Kenji Suzuki Orchardpost',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+81000005412',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Orchardpost',
            'legal_name' => 'Orchardpost Farm Forecasting',
            'tagline' => 'Farm Forecasting in Osaka',
            'brand_color' => '#1e3a8a',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Japan',
            'city' => 'Osaka',
            'currency' => 'JPY',
            'address' => '641 Midosuji, Osaka, Japan',
            'timezone' => 'Asia/Tokyo',
            'locale' => 'ja_JP',
            'company_phone' => '+8100000541',
            'company_email' => 'hello@farm-forecasting.test',
            'whatsapp' => '8100000541',
            'service_area' => 'Osaka, Japan',
            'tax_name' => 'Consumption tax',
            'tax_rate' => '10',
            'invoice_prefix' => 'ORCH-0541',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                FarmForecastingRecord::query()->updateOrCreate(
            ['field_code' => 'Farm Forecasting record 1 · Hana Sato Orchardpost · Orchardpost'],
            [
                'field_code' => 'Farm Forecasting record 1 · Hana Sato Orchardpost · Orchardpost',
                'crop_name' => 'Hana Sato Orchardpost',
                'field_note' => 'Farm Forecasting record 1 · Hana Sato Orchardpost · Orchardpost is a agriculture row for Orchardpost in Osaka, Japan. The amount on this row is 719.00 JPY. It belongs on the Farm Forecasting book and is not reused by another application.',
                'owner_name' => 'Hana Sato Orchardpost',
                'priority_band' => 'low',
                'condition_note' => 'Farm Forecasting record 1 · Hana Sato Orchardpost · Orchardpost is a agriculture row for Orchardpost in Osaka, Japan. The amount on this row is 719.00 JPY. It belongs on the Farm Forecasting book and is not reused by another application.'
            ]
        );
        FarmForecastingRecord::query()->updateOrCreate(
            ['field_code' => 'Farm Forecasting record 2 · Kenji Suzuki Orchardpost · Orchardpost'],
            [
                'field_code' => 'Farm Forecasting record 2 · Kenji Suzuki Orchardpost · Orchardpost',
                'crop_name' => 'Kenji Suzuki Orchardpost',
                'field_note' => 'Farm Forecasting record 2 · Kenji Suzuki Orchardpost · Orchardpost is a agriculture row for Orchardpost in Osaka, Japan. The amount on this row is 743.00 JPY. It belongs on the Farm Forecasting book and is not reused by another application.',
                'owner_name' => 'Kenji Suzuki Orchardpost',
                'priority_band' => 'normal',
                'condition_note' => 'Farm Forecasting record 2 · Kenji Suzuki Orchardpost · Orchardpost is a agriculture row for Orchardpost in Osaka, Japan. The amount on this row is 743.00 JPY. It belongs on the Farm Forecasting book and is not reused by another application.'
            ]
        );
        FarmForecastingRecord::query()->updateOrCreate(
            ['field_code' => 'Farm Forecasting record 3 · Mei Sato Orchardpost · Orchardpost'],
            [
                'field_code' => 'Farm Forecasting record 3 · Mei Sato Orchardpost · Orchardpost',
                'crop_name' => 'Mei Sato Orchardpost',
                'field_note' => 'Farm Forecasting record 3 · Mei Sato Orchardpost · Orchardpost is a agriculture row for Orchardpost in Osaka, Japan. The amount on this row is 767.00 JPY. It belongs on the Farm Forecasting book and is not reused by another application.',
                'owner_name' => 'Mei Sato Orchardpost',
                'priority_band' => 'high',
                'condition_note' => 'Farm Forecasting record 3 · Mei Sato Orchardpost · Orchardpost is a agriculture row for Orchardpost in Osaka, Japan. The amount on this row is 767.00 JPY. It belongs on the Farm Forecasting book and is not reused by another application.'
            ]
        );
        FarmForecastingRecord::query()->updateOrCreate(
            ['field_code' => 'Farm Forecasting record 4 · Sora Suzuki Orchardpost · Orchardpost'],
            [
                'field_code' => 'Farm Forecasting record 4 · Sora Suzuki Orchardpost · Orchardpost',
                'crop_name' => 'Sora Suzuki Orchardpost',
                'field_note' => 'Farm Forecasting record 4 · Sora Suzuki Orchardpost · Orchardpost is a agriculture row for Orchardpost in Osaka, Japan. The amount on this row is 791.00 JPY. It belongs on the Farm Forecasting book and is not reused by another application.',
                'owner_name' => 'Sora Suzuki Orchardpost',
                'priority_band' => 'urgent',
                'condition_note' => 'Farm Forecasting record 4 · Sora Suzuki Orchardpost · Orchardpost is a agriculture row for Orchardpost in Osaka, Japan. The amount on this row is 791.00 JPY. It belongs on the Farm Forecasting book and is not reused by another application.'
            ]
        );
        FarmForecastingParty::query()->updateOrCreate(
            ['account_name' => 'Farm Forecasting party 1 · Minh Sato Orchardpost · Orchardpost'],
            [
                'account_name' => 'Farm Forecasting party 1 · Minh Sato Orchardpost · Orchardpost',
                'contact_name' => 'Minh Sato Orchardpost',
                'account_note' => 'Farm Forecasting party 1 · Minh Sato Orchardpost · Orchardpost is a agriculture row for Orchardpost in Osaka, Japan. The amount on this row is 730.00 JPY. It belongs on the Accounts · Farm Forecasting book and is not reused by another application.',
                'opened_on' => '2026-12-02',
                'priority_band' => 'low',
                'window_end' => '2026-12-02 08:15:00'
            ]
        );
        FarmForecastingParty::query()->updateOrCreate(
            ['account_name' => 'Farm Forecasting party 2 · Aya Suzuki Orchardpost · Orchardpost'],
            [
                'account_name' => 'Farm Forecasting party 2 · Aya Suzuki Orchardpost · Orchardpost',
                'contact_name' => 'Aya Suzuki Orchardpost',
                'account_note' => 'Farm Forecasting party 2 · Aya Suzuki Orchardpost · Orchardpost is a agriculture row for Orchardpost in Osaka, Japan. The amount on this row is 754.00 JPY. It belongs on the Accounts · Farm Forecasting book and is not reused by another application.',
                'opened_on' => '2026-12-03',
                'priority_band' => 'normal',
                'window_end' => '2026-12-03 09:15:00'
            ]
        );
        FarmForecastingParty::query()->updateOrCreate(
            ['account_name' => 'Farm Forecasting party 3 · Wei Sato Orchardpost · Orchardpost'],
            [
                'account_name' => 'Farm Forecasting party 3 · Wei Sato Orchardpost · Orchardpost',
                'contact_name' => 'Wei Sato Orchardpost',
                'account_note' => 'Farm Forecasting party 3 · Wei Sato Orchardpost · Orchardpost is a agriculture row for Orchardpost in Osaka, Japan. The amount on this row is 778.00 JPY. It belongs on the Accounts · Farm Forecasting book and is not reused by another application.',
                'opened_on' => '2026-12-04',
                'priority_band' => 'high',
                'window_end' => '2026-12-04 10:15:00'
            ]
        );
        FarmForecastingParty::query()->updateOrCreate(
            ['account_name' => 'Farm Forecasting party 4 · Haruto Suzuki Orchardpost · Orchardpost'],
            [
                'account_name' => 'Farm Forecasting party 4 · Haruto Suzuki Orchardpost · Orchardpost',
                'contact_name' => 'Haruto Suzuki Orchardpost',
                'account_note' => 'Farm Forecasting party 4 · Haruto Suzuki Orchardpost · Orchardpost is a agriculture row for Orchardpost in Osaka, Japan. The amount on this row is 802.00 JPY. It belongs on the Accounts · Farm Forecasting book and is not reused by another application.',
                'opened_on' => '2026-12-05',
                'priority_band' => 'urgent',
                'window_end' => '2026-12-05 11:15:00'
            ]
        );
        FarmForecastingCash::query()->updateOrCreate(
            ['money_title' => 'Farm Forecasting cash 1 · Linh Sato Orchardpost · Orchardpost'],
            [
                'money_title' => 'Farm Forecasting cash 1 · Linh Sato Orchardpost · Orchardpost',
                'issued_on' => '2026-12-02',
                'tax_amount' => 741.00,
                'method_name' => 'cash',
                'reference_code' => 'Osaka Reference 1',
                'money_note' => 'Farm Forecasting cash 1 · Linh Sato Orchardpost · Orchardpost is a agriculture row for Orchardpost in Osaka, Japan. The amount on this row is 741.00 JPY. It belongs on the Money · Orchardpost book and is not reused by another application.'
            ]
        );
        FarmForecastingCash::query()->updateOrCreate(
            ['money_title' => 'Farm Forecasting cash 2 · Jiwoo Suzuki Orchardpost · Orchardpost'],
            [
                'money_title' => 'Farm Forecasting cash 2 · Jiwoo Suzuki Orchardpost · Orchardpost',
                'issued_on' => '2026-12-03',
                'tax_amount' => 765.00,
                'method_name' => 'card',
                'reference_code' => 'Osaka Reference 2',
                'money_note' => 'Farm Forecasting cash 2 · Jiwoo Suzuki Orchardpost · Orchardpost is a agriculture row for Orchardpost in Osaka, Japan. The amount on this row is 765.00 JPY. It belongs on the Money · Orchardpost book and is not reused by another application.'
            ]
        );
        FarmForecastingCash::query()->updateOrCreate(
            ['money_title' => 'Farm Forecasting cash 3 · An Sato Orchardpost · Orchardpost'],
            [
                'money_title' => 'Farm Forecasting cash 3 · An Sato Orchardpost · Orchardpost',
                'issued_on' => '2026-12-04',
                'tax_amount' => 789.00,
                'method_name' => 'transfer',
                'reference_code' => 'Osaka Reference 3',
                'money_note' => 'Farm Forecasting cash 3 · An Sato Orchardpost · Orchardpost is a agriculture row for Orchardpost in Osaka, Japan. The amount on this row is 789.00 JPY. It belongs on the Money · Orchardpost book and is not reused by another application.'
            ]
        );
        FarmForecastingCash::query()->updateOrCreate(
            ['money_title' => 'Farm Forecasting cash 4 · Riku Suzuki Orchardpost · Orchardpost'],
            [
                'money_title' => 'Farm Forecasting cash 4 · Riku Suzuki Orchardpost · Orchardpost',
                'issued_on' => '2026-12-05',
                'tax_amount' => 813.00,
                'method_name' => 'credit',
                'reference_code' => 'Osaka Reference 4',
                'money_note' => 'Farm Forecasting cash 4 · Riku Suzuki Orchardpost · Orchardpost is a agriculture row for Orchardpost in Osaka, Japan. The amount on this row is 813.00 JPY. It belongs on the Money · Orchardpost book and is not reused by another application.'
            ]
        );
        FarmForecastingCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Forecasting crew 1 · Hana Sato Orchardpost · Orchardpost'],
            [
                'crew_name' => 'Farm Forecasting crew 1 · Hana Sato Orchardpost · Orchardpost',
                'shift_name' => 'open',
                'hours_week' => 3,
                'skill_name' => 'Hana Sato Orchardpost',
                'badge_code' => 'Osaka Badge 1',
                'emergency_name' => 'Hana Sato Orchardpost'
            ]
        );
        FarmForecastingCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Forecasting crew 2 · Kenji Suzuki Orchardpost · Orchardpost'],
            [
                'crew_name' => 'Farm Forecasting crew 2 · Kenji Suzuki Orchardpost · Orchardpost',
                'shift_name' => 'mid',
                'hours_week' => 8,
                'skill_name' => 'Kenji Suzuki Orchardpost',
                'badge_code' => 'Osaka Badge 2',
                'emergency_name' => 'Kenji Suzuki Orchardpost'
            ]
        );
        FarmForecastingCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Forecasting crew 3 · Mei Sato Orchardpost · Orchardpost'],
            [
                'crew_name' => 'Farm Forecasting crew 3 · Mei Sato Orchardpost · Orchardpost',
                'shift_name' => 'close',
                'hours_week' => 13,
                'skill_name' => 'Mei Sato Orchardpost',
                'badge_code' => 'Osaka Badge 3',
                'emergency_name' => 'Mei Sato Orchardpost'
            ]
        );
        FarmForecastingCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Forecasting crew 4 · Sora Suzuki Orchardpost · Orchardpost'],
            [
                'crew_name' => 'Farm Forecasting crew 4 · Sora Suzuki Orchardpost · Orchardpost',
                'shift_name' => 'night',
                'hours_week' => 18,
                'skill_name' => 'Sora Suzuki Orchardpost',
                'badge_code' => 'Osaka Badge 4',
                'emergency_name' => 'Sora Suzuki Orchardpost'
            ]
        );
        FarmForecastingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Forecasting supply 1 · Minh Sato Orchardpost · Orchardpost'],
            [
                'supplier_name' => 'Farm Forecasting supply 1 · Minh Sato Orchardpost · Orchardpost',
                'sku_code' => 'Osaka Supplier SKU 1',
                'min_order' => 3,
                'quality_ok' => true,
                'tax_number' => 'Osaka Tax number 1',
                'currency_code' => 'Osaka Currency 1'
            ]
        );
        FarmForecastingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Forecasting supply 2 · Aya Suzuki Orchardpost · Orchardpost'],
            [
                'supplier_name' => 'Farm Forecasting supply 2 · Aya Suzuki Orchardpost · Orchardpost',
                'sku_code' => 'Osaka Supplier SKU 2',
                'min_order' => 8,
                'quality_ok' => false,
                'tax_number' => 'Osaka Tax number 2',
                'currency_code' => 'Osaka Currency 2'
            ]
        );
        FarmForecastingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Forecasting supply 3 · Wei Sato Orchardpost · Orchardpost'],
            [
                'supplier_name' => 'Farm Forecasting supply 3 · Wei Sato Orchardpost · Orchardpost',
                'sku_code' => 'Osaka Supplier SKU 3',
                'min_order' => 13,
                'quality_ok' => true,
                'tax_number' => 'Osaka Tax number 3',
                'currency_code' => 'Osaka Currency 3'
            ]
        );
        FarmForecastingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Forecasting supply 4 · Haruto Suzuki Orchardpost · Orchardpost'],
            [
                'supplier_name' => 'Farm Forecasting supply 4 · Haruto Suzuki Orchardpost · Orchardpost',
                'sku_code' => 'Osaka Supplier SKU 4',
                'min_order' => 18,
                'quality_ok' => false,
                'tax_number' => 'Osaka Tax number 4',
                'currency_code' => 'Osaka Currency 4'
            ]
        );
        FarmForecastingDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Forecasting diary 1 · Linh Sato Orchardpost · Orchardpost'],
            [
                'entry_title' => 'Farm Forecasting diary 1 · Linh Sato Orchardpost · Orchardpost',
                'owner_name' => 'Linh Sato Orchardpost',
                'location_name' => 'Linh Sato Orchardpost',
                'severity' => 'info',
                'witness_name' => 'Linh Sato Orchardpost',
                'cost_impact' => 774.00
            ]
        );
        FarmForecastingDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Forecasting diary 2 · Jiwoo Suzuki Orchardpost · Orchardpost'],
            [
                'entry_title' => 'Farm Forecasting diary 2 · Jiwoo Suzuki Orchardpost · Orchardpost',
                'owner_name' => 'Jiwoo Suzuki Orchardpost',
                'location_name' => 'Jiwoo Suzuki Orchardpost',
                'severity' => 'watch',
                'witness_name' => 'Jiwoo Suzuki Orchardpost',
                'cost_impact' => 798.00
            ]
        );
        FarmForecastingDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Forecasting diary 3 · An Sato Orchardpost · Orchardpost'],
            [
                'entry_title' => 'Farm Forecasting diary 3 · An Sato Orchardpost · Orchardpost',
                'owner_name' => 'An Sato Orchardpost',
                'location_name' => 'An Sato Orchardpost',
                'severity' => 'act',
                'witness_name' => 'An Sato Orchardpost',
                'cost_impact' => 822.00
            ]
        );
        FarmForecastingDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Forecasting diary 4 · Riku Suzuki Orchardpost · Orchardpost'],
            [
                'entry_title' => 'Farm Forecasting diary 4 · Riku Suzuki Orchardpost · Orchardpost',
                'owner_name' => 'Riku Suzuki Orchardpost',
                'location_name' => 'Riku Suzuki Orchardpost',
                'severity' => 'stop',
                'witness_name' => 'Riku Suzuki Orchardpost',
                'cost_impact' => 846.00
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'farm-forecasting-open'],
            [
                'title' => 'How Orchardpost opens Farm Forecasting',
                'excerpt' => 'Open Orchardpost when the farm in Osaka needs Farm Forecasting handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Orchardpost in Osaka runs Farm Forecasting from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'farm-forecasting-monday'],
            [
                'title' => 'Farm Forecasting Monday checklist',
                'category' => 'agriculture',
                'body' => 'Open Farm Forecasting, then Money · Orchardpost, then Diary · Orchardpost. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
