<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RetailCommissionCalculatorRecord;
use App\Models\RetailCommissionCalculatorParty;
use App\Models\RetailCommissionCalculatorCash;
use App\Models\RetailCommissionCalculatorCrew;
use App\Models\RetailCommissionCalculatorSupply;
use App\Models\RetailCommissionCalculatorDiary;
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
                'name' => 'Ivorylane Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8100000035',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@retail-commission-calculator.test'],
            [
                'name' => 'Hana Tan Ivorylane',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+81000000351',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@retail-commission-calculator.test'],
            [
                'name' => 'Kenji Pham Ivorylane',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+81000000352',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Ivorylane',
            'legal_name' => 'Ivorylane Retail Commission Calculator',
            'tagline' => 'Retail Commission Calculator in Osaka',
            'brand_color' => '#be123c',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Japan',
            'city' => 'Osaka',
            'currency' => 'JPY',
            'address' => '135 Midosuji, Osaka, Japan',
            'timezone' => 'Asia/Tokyo',
            'locale' => 'ja_JP',
            'company_phone' => '+8100000035',
            'company_email' => 'hello@retail-commission-calculator.test',
            'whatsapp' => '8100000035',
            'service_area' => 'Osaka, Japan',
            'tax_name' => 'Consumption tax',
            'tax_rate' => '10',
            'invoice_prefix' => 'IVOR-0035',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RetailCommissionCalculatorRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Commission Calculator record 1 · Hana Tan · Ivorylane'],
            [
                'counter_name' => 'Retail Commission Calculator record 1 · Hana Tan · Ivorylane',
                'sku_code' => 'Osaka SKU 1',
                'aisle_code' => 'Osaka Aisle 1',
                'sold_on' => '2026-12-09',
                'reference_code' => 'Osaka Reference 1',
                'handler_name' => 'Hana Tan'
            ]
        );
        RetailCommissionCalculatorRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Commission Calculator record 2 · Kenji Pham · Ivorylane'],
            [
                'counter_name' => 'Retail Commission Calculator record 2 · Kenji Pham · Ivorylane',
                'sku_code' => 'Osaka SKU 2',
                'aisle_code' => 'Osaka Aisle 2',
                'sold_on' => '2026-12-10',
                'reference_code' => 'Osaka Reference 2',
                'handler_name' => 'Kenji Pham'
            ]
        );
        RetailCommissionCalculatorRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Commission Calculator record 3 · Mei Tan · Ivorylane'],
            [
                'counter_name' => 'Retail Commission Calculator record 3 · Mei Tan · Ivorylane',
                'sku_code' => 'Osaka SKU 3',
                'aisle_code' => 'Osaka Aisle 3',
                'sold_on' => '2026-12-11',
                'reference_code' => 'Osaka Reference 3',
                'handler_name' => 'Mei Tan'
            ]
        );
        RetailCommissionCalculatorRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Commission Calculator record 4 · Sora Pham · Ivorylane'],
            [
                'counter_name' => 'Retail Commission Calculator record 4 · Sora Pham · Ivorylane',
                'sku_code' => 'Osaka SKU 4',
                'aisle_code' => 'Osaka Aisle 4',
                'sold_on' => '2026-12-12',
                'reference_code' => 'Osaka Reference 4',
                'handler_name' => 'Sora Pham'
            ]
        );
        RetailCommissionCalculatorParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Commission Calculator party 1 · Minh Tan · Ivorylane'],
            [
                'shopper_name' => 'Retail Commission Calculator party 1 · Minh Tan · Ivorylane',
                'loyalty_code' => 'Osaka Loyalty code 1',
                'visit_count' => 37,
                'preferred_aisle' => 'Osaka Preferred aisle 1',
                'since_on' => '2026-12-09',
                'account_note' => 'Retail Commission Calculator party 1 · Minh Tan · Ivorylane is a retail row for Ivorylane in Osaka, Japan. The amount on this row is 716.00 JPY. It belongs on the Accounts · Retail Commission Calculator book and is not reused by another application.'
            ]
        );
        RetailCommissionCalculatorParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Commission Calculator party 2 · Aya Pham · Ivorylane'],
            [
                'shopper_name' => 'Retail Commission Calculator party 2 · Aya Pham · Ivorylane',
                'loyalty_code' => 'Osaka Loyalty code 2',
                'visit_count' => 42,
                'preferred_aisle' => 'Osaka Preferred aisle 2',
                'since_on' => '2026-12-10',
                'account_note' => 'Retail Commission Calculator party 2 · Aya Pham · Ivorylane is a retail row for Ivorylane in Osaka, Japan. The amount on this row is 740.00 JPY. It belongs on the Accounts · Retail Commission Calculator book and is not reused by another application.'
            ]
        );
        RetailCommissionCalculatorParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Commission Calculator party 3 · Wei Tan · Ivorylane'],
            [
                'shopper_name' => 'Retail Commission Calculator party 3 · Wei Tan · Ivorylane',
                'loyalty_code' => 'Osaka Loyalty code 3',
                'visit_count' => 47,
                'preferred_aisle' => 'Osaka Preferred aisle 3',
                'since_on' => '2026-12-11',
                'account_note' => 'Retail Commission Calculator party 3 · Wei Tan · Ivorylane is a retail row for Ivorylane in Osaka, Japan. The amount on this row is 764.00 JPY. It belongs on the Accounts · Retail Commission Calculator book and is not reused by another application.'
            ]
        );
        RetailCommissionCalculatorParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Commission Calculator party 4 · Haruto Pham · Ivorylane'],
            [
                'shopper_name' => 'Retail Commission Calculator party 4 · Haruto Pham · Ivorylane',
                'loyalty_code' => 'Osaka Loyalty code 4',
                'visit_count' => 52,
                'preferred_aisle' => 'Osaka Preferred aisle 4',
                'since_on' => '2026-12-12',
                'account_note' => 'Retail Commission Calculator party 4 · Haruto Pham · Ivorylane is a retail row for Ivorylane in Osaka, Japan. The amount on this row is 788.00 JPY. It belongs on the Accounts · Retail Commission Calculator book and is not reused by another application.'
            ]
        );
        RetailCommissionCalculatorCash::query()->updateOrCreate(
            ['money_title' => 'Retail Commission Calculator cash 1 · Linh Tan · Ivorylane'],
            [
                'money_title' => 'Retail Commission Calculator cash 1 · Linh Tan · Ivorylane',
                'payer_name' => 'Linh Tan',
                'paid_amount' => 727.00,
                'reference_code' => 'Osaka Reference 1',
                'chase_on' => '2026-12-09',
                'receipt_sent' => true
            ]
        );
        RetailCommissionCalculatorCash::query()->updateOrCreate(
            ['money_title' => 'Retail Commission Calculator cash 2 · Jiwoo Pham · Ivorylane'],
            [
                'money_title' => 'Retail Commission Calculator cash 2 · Jiwoo Pham · Ivorylane',
                'payer_name' => 'Jiwoo Pham',
                'paid_amount' => 751.00,
                'reference_code' => 'Osaka Reference 2',
                'chase_on' => '2026-12-10',
                'receipt_sent' => false
            ]
        );
        RetailCommissionCalculatorCash::query()->updateOrCreate(
            ['money_title' => 'Retail Commission Calculator cash 3 · An Tan · Ivorylane'],
            [
                'money_title' => 'Retail Commission Calculator cash 3 · An Tan · Ivorylane',
                'payer_name' => 'An Tan',
                'paid_amount' => 775.00,
                'reference_code' => 'Osaka Reference 3',
                'chase_on' => '2026-12-11',
                'receipt_sent' => true
            ]
        );
        RetailCommissionCalculatorCash::query()->updateOrCreate(
            ['money_title' => 'Retail Commission Calculator cash 4 · Riku Pham · Ivorylane'],
            [
                'money_title' => 'Retail Commission Calculator cash 4 · Riku Pham · Ivorylane',
                'payer_name' => 'Riku Pham',
                'paid_amount' => 799.00,
                'reference_code' => 'Osaka Reference 4',
                'chase_on' => '2026-12-12',
                'receipt_sent' => false
            ]
        );
        RetailCommissionCalculatorCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Commission Calculator crew 1 · Hana Tan Ivorylane · Ivorylane'],
            [
                'crew_name' => 'Retail Commission Calculator crew 1 · Hana Tan Ivorylane · Ivorylane',
                'role_title' => 'Osaka Role title 1',
                'skill_name' => 'Hana Tan Ivorylane',
                'review_on' => '2026-12-09',
                'badge_code' => 'Osaka Badge 1',
                'emergency_name' => 'Hana Tan Ivorylane'
            ]
        );
        RetailCommissionCalculatorCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Commission Calculator crew 2 · Kenji Pham Ivorylane · Ivorylane'],
            [
                'crew_name' => 'Retail Commission Calculator crew 2 · Kenji Pham Ivorylane · Ivorylane',
                'role_title' => 'Osaka Role title 2',
                'skill_name' => 'Kenji Pham Ivorylane',
                'review_on' => '2026-12-10',
                'badge_code' => 'Osaka Badge 2',
                'emergency_name' => 'Kenji Pham Ivorylane'
            ]
        );
        RetailCommissionCalculatorCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Commission Calculator crew 3 · Mei Tan Ivorylane · Ivorylane'],
            [
                'crew_name' => 'Retail Commission Calculator crew 3 · Mei Tan Ivorylane · Ivorylane',
                'role_title' => 'Osaka Role title 3',
                'skill_name' => 'Mei Tan Ivorylane',
                'review_on' => '2026-12-11',
                'badge_code' => 'Osaka Badge 3',
                'emergency_name' => 'Mei Tan Ivorylane'
            ]
        );
        RetailCommissionCalculatorCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Commission Calculator crew 4 · Sora Pham Ivorylane · Ivorylane'],
            [
                'crew_name' => 'Retail Commission Calculator crew 4 · Sora Pham Ivorylane · Ivorylane',
                'role_title' => 'Osaka Role title 4',
                'skill_name' => 'Sora Pham Ivorylane',
                'review_on' => '2026-12-12',
                'badge_code' => 'Osaka Badge 4',
                'emergency_name' => 'Sora Pham Ivorylane'
            ]
        );
        RetailCommissionCalculatorSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Commission Calculator supply 1 · Minh Tan Ivorylane · Ivorylane'],
            [
                'supplier_name' => 'Retail Commission Calculator supply 1 · Minh Tan Ivorylane · Ivorylane',
                'sku_code' => 'Osaka Supplier SKU 1',
                'pack_qty' => 37,
                'next_delivery' => '2026-12-09',
                'preferred' => true,
                'min_order' => 37
            ]
        );
        RetailCommissionCalculatorSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Commission Calculator supply 2 · Aya Pham Ivorylane · Ivorylane'],
            [
                'supplier_name' => 'Retail Commission Calculator supply 2 · Aya Pham Ivorylane · Ivorylane',
                'sku_code' => 'Osaka Supplier SKU 2',
                'pack_qty' => 42,
                'next_delivery' => '2026-12-10',
                'preferred' => false,
                'min_order' => 42
            ]
        );
        RetailCommissionCalculatorSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Commission Calculator supply 3 · Wei Tan Ivorylane · Ivorylane'],
            [
                'supplier_name' => 'Retail Commission Calculator supply 3 · Wei Tan Ivorylane · Ivorylane',
                'sku_code' => 'Osaka Supplier SKU 3',
                'pack_qty' => 47,
                'next_delivery' => '2026-12-11',
                'preferred' => true,
                'min_order' => 47
            ]
        );
        RetailCommissionCalculatorSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Commission Calculator supply 4 · Haruto Pham Ivorylane · Ivorylane'],
            [
                'supplier_name' => 'Retail Commission Calculator supply 4 · Haruto Pham Ivorylane · Ivorylane',
                'sku_code' => 'Osaka Supplier SKU 4',
                'pack_qty' => 52,
                'next_delivery' => '2026-12-12',
                'preferred' => false,
                'min_order' => 52
            ]
        );
        RetailCommissionCalculatorDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Commission Calculator diary 1 · Linh Tan Ivorylane · Ivorylane'],
            [
                'entry_title' => 'Retail Commission Calculator diary 1 · Linh Tan Ivorylane · Ivorylane',
                'happened_at' => '2026-12-09 08:15:00',
                'location_name' => 'Linh Tan Ivorylane',
                'follow_up_on' => '2026-12-09',
                'entry_body' => 'Retail Commission Calculator diary 1 · Linh Tan Ivorylane · Ivorylane is a retail row for Ivorylane in Osaka, Japan. The amount on this row is 760.00 JPY. It belongs on the Diary · Ivorylane book and is not reused by another application.',
                'minutes_spent' => 37
            ]
        );
        RetailCommissionCalculatorDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Commission Calculator diary 2 · Jiwoo Pham Ivorylane · Ivorylane'],
            [
                'entry_title' => 'Retail Commission Calculator diary 2 · Jiwoo Pham Ivorylane · Ivorylane',
                'happened_at' => '2026-12-10 09:15:00',
                'location_name' => 'Jiwoo Pham Ivorylane',
                'follow_up_on' => '2026-12-10',
                'entry_body' => 'Retail Commission Calculator diary 2 · Jiwoo Pham Ivorylane · Ivorylane is a retail row for Ivorylane in Osaka, Japan. The amount on this row is 784.00 JPY. It belongs on the Diary · Ivorylane book and is not reused by another application.',
                'minutes_spent' => 42
            ]
        );
        RetailCommissionCalculatorDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Commission Calculator diary 3 · An Tan Ivorylane · Ivorylane'],
            [
                'entry_title' => 'Retail Commission Calculator diary 3 · An Tan Ivorylane · Ivorylane',
                'happened_at' => '2026-12-11 10:15:00',
                'location_name' => 'An Tan Ivorylane',
                'follow_up_on' => '2026-12-11',
                'entry_body' => 'Retail Commission Calculator diary 3 · An Tan Ivorylane · Ivorylane is a retail row for Ivorylane in Osaka, Japan. The amount on this row is 808.00 JPY. It belongs on the Diary · Ivorylane book and is not reused by another application.',
                'minutes_spent' => 47
            ]
        );
        RetailCommissionCalculatorDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Commission Calculator diary 4 · Riku Pham Ivorylane · Ivorylane'],
            [
                'entry_title' => 'Retail Commission Calculator diary 4 · Riku Pham Ivorylane · Ivorylane',
                'happened_at' => '2026-12-12 11:15:00',
                'location_name' => 'Riku Pham Ivorylane',
                'follow_up_on' => '2026-12-12',
                'entry_body' => 'Retail Commission Calculator diary 4 · Riku Pham Ivorylane · Ivorylane is a retail row for Ivorylane in Osaka, Japan. The amount on this row is 832.00 JPY. It belongs on the Diary · Ivorylane book and is not reused by another application.',
                'minutes_spent' => 52
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'retail-commission-calculator-open'],
            [
                'title' => 'How Ivorylane opens Retail Commission Calculator',
                'excerpt' => 'Ivorylane keeps Retail Commission Calculator on one screen so a retail team in Osaka can see jobs, stock, and cash together.',
                'body' => 'Ivorylane in Osaka runs Retail Commission Calculator from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'retail-commission-calculator-monday'],
            [
                'title' => 'Retail Commission Calculator Monday checklist',
                'category' => 'retail',
                'body' => 'Open Retail Commission Calculator, then Money · Ivorylane, then Diary · Ivorylane. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
