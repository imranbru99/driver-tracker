<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\DriverTrackerRecord;
use App\Models\DriverTrackerParty;
use App\Models\DriverTrackerCash;
use App\Models\DriverTrackerCrew;
use App\Models\DriverTrackerSupply;
use App\Models\DriverTrackerDiary;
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
                'name' => 'Cedarline Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6500000453',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@driver-tracker.test'],
            [
                'name' => 'Hana Park Cedarline',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+65000004531',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@driver-tracker.test'],
            [
                'name' => 'Kenji Kim Cedarline',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+65000004532',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Cedarline',
            'legal_name' => 'Cedarline Driver Tracker',
            'tagline' => 'Driver Tracker in Singapore',
            'brand_color' => '#6d28d9',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Singapore',
            'city' => 'Singapore',
            'currency' => 'SGD',
            'address' => '553 Orchard Road, Singapore, Singapore',
            'timezone' => 'Asia/Singapore',
            'locale' => 'en_SG',
            'company_phone' => '+6500000453',
            'company_email' => 'hello@driver-tracker.test',
            'whatsapp' => '6500000453',
            'service_area' => 'Singapore, Singapore',
            'tax_name' => 'GST',
            'tax_rate' => '9',
            'invoice_prefix' => 'CEDA-0453',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                DriverTrackerRecord::query()->updateOrCreate(
            ['unit_code' => 'Driver Tracker record 1 · Hana Park Cedarline · Cedarline'],
            [
                'unit_code' => 'Driver Tracker record 1 · Hana Park Cedarline · Cedarline',
                'plate_no' => 'Singapore Plate 1',
                'delivered' => true,
                'run_note' => 'Driver Tracker record 1 · Hana Park Cedarline · Cedarline is a transport row for Cedarline in Singapore, Singapore. The amount on this row is 3847.00 SGD. It belongs on the Driver Tracker book and is not reused by another application.',
                'opened_on' => '2026-12-22',
                'external_ref' => 'Singapore External reference 1'
            ]
        );
        DriverTrackerRecord::query()->updateOrCreate(
            ['unit_code' => 'Driver Tracker record 2 · Kenji Kim Cedarline · Cedarline'],
            [
                'unit_code' => 'Driver Tracker record 2 · Kenji Kim Cedarline · Cedarline',
                'plate_no' => 'Singapore Plate 2',
                'delivered' => false,
                'run_note' => 'Driver Tracker record 2 · Kenji Kim Cedarline · Cedarline is a transport row for Cedarline in Singapore, Singapore. The amount on this row is 3871.00 SGD. It belongs on the Driver Tracker book and is not reused by another application.',
                'opened_on' => '2026-12-23',
                'external_ref' => 'Singapore External reference 2'
            ]
        );
        DriverTrackerRecord::query()->updateOrCreate(
            ['unit_code' => 'Driver Tracker record 3 · Mei Park Cedarline · Cedarline'],
            [
                'unit_code' => 'Driver Tracker record 3 · Mei Park Cedarline · Cedarline',
                'plate_no' => 'Singapore Plate 3',
                'delivered' => true,
                'run_note' => 'Driver Tracker record 3 · Mei Park Cedarline · Cedarline is a transport row for Cedarline in Singapore, Singapore. The amount on this row is 3895.00 SGD. It belongs on the Driver Tracker book and is not reused by another application.',
                'opened_on' => '2026-12-24',
                'external_ref' => 'Singapore External reference 3'
            ]
        );
        DriverTrackerRecord::query()->updateOrCreate(
            ['unit_code' => 'Driver Tracker record 4 · Sora Kim Cedarline · Cedarline'],
            [
                'unit_code' => 'Driver Tracker record 4 · Sora Kim Cedarline · Cedarline',
                'plate_no' => 'Singapore Plate 4',
                'delivered' => false,
                'run_note' => 'Driver Tracker record 4 · Sora Kim Cedarline · Cedarline is a transport row for Cedarline in Singapore, Singapore. The amount on this row is 3919.00 SGD. It belongs on the Driver Tracker book and is not reused by another application.',
                'opened_on' => '2026-12-25',
                'external_ref' => 'Singapore External reference 4'
            ]
        );
        DriverTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Driver Tracker party 1 · Minh Park Cedarline · Cedarline'],
            [
                'account_name' => 'Driver Tracker party 1 · Minh Park Cedarline · Cedarline',
                'contact_name' => 'Minh Park Cedarline',
                'credit_ok' => true,
                'account_note' => 'Driver Tracker party 1 · Minh Park Cedarline · Cedarline is a transport row for Cedarline in Singapore, Singapore. The amount on this row is 3858.00 SGD. It belongs on the Accounts · Driver Tracker book and is not reused by another application.',
                'external_ref' => 'Singapore External reference 1',
                'condition_note' => 'Driver Tracker party 1 · Minh Park Cedarline · Cedarline is a transport row for Cedarline in Singapore, Singapore. The amount on this row is 3858.00 SGD. It belongs on the Accounts · Driver Tracker book and is not reused by another application.'
            ]
        );
        DriverTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Driver Tracker party 2 · Aya Kim Cedarline · Cedarline'],
            [
                'account_name' => 'Driver Tracker party 2 · Aya Kim Cedarline · Cedarline',
                'contact_name' => 'Aya Kim Cedarline',
                'credit_ok' => false,
                'account_note' => 'Driver Tracker party 2 · Aya Kim Cedarline · Cedarline is a transport row for Cedarline in Singapore, Singapore. The amount on this row is 3882.00 SGD. It belongs on the Accounts · Driver Tracker book and is not reused by another application.',
                'external_ref' => 'Singapore External reference 2',
                'condition_note' => 'Driver Tracker party 2 · Aya Kim Cedarline · Cedarline is a transport row for Cedarline in Singapore, Singapore. The amount on this row is 3882.00 SGD. It belongs on the Accounts · Driver Tracker book and is not reused by another application.'
            ]
        );
        DriverTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Driver Tracker party 3 · Wei Park Cedarline · Cedarline'],
            [
                'account_name' => 'Driver Tracker party 3 · Wei Park Cedarline · Cedarline',
                'contact_name' => 'Wei Park Cedarline',
                'credit_ok' => true,
                'account_note' => 'Driver Tracker party 3 · Wei Park Cedarline · Cedarline is a transport row for Cedarline in Singapore, Singapore. The amount on this row is 3906.00 SGD. It belongs on the Accounts · Driver Tracker book and is not reused by another application.',
                'external_ref' => 'Singapore External reference 3',
                'condition_note' => 'Driver Tracker party 3 · Wei Park Cedarline · Cedarline is a transport row for Cedarline in Singapore, Singapore. The amount on this row is 3906.00 SGD. It belongs on the Accounts · Driver Tracker book and is not reused by another application.'
            ]
        );
        DriverTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Driver Tracker party 4 · Haruto Kim Cedarline · Cedarline'],
            [
                'account_name' => 'Driver Tracker party 4 · Haruto Kim Cedarline · Cedarline',
                'contact_name' => 'Haruto Kim Cedarline',
                'credit_ok' => false,
                'account_note' => 'Driver Tracker party 4 · Haruto Kim Cedarline · Cedarline is a transport row for Cedarline in Singapore, Singapore. The amount on this row is 3930.00 SGD. It belongs on the Accounts · Driver Tracker book and is not reused by another application.',
                'external_ref' => 'Singapore External reference 4',
                'condition_note' => 'Driver Tracker party 4 · Haruto Kim Cedarline · Cedarline is a transport row for Cedarline in Singapore, Singapore. The amount on this row is 3930.00 SGD. It belongs on the Accounts · Driver Tracker book and is not reused by another application.'
            ]
        );
        DriverTrackerCash::query()->updateOrCreate(
            ['currency_code' => 'Driver Tracker cash 1 · Linh Park Cedarline · Cedarline'],
            [
                'currency_code' => 'Driver Tracker cash 1 · Linh Park Cedarline · Cedarline',
                'money_note' => 'Driver Tracker cash 1 · Linh Park Cedarline · Cedarline is a transport row for Cedarline in Singapore, Singapore. The amount on this row is 3869.00 SGD. It belongs on the Money · Cedarline book and is not reused by another application.',
                'method_name' => 'cash',
                'money_state' => 'draft',
                'chase_on' => '2026-12-22',
                'receipt_sent' => true
            ]
        );
        DriverTrackerCash::query()->updateOrCreate(
            ['currency_code' => 'Driver Tracker cash 2 · Jiwoo Kim Cedarline · Cedarline'],
            [
                'currency_code' => 'Driver Tracker cash 2 · Jiwoo Kim Cedarline · Cedarline',
                'money_note' => 'Driver Tracker cash 2 · Jiwoo Kim Cedarline · Cedarline is a transport row for Cedarline in Singapore, Singapore. The amount on this row is 3893.00 SGD. It belongs on the Money · Cedarline book and is not reused by another application.',
                'method_name' => 'card',
                'money_state' => 'sent',
                'chase_on' => '2026-12-23',
                'receipt_sent' => false
            ]
        );
        DriverTrackerCash::query()->updateOrCreate(
            ['currency_code' => 'Driver Tracker cash 3 · An Park Cedarline · Cedarline'],
            [
                'currency_code' => 'Driver Tracker cash 3 · An Park Cedarline · Cedarline',
                'money_note' => 'Driver Tracker cash 3 · An Park Cedarline · Cedarline is a transport row for Cedarline in Singapore, Singapore. The amount on this row is 3917.00 SGD. It belongs on the Money · Cedarline book and is not reused by another application.',
                'method_name' => 'transfer',
                'money_state' => 'partial',
                'chase_on' => '2026-12-24',
                'receipt_sent' => true
            ]
        );
        DriverTrackerCash::query()->updateOrCreate(
            ['currency_code' => 'Driver Tracker cash 4 · Riku Kim Cedarline · Cedarline'],
            [
                'currency_code' => 'Driver Tracker cash 4 · Riku Kim Cedarline · Cedarline',
                'money_note' => 'Driver Tracker cash 4 · Riku Kim Cedarline · Cedarline is a transport row for Cedarline in Singapore, Singapore. The amount on this row is 3941.00 SGD. It belongs on the Money · Cedarline book and is not reused by another application.',
                'method_name' => 'credit',
                'money_state' => 'paid',
                'chase_on' => '2026-12-25',
                'receipt_sent' => false
            ]
        );
        DriverTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Driver Tracker crew 1 · Hana Park Cedarline · Cedarline'],
            [
                'crew_name' => 'Driver Tracker crew 1 · Hana Park Cedarline · Cedarline',
                'role_title' => 'Singapore Role title 1',
                'shift_name' => 'open',
                'phone_no' => 'Singapore Phone 1',
                'hired_on' => '2026-12-22',
                'skill_name' => 'Hana Park Cedarline'
            ]
        );
        DriverTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Driver Tracker crew 2 · Kenji Kim Cedarline · Cedarline'],
            [
                'crew_name' => 'Driver Tracker crew 2 · Kenji Kim Cedarline · Cedarline',
                'role_title' => 'Singapore Role title 2',
                'shift_name' => 'mid',
                'phone_no' => 'Singapore Phone 2',
                'hired_on' => '2026-12-23',
                'skill_name' => 'Kenji Kim Cedarline'
            ]
        );
        DriverTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Driver Tracker crew 3 · Mei Park Cedarline · Cedarline'],
            [
                'crew_name' => 'Driver Tracker crew 3 · Mei Park Cedarline · Cedarline',
                'role_title' => 'Singapore Role title 3',
                'shift_name' => 'close',
                'phone_no' => 'Singapore Phone 3',
                'hired_on' => '2026-12-24',
                'skill_name' => 'Mei Park Cedarline'
            ]
        );
        DriverTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Driver Tracker crew 4 · Sora Kim Cedarline · Cedarline'],
            [
                'crew_name' => 'Driver Tracker crew 4 · Sora Kim Cedarline · Cedarline',
                'role_title' => 'Singapore Role title 4',
                'shift_name' => 'night',
                'phone_no' => 'Singapore Phone 4',
                'hired_on' => '2026-12-25',
                'skill_name' => 'Sora Kim Cedarline'
            ]
        );
        DriverTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Driver Tracker supply 1 · Minh Park Cedarline · Cedarline'],
            [
                'supplier_name' => 'Driver Tracker supply 1 · Minh Park Cedarline · Cedarline',
                'item_name' => 'Minh Park Cedarline',
                'sku_code' => 'Singapore Supplier SKU 1',
                'next_delivery' => '2026-12-22',
                'supply_note' => 'Driver Tracker supply 1 · Minh Park Cedarline · Cedarline is a transport row for Cedarline in Singapore, Singapore. The amount on this row is 3891.00 SGD. It belongs on the Suppliers · Driver Tracker book and is not reused by another application.',
                'currency_code' => 'Singapore Currency 1'
            ]
        );
        DriverTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Driver Tracker supply 2 · Aya Kim Cedarline · Cedarline'],
            [
                'supplier_name' => 'Driver Tracker supply 2 · Aya Kim Cedarline · Cedarline',
                'item_name' => 'Aya Kim Cedarline',
                'sku_code' => 'Singapore Supplier SKU 2',
                'next_delivery' => '2026-12-23',
                'supply_note' => 'Driver Tracker supply 2 · Aya Kim Cedarline · Cedarline is a transport row for Cedarline in Singapore, Singapore. The amount on this row is 3915.00 SGD. It belongs on the Suppliers · Driver Tracker book and is not reused by another application.',
                'currency_code' => 'Singapore Currency 2'
            ]
        );
        DriverTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Driver Tracker supply 3 · Wei Park Cedarline · Cedarline'],
            [
                'supplier_name' => 'Driver Tracker supply 3 · Wei Park Cedarline · Cedarline',
                'item_name' => 'Wei Park Cedarline',
                'sku_code' => 'Singapore Supplier SKU 3',
                'next_delivery' => '2026-12-24',
                'supply_note' => 'Driver Tracker supply 3 · Wei Park Cedarline · Cedarline is a transport row for Cedarline in Singapore, Singapore. The amount on this row is 3939.00 SGD. It belongs on the Suppliers · Driver Tracker book and is not reused by another application.',
                'currency_code' => 'Singapore Currency 3'
            ]
        );
        DriverTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Driver Tracker supply 4 · Haruto Kim Cedarline · Cedarline'],
            [
                'supplier_name' => 'Driver Tracker supply 4 · Haruto Kim Cedarline · Cedarline',
                'item_name' => 'Haruto Kim Cedarline',
                'sku_code' => 'Singapore Supplier SKU 4',
                'next_delivery' => '2026-12-25',
                'supply_note' => 'Driver Tracker supply 4 · Haruto Kim Cedarline · Cedarline is a transport row for Cedarline in Singapore, Singapore. The amount on this row is 3963.00 SGD. It belongs on the Suppliers · Driver Tracker book and is not reused by another application.',
                'currency_code' => 'Singapore Currency 4'
            ]
        );
        DriverTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Driver Tracker diary 1 · Linh Park Cedarline · Cedarline'],
            [
                'entry_title' => 'Driver Tracker diary 1 · Linh Park Cedarline · Cedarline',
                'happened_on' => '2026-12-22',
                'owner_name' => 'Linh Park Cedarline',
                'location_name' => 'Linh Park Cedarline',
                'minutes_spent' => 5,
                'cost_impact' => 3902.00
            ]
        );
        DriverTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Driver Tracker diary 2 · Jiwoo Kim Cedarline · Cedarline'],
            [
                'entry_title' => 'Driver Tracker diary 2 · Jiwoo Kim Cedarline · Cedarline',
                'happened_on' => '2026-12-23',
                'owner_name' => 'Jiwoo Kim Cedarline',
                'location_name' => 'Jiwoo Kim Cedarline',
                'minutes_spent' => 10,
                'cost_impact' => 3926.00
            ]
        );
        DriverTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Driver Tracker diary 3 · An Park Cedarline · Cedarline'],
            [
                'entry_title' => 'Driver Tracker diary 3 · An Park Cedarline · Cedarline',
                'happened_on' => '2026-12-24',
                'owner_name' => 'An Park Cedarline',
                'location_name' => 'An Park Cedarline',
                'minutes_spent' => 15,
                'cost_impact' => 3950.00
            ]
        );
        DriverTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Driver Tracker diary 4 · Riku Kim Cedarline · Cedarline'],
            [
                'entry_title' => 'Driver Tracker diary 4 · Riku Kim Cedarline · Cedarline',
                'happened_on' => '2026-12-25',
                'owner_name' => 'Riku Kim Cedarline',
                'location_name' => 'Riku Kim Cedarline',
                'minutes_spent' => 20,
                'cost_impact' => 3974.00
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'driver-tracker-open'],
            [
                'title' => 'How Cedarline opens Driver Tracker',
                'excerpt' => 'Open Cedarline when the fleet in Singapore needs Driver Tracker handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Cedarline in Singapore runs Driver Tracker from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'driver-tracker-monday'],
            [
                'title' => 'Driver Tracker Monday checklist',
                'category' => 'transport',
                'body' => 'Open Driver Tracker, then Money · Cedarline, then Diary · Cedarline. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
