<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RetailFormBuilderRecord;
use App\Models\RetailFormBuilderParty;
use App\Models\RetailFormBuilderCash;
use App\Models\RetailFormBuilderCrew;
use App\Models\RetailFormBuilderSupply;
use App\Models\RetailFormBuilderDiary;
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
                'name' => 'Kindredworks Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+25400000076',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@retail-form-builder.test'],
            [
                'name' => 'Amara Mwangi Kindredworks',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+254000000761',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@retail-form-builder.test'],
            [
                'name' => 'Chika Okeke Kindredworks',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+254000000762',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Kindredworks',
            'legal_name' => 'Kindredworks Retail Form Builder',
            'tagline' => 'Retail Form Builder in Nairobi',
            'brand_color' => '#0f766e',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Kenya',
            'city' => 'Nairobi',
            'currency' => 'KES',
            'address' => '176 Kenyatta Avenue, Nairobi, Kenya',
            'timezone' => 'Africa/Nairobi',
            'locale' => 'en_KE',
            'company_phone' => '+25400000076',
            'company_email' => 'hello@retail-form-builder.test',
            'whatsapp' => '25400000076',
            'service_area' => 'Nairobi, Kenya',
            'tax_name' => 'VAT',
            'tax_rate' => '16',
            'invoice_prefix' => 'KIND-0076',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RetailFormBuilderRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Form Builder record 1 · Amara Mwangi · Kindredworks'],
            [
                'counter_name' => 'Retail Form Builder record 1 · Amara Mwangi · Kindredworks',
                'sku_code' => 'Nairobi SKU 1',
                'aisle_code' => 'Nairobi Aisle 1',
                'reference_code' => 'Nairobi Reference 1',
                'money_amount' => 1484.00,
                'sequence_no' => 78
            ]
        );
        RetailFormBuilderRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Form Builder record 2 · Chika Okeke · Kindredworks'],
            [
                'counter_name' => 'Retail Form Builder record 2 · Chika Okeke · Kindredworks',
                'sku_code' => 'Nairobi SKU 2',
                'aisle_code' => 'Nairobi Aisle 2',
                'reference_code' => 'Nairobi Reference 2',
                'money_amount' => 1508.00,
                'sequence_no' => 83
            ]
        );
        RetailFormBuilderRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Form Builder record 3 · Kwame Mwangi · Kindredworks'],
            [
                'counter_name' => 'Retail Form Builder record 3 · Kwame Mwangi · Kindredworks',
                'sku_code' => 'Nairobi SKU 3',
                'aisle_code' => 'Nairobi Aisle 3',
                'reference_code' => 'Nairobi Reference 3',
                'money_amount' => 1532.00,
                'sequence_no' => 88
            ]
        );
        RetailFormBuilderRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Form Builder record 4 · Amina Okeke · Kindredworks'],
            [
                'counter_name' => 'Retail Form Builder record 4 · Amina Okeke · Kindredworks',
                'sku_code' => 'Nairobi SKU 4',
                'aisle_code' => 'Nairobi Aisle 4',
                'reference_code' => 'Nairobi Reference 4',
                'money_amount' => 1556.00,
                'sequence_no' => 3
            ]
        );
        RetailFormBuilderParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Form Builder party 1 · Jelani Mwangi · Kindredworks'],
            [
                'shopper_name' => 'Retail Form Builder party 1 · Jelani Mwangi · Kindredworks',
                'loyalty_code' => 'Nairobi Loyalty code 1',
                'visit_count' => 78,
                'opted_in' => true,
                'shopper_note' => 'Retail Form Builder party 1 · Jelani Mwangi · Kindredworks is a retail row for Kindredworks in Nairobi, Kenya. The amount on this row is 1495.00 KES. It belongs on the Accounts · Retail Form Builder book and is not reused by another application.',
                'opened_on' => '2026-12-23'
            ]
        );
        RetailFormBuilderParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Form Builder party 2 · Zuri Okeke · Kindredworks'],
            [
                'shopper_name' => 'Retail Form Builder party 2 · Zuri Okeke · Kindredworks',
                'loyalty_code' => 'Nairobi Loyalty code 2',
                'visit_count' => 83,
                'opted_in' => false,
                'shopper_note' => 'Retail Form Builder party 2 · Zuri Okeke · Kindredworks is a retail row for Kindredworks in Nairobi, Kenya. The amount on this row is 1519.00 KES. It belongs on the Accounts · Retail Form Builder book and is not reused by another application.',
                'opened_on' => '2026-12-24'
            ]
        );
        RetailFormBuilderParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Form Builder party 3 · Kofi Mwangi · Kindredworks'],
            [
                'shopper_name' => 'Retail Form Builder party 3 · Kofi Mwangi · Kindredworks',
                'loyalty_code' => 'Nairobi Loyalty code 3',
                'visit_count' => 88,
                'opted_in' => true,
                'shopper_note' => 'Retail Form Builder party 3 · Kofi Mwangi · Kindredworks is a retail row for Kindredworks in Nairobi, Kenya. The amount on this row is 1543.00 KES. It belongs on the Accounts · Retail Form Builder book and is not reused by another application.',
                'opened_on' => '2026-12-25'
            ]
        );
        RetailFormBuilderParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Form Builder party 4 · Ayo Okeke · Kindredworks'],
            [
                'shopper_name' => 'Retail Form Builder party 4 · Ayo Okeke · Kindredworks',
                'loyalty_code' => 'Nairobi Loyalty code 4',
                'visit_count' => 3,
                'opted_in' => false,
                'shopper_note' => 'Retail Form Builder party 4 · Ayo Okeke · Kindredworks is a retail row for Kindredworks in Nairobi, Kenya. The amount on this row is 1567.00 KES. It belongs on the Accounts · Retail Form Builder book and is not reused by another application.',
                'opened_on' => '2026-12-26'
            ]
        );
        RetailFormBuilderCash::query()->updateOrCreate(
            ['money_title' => 'Retail Form Builder cash 1 · Imani Mwangi · Kindredworks'],
            [
                'money_title' => 'Retail Form Builder cash 1 · Imani Mwangi · Kindredworks',
                'issued_on' => '2026-12-23',
                'paid_amount' => 1506.00,
                'money_state' => 'draft',
                'reference_code' => 'Nairobi Reference 1',
                'late_fee' => 1506.00
            ]
        );
        RetailFormBuilderCash::query()->updateOrCreate(
            ['money_title' => 'Retail Form Builder cash 2 · Thabo Okeke · Kindredworks'],
            [
                'money_title' => 'Retail Form Builder cash 2 · Thabo Okeke · Kindredworks',
                'issued_on' => '2026-12-24',
                'paid_amount' => 1530.00,
                'money_state' => 'sent',
                'reference_code' => 'Nairobi Reference 2',
                'late_fee' => 1530.00
            ]
        );
        RetailFormBuilderCash::query()->updateOrCreate(
            ['money_title' => 'Retail Form Builder cash 3 · Nia Mwangi · Kindredworks'],
            [
                'money_title' => 'Retail Form Builder cash 3 · Nia Mwangi · Kindredworks',
                'issued_on' => '2026-12-25',
                'paid_amount' => 1554.00,
                'money_state' => 'partial',
                'reference_code' => 'Nairobi Reference 3',
                'late_fee' => 1554.00
            ]
        );
        RetailFormBuilderCash::query()->updateOrCreate(
            ['money_title' => 'Retail Form Builder cash 4 · Sefu Okeke · Kindredworks'],
            [
                'money_title' => 'Retail Form Builder cash 4 · Sefu Okeke · Kindredworks',
                'issued_on' => '2026-12-26',
                'paid_amount' => 1578.00,
                'money_state' => 'paid',
                'reference_code' => 'Nairobi Reference 4',
                'late_fee' => 1578.00
            ]
        );
        RetailFormBuilderCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Form Builder crew 1 · Amara Mwangi Kindredworks · Kindredworks'],
            [
                'crew_name' => 'Retail Form Builder crew 1 · Amara Mwangi Kindredworks · Kindredworks',
                'shift_name' => 'open',
                'station_name' => 'Amara Mwangi Kindredworks',
                'review_on' => '2026-12-23',
                'crew_note' => 'Retail Form Builder crew 1 · Amara Mwangi Kindredworks · Kindredworks is a retail row for Kindredworks in Nairobi, Kenya. The amount on this row is 1517.00 KES. It belongs on the Crew · Nairobi book and is not reused by another application.',
                'emergency_name' => 'Amara Mwangi Kindredworks'
            ]
        );
        RetailFormBuilderCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Form Builder crew 2 · Chika Okeke Kindredworks · Kindredworks'],
            [
                'crew_name' => 'Retail Form Builder crew 2 · Chika Okeke Kindredworks · Kindredworks',
                'shift_name' => 'mid',
                'station_name' => 'Chika Okeke Kindredworks',
                'review_on' => '2026-12-24',
                'crew_note' => 'Retail Form Builder crew 2 · Chika Okeke Kindredworks · Kindredworks is a retail row for Kindredworks in Nairobi, Kenya. The amount on this row is 1541.00 KES. It belongs on the Crew · Nairobi book and is not reused by another application.',
                'emergency_name' => 'Chika Okeke Kindredworks'
            ]
        );
        RetailFormBuilderCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Form Builder crew 3 · Kwame Mwangi Kindredworks · Kindredworks'],
            [
                'crew_name' => 'Retail Form Builder crew 3 · Kwame Mwangi Kindredworks · Kindredworks',
                'shift_name' => 'close',
                'station_name' => 'Kwame Mwangi Kindredworks',
                'review_on' => '2026-12-25',
                'crew_note' => 'Retail Form Builder crew 3 · Kwame Mwangi Kindredworks · Kindredworks is a retail row for Kindredworks in Nairobi, Kenya. The amount on this row is 1565.00 KES. It belongs on the Crew · Nairobi book and is not reused by another application.',
                'emergency_name' => 'Kwame Mwangi Kindredworks'
            ]
        );
        RetailFormBuilderCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Form Builder crew 4 · Amina Okeke Kindredworks · Kindredworks'],
            [
                'crew_name' => 'Retail Form Builder crew 4 · Amina Okeke Kindredworks · Kindredworks',
                'shift_name' => 'night',
                'station_name' => 'Amina Okeke Kindredworks',
                'review_on' => '2026-12-26',
                'crew_note' => 'Retail Form Builder crew 4 · Amina Okeke Kindredworks · Kindredworks is a retail row for Kindredworks in Nairobi, Kenya. The amount on this row is 1589.00 KES. It belongs on the Crew · Nairobi book and is not reused by another application.',
                'emergency_name' => 'Amina Okeke Kindredworks'
            ]
        );
        RetailFormBuilderSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Form Builder supply 1 · Jelani Mwangi Kindredworks · Kindredworks'],
            [
                'supplier_name' => 'Retail Form Builder supply 1 · Jelani Mwangi Kindredworks · Kindredworks',
                'pack_qty' => 78,
                'last_cost' => 1528.00,
                'preferred' => true,
                'contact_name' => 'Jelani Mwangi Kindredworks',
                'quality_ok' => true
            ]
        );
        RetailFormBuilderSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Form Builder supply 2 · Zuri Okeke Kindredworks · Kindredworks'],
            [
                'supplier_name' => 'Retail Form Builder supply 2 · Zuri Okeke Kindredworks · Kindredworks',
                'pack_qty' => 83,
                'last_cost' => 1552.00,
                'preferred' => false,
                'contact_name' => 'Zuri Okeke Kindredworks',
                'quality_ok' => false
            ]
        );
        RetailFormBuilderSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Form Builder supply 3 · Kofi Mwangi Kindredworks · Kindredworks'],
            [
                'supplier_name' => 'Retail Form Builder supply 3 · Kofi Mwangi Kindredworks · Kindredworks',
                'pack_qty' => 88,
                'last_cost' => 1576.00,
                'preferred' => true,
                'contact_name' => 'Kofi Mwangi Kindredworks',
                'quality_ok' => true
            ]
        );
        RetailFormBuilderSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Form Builder supply 4 · Ayo Okeke Kindredworks · Kindredworks'],
            [
                'supplier_name' => 'Retail Form Builder supply 4 · Ayo Okeke Kindredworks · Kindredworks',
                'pack_qty' => 3,
                'last_cost' => 1600.00,
                'preferred' => false,
                'contact_name' => 'Ayo Okeke Kindredworks',
                'quality_ok' => false
            ]
        );
        RetailFormBuilderDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Form Builder diary 1 · Imani Mwangi Kindredworks · Kindredworks'],
            [
                'entry_title' => 'Retail Form Builder diary 1 · Imani Mwangi Kindredworks · Kindredworks',
                'owner_name' => 'Imani Mwangi Kindredworks',
                'follow_up_on' => '2026-12-23',
                'entry_body' => 'Retail Form Builder diary 1 · Imani Mwangi Kindredworks · Kindredworks is a retail row for Kindredworks in Nairobi, Kenya. The amount on this row is 1539.00 KES. It belongs on the Diary · Kindredworks book and is not reused by another application.',
                'attachment_ref' => 'Nairobi File reference 1',
                'minutes_spent' => 78
            ]
        );
        RetailFormBuilderDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Form Builder diary 2 · Thabo Okeke Kindredworks · Kindredworks'],
            [
                'entry_title' => 'Retail Form Builder diary 2 · Thabo Okeke Kindredworks · Kindredworks',
                'owner_name' => 'Thabo Okeke Kindredworks',
                'follow_up_on' => '2026-12-24',
                'entry_body' => 'Retail Form Builder diary 2 · Thabo Okeke Kindredworks · Kindredworks is a retail row for Kindredworks in Nairobi, Kenya. The amount on this row is 1563.00 KES. It belongs on the Diary · Kindredworks book and is not reused by another application.',
                'attachment_ref' => 'Nairobi File reference 2',
                'minutes_spent' => 83
            ]
        );
        RetailFormBuilderDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Form Builder diary 3 · Nia Mwangi Kindredworks · Kindredworks'],
            [
                'entry_title' => 'Retail Form Builder diary 3 · Nia Mwangi Kindredworks · Kindredworks',
                'owner_name' => 'Nia Mwangi Kindredworks',
                'follow_up_on' => '2026-12-25',
                'entry_body' => 'Retail Form Builder diary 3 · Nia Mwangi Kindredworks · Kindredworks is a retail row for Kindredworks in Nairobi, Kenya. The amount on this row is 1587.00 KES. It belongs on the Diary · Kindredworks book and is not reused by another application.',
                'attachment_ref' => 'Nairobi File reference 3',
                'minutes_spent' => 88
            ]
        );
        RetailFormBuilderDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Form Builder diary 4 · Sefu Okeke Kindredworks · Kindredworks'],
            [
                'entry_title' => 'Retail Form Builder diary 4 · Sefu Okeke Kindredworks · Kindredworks',
                'owner_name' => 'Sefu Okeke Kindredworks',
                'follow_up_on' => '2026-12-26',
                'entry_body' => 'Retail Form Builder diary 4 · Sefu Okeke Kindredworks · Kindredworks is a retail row for Kindredworks in Nairobi, Kenya. The amount on this row is 1611.00 KES. It belongs on the Diary · Kindredworks book and is not reused by another application.',
                'attachment_ref' => 'Nairobi File reference 4',
                'minutes_spent' => 3
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'retail-form-builder-open'],
            [
                'title' => 'How Kindredworks opens Retail Form Builder',
                'excerpt' => 'Retail Form Builder at Kindredworks is how a Nairobi shop opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Kindredworks in Nairobi runs Retail Form Builder from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'retail-form-builder-monday'],
            [
                'title' => 'Retail Form Builder Monday checklist',
                'category' => 'retail',
                'body' => 'Open Retail Form Builder, then Money · Kindredworks, then Diary · Kindredworks. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
