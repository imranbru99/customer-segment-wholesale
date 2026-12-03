<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\CustomerSegmentWholesaleRecord;
use App\Models\CustomerSegmentWholesaleParty;
use App\Models\CustomerSegmentWholesaleCash;
use App\Models\CustomerSegmentWholesaleCrew;
use App\Models\CustomerSegmentWholesaleSupply;
use App\Models\CustomerSegmentWholesaleDiary;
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
                'name' => 'Quietdock Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+2700000815',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@customer-segment-wholesale.test'],
            [
                'name' => 'Amara Osei Quietdock',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+27000008151',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@customer-segment-wholesale.test'],
            [
                'name' => 'Chika Boateng Quietdock',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+27000008152',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Quietdock',
            'legal_name' => 'Quietdock Customer Segment Wholesale',
            'tagline' => 'Customer Segment Wholesale in Johannesburg',
            'brand_color' => '#be123c',
            'logo_path' => 'brand/logo.svg',
            'country' => 'South Africa',
            'city' => 'Johannesburg',
            'currency' => 'ZAR',
            'address' => '915 Rivonia Road, Johannesburg, South Africa',
            'timezone' => 'Africa/Johannesburg',
            'locale' => 'en_ZA',
            'company_phone' => '+2700000815',
            'company_email' => 'hello@customer-segment-wholesale.test',
            'whatsapp' => '2700000815',
            'service_area' => 'Johannesburg, South Africa',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'QUIE-0815',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                CustomerSegmentWholesaleRecord::query()->updateOrCreate(
            ['order_no' => 'Customer Segment Wholesale record 1 · Amara Osei Quietdock · Quietdock'],
            [
                'order_no' => 'Customer Segment Wholesale record 1 · Amara Osei Quietdock · Quietdock',
                'account_name' => 'Amara Osei Quietdock',
                'channel_name' => 'Amara Osei Quietdock',
                'window_start' => '2026-12-06 08:15:00',
                'tax_amount' => 1125.00,
                'approved_flag' => true
            ]
        );
        CustomerSegmentWholesaleRecord::query()->updateOrCreate(
            ['order_no' => 'Customer Segment Wholesale record 2 · Chika Boateng Quietdock · Quietdock'],
            [
                'order_no' => 'Customer Segment Wholesale record 2 · Chika Boateng Quietdock · Quietdock',
                'account_name' => 'Chika Boateng Quietdock',
                'channel_name' => 'Chika Boateng Quietdock',
                'window_start' => '2026-12-07 09:15:00',
                'tax_amount' => 1149.00,
                'approved_flag' => false
            ]
        );
        CustomerSegmentWholesaleRecord::query()->updateOrCreate(
            ['order_no' => 'Customer Segment Wholesale record 3 · Kwame Osei Quietdock · Quietdock'],
            [
                'order_no' => 'Customer Segment Wholesale record 3 · Kwame Osei Quietdock · Quietdock',
                'account_name' => 'Kwame Osei Quietdock',
                'channel_name' => 'Kwame Osei Quietdock',
                'window_start' => '2026-12-08 10:15:00',
                'tax_amount' => 1173.00,
                'approved_flag' => true
            ]
        );
        CustomerSegmentWholesaleRecord::query()->updateOrCreate(
            ['order_no' => 'Customer Segment Wholesale record 4 · Amina Boateng Quietdock · Quietdock'],
            [
                'order_no' => 'Customer Segment Wholesale record 4 · Amina Boateng Quietdock · Quietdock',
                'account_name' => 'Amina Boateng Quietdock',
                'channel_name' => 'Amina Boateng Quietdock',
                'window_start' => '2026-12-09 11:15:00',
                'tax_amount' => 1197.00,
                'approved_flag' => false
            ]
        );
        CustomerSegmentWholesaleParty::query()->updateOrCreate(
            ['account_name' => 'Customer Segment Wholesale party 1 · Jelani Osei Quietdock · Quietdock'],
            [
                'account_name' => 'Customer Segment Wholesale party 1 · Jelani Osei Quietdock · Quietdock',
                'contact_name' => 'Jelani Osei Quietdock',
                'location_name' => 'Jelani Osei Quietdock',
                'quantity_count' => 7,
                'handler_name' => 'Jelani Osei Quietdock',
                'sequence_no' => 7
            ]
        );
        CustomerSegmentWholesaleParty::query()->updateOrCreate(
            ['account_name' => 'Customer Segment Wholesale party 2 · Zuri Boateng Quietdock · Quietdock'],
            [
                'account_name' => 'Customer Segment Wholesale party 2 · Zuri Boateng Quietdock · Quietdock',
                'contact_name' => 'Zuri Boateng Quietdock',
                'location_name' => 'Zuri Boateng Quietdock',
                'quantity_count' => 12,
                'handler_name' => 'Zuri Boateng Quietdock',
                'sequence_no' => 12
            ]
        );
        CustomerSegmentWholesaleParty::query()->updateOrCreate(
            ['account_name' => 'Customer Segment Wholesale party 3 · Kofi Osei Quietdock · Quietdock'],
            [
                'account_name' => 'Customer Segment Wholesale party 3 · Kofi Osei Quietdock · Quietdock',
                'contact_name' => 'Kofi Osei Quietdock',
                'location_name' => 'Kofi Osei Quietdock',
                'quantity_count' => 17,
                'handler_name' => 'Kofi Osei Quietdock',
                'sequence_no' => 17
            ]
        );
        CustomerSegmentWholesaleParty::query()->updateOrCreate(
            ['account_name' => 'Customer Segment Wholesale party 4 · Ayo Boateng Quietdock · Quietdock'],
            [
                'account_name' => 'Customer Segment Wholesale party 4 · Ayo Boateng Quietdock · Quietdock',
                'contact_name' => 'Ayo Boateng Quietdock',
                'location_name' => 'Ayo Boateng Quietdock',
                'quantity_count' => 22,
                'handler_name' => 'Ayo Boateng Quietdock',
                'sequence_no' => 22
            ]
        );
        CustomerSegmentWholesaleCash::query()->updateOrCreate(
            ['currency_code' => 'Customer Segment Wholesale cash 1 · Imani Osei Quietdock · Quietdock'],
            [
                'currency_code' => 'Customer Segment Wholesale cash 1 · Imani Osei Quietdock · Quietdock',
                'late_fee' => 1147.00,
                'approved_flag' => true,
                'issued_on' => '2026-12-06',
                'paid_amount' => 1147.00,
                'method_name' => 'cash'
            ]
        );
        CustomerSegmentWholesaleCash::query()->updateOrCreate(
            ['currency_code' => 'Customer Segment Wholesale cash 2 · Thabo Boateng Quietdock · Quietdock'],
            [
                'currency_code' => 'Customer Segment Wholesale cash 2 · Thabo Boateng Quietdock · Quietdock',
                'late_fee' => 1171.00,
                'approved_flag' => false,
                'issued_on' => '2026-12-07',
                'paid_amount' => 1171.00,
                'method_name' => 'card'
            ]
        );
        CustomerSegmentWholesaleCash::query()->updateOrCreate(
            ['currency_code' => 'Customer Segment Wholesale cash 3 · Nia Osei Quietdock · Quietdock'],
            [
                'currency_code' => 'Customer Segment Wholesale cash 3 · Nia Osei Quietdock · Quietdock',
                'late_fee' => 1195.00,
                'approved_flag' => true,
                'issued_on' => '2026-12-08',
                'paid_amount' => 1195.00,
                'method_name' => 'transfer'
            ]
        );
        CustomerSegmentWholesaleCash::query()->updateOrCreate(
            ['currency_code' => 'Customer Segment Wholesale cash 4 · Sefu Boateng Quietdock · Quietdock'],
            [
                'currency_code' => 'Customer Segment Wholesale cash 4 · Sefu Boateng Quietdock · Quietdock',
                'late_fee' => 1219.00,
                'approved_flag' => false,
                'issued_on' => '2026-12-09',
                'paid_amount' => 1219.00,
                'method_name' => 'credit'
            ]
        );
        CustomerSegmentWholesaleCrew::query()->updateOrCreate(
            ['badge_code' => 'Customer Segment Wholesale crew 1 · Amara Osei Quietdock · Quietdock'],
            [
                'badge_code' => 'Customer Segment Wholesale crew 1 · Amara Osei Quietdock · Quietdock',
                'language_name' => 'Amara Osei Quietdock',
                'shift_name' => 'open',
                'active_crew' => true,
                'review_on' => '2026-12-06',
                'overtime_ok' => true
            ]
        );
        CustomerSegmentWholesaleCrew::query()->updateOrCreate(
            ['badge_code' => 'Customer Segment Wholesale crew 2 · Chika Boateng Quietdock · Quietdock'],
            [
                'badge_code' => 'Customer Segment Wholesale crew 2 · Chika Boateng Quietdock · Quietdock',
                'language_name' => 'Chika Boateng Quietdock',
                'shift_name' => 'mid',
                'active_crew' => false,
                'review_on' => '2026-12-07',
                'overtime_ok' => false
            ]
        );
        CustomerSegmentWholesaleCrew::query()->updateOrCreate(
            ['badge_code' => 'Customer Segment Wholesale crew 3 · Kwame Osei Quietdock · Quietdock'],
            [
                'badge_code' => 'Customer Segment Wholesale crew 3 · Kwame Osei Quietdock · Quietdock',
                'language_name' => 'Kwame Osei Quietdock',
                'shift_name' => 'close',
                'active_crew' => true,
                'review_on' => '2026-12-08',
                'overtime_ok' => true
            ]
        );
        CustomerSegmentWholesaleCrew::query()->updateOrCreate(
            ['badge_code' => 'Customer Segment Wholesale crew 4 · Amina Boateng Quietdock · Quietdock'],
            [
                'badge_code' => 'Customer Segment Wholesale crew 4 · Amina Boateng Quietdock · Quietdock',
                'language_name' => 'Amina Boateng Quietdock',
                'shift_name' => 'night',
                'active_crew' => false,
                'review_on' => '2026-12-09',
                'overtime_ok' => false
            ]
        );
        CustomerSegmentWholesaleSupply::query()->updateOrCreate(
            ['currency_code' => 'Customer Segment Wholesale supply 1 · Jelani Osei Quietdock · Quietdock'],
            [
                'currency_code' => 'Customer Segment Wholesale supply 1 · Jelani Osei Quietdock · Quietdock',
                'pack_qty' => 7,
                'last_cost' => 1169.00,
                'lead_days' => 7,
                'preferred' => true,
                'supply_note' => 'Customer Segment Wholesale supply 1 · Jelani Osei Quietdock · Quietdock is a wholesale row for Quietdock in Johannesburg, South Africa. The amount on this row is 1169.00 ZAR. It belongs on the Suppliers · Customer Segment Wholesale book and is not reused by another application.'
            ]
        );
        CustomerSegmentWholesaleSupply::query()->updateOrCreate(
            ['currency_code' => 'Customer Segment Wholesale supply 2 · Zuri Boateng Quietdock · Quietdock'],
            [
                'currency_code' => 'Customer Segment Wholesale supply 2 · Zuri Boateng Quietdock · Quietdock',
                'pack_qty' => 12,
                'last_cost' => 1193.00,
                'lead_days' => 12,
                'preferred' => false,
                'supply_note' => 'Customer Segment Wholesale supply 2 · Zuri Boateng Quietdock · Quietdock is a wholesale row for Quietdock in Johannesburg, South Africa. The amount on this row is 1193.00 ZAR. It belongs on the Suppliers · Customer Segment Wholesale book and is not reused by another application.'
            ]
        );
        CustomerSegmentWholesaleSupply::query()->updateOrCreate(
            ['currency_code' => 'Customer Segment Wholesale supply 3 · Kofi Osei Quietdock · Quietdock'],
            [
                'currency_code' => 'Customer Segment Wholesale supply 3 · Kofi Osei Quietdock · Quietdock',
                'pack_qty' => 17,
                'last_cost' => 1217.00,
                'lead_days' => 17,
                'preferred' => true,
                'supply_note' => 'Customer Segment Wholesale supply 3 · Kofi Osei Quietdock · Quietdock is a wholesale row for Quietdock in Johannesburg, South Africa. The amount on this row is 1217.00 ZAR. It belongs on the Suppliers · Customer Segment Wholesale book and is not reused by another application.'
            ]
        );
        CustomerSegmentWholesaleSupply::query()->updateOrCreate(
            ['currency_code' => 'Customer Segment Wholesale supply 4 · Ayo Boateng Quietdock · Quietdock'],
            [
                'currency_code' => 'Customer Segment Wholesale supply 4 · Ayo Boateng Quietdock · Quietdock',
                'pack_qty' => 22,
                'last_cost' => 1241.00,
                'lead_days' => 22,
                'preferred' => false,
                'supply_note' => 'Customer Segment Wholesale supply 4 · Ayo Boateng Quietdock · Quietdock is a wholesale row for Quietdock in Johannesburg, South Africa. The amount on this row is 1241.00 ZAR. It belongs on the Suppliers · Customer Segment Wholesale book and is not reused by another application.'
            ]
        );
        CustomerSegmentWholesaleDiary::query()->updateOrCreate(
            ['owner_name' => 'Customer Segment Wholesale diary 1 · Imani Osei Quietdock · Quietdock'],
            [
                'owner_name' => 'Customer Segment Wholesale diary 1 · Imani Osei Quietdock · Quietdock',
                'location_name' => 'Imani Osei Quietdock',
                'closed_flag' => true,
                'attachment_ref' => 'Johannesburg File reference 1',
                'next_step' => 'Johannesburg Next step 1',
                'diary_note' => 'Customer Segment Wholesale diary 1 · Imani Osei Quietdock · Quietdock is a wholesale row for Quietdock in Johannesburg, South Africa. The amount on this row is 1180.00 ZAR. It belongs on the Diary · Quietdock book and is not reused by another application.'
            ]
        );
        CustomerSegmentWholesaleDiary::query()->updateOrCreate(
            ['owner_name' => 'Customer Segment Wholesale diary 2 · Thabo Boateng Quietdock · Quietdock'],
            [
                'owner_name' => 'Customer Segment Wholesale diary 2 · Thabo Boateng Quietdock · Quietdock',
                'location_name' => 'Thabo Boateng Quietdock',
                'closed_flag' => false,
                'attachment_ref' => 'Johannesburg File reference 2',
                'next_step' => 'Johannesburg Next step 2',
                'diary_note' => 'Customer Segment Wholesale diary 2 · Thabo Boateng Quietdock · Quietdock is a wholesale row for Quietdock in Johannesburg, South Africa. The amount on this row is 1204.00 ZAR. It belongs on the Diary · Quietdock book and is not reused by another application.'
            ]
        );
        CustomerSegmentWholesaleDiary::query()->updateOrCreate(
            ['owner_name' => 'Customer Segment Wholesale diary 3 · Nia Osei Quietdock · Quietdock'],
            [
                'owner_name' => 'Customer Segment Wholesale diary 3 · Nia Osei Quietdock · Quietdock',
                'location_name' => 'Nia Osei Quietdock',
                'closed_flag' => true,
                'attachment_ref' => 'Johannesburg File reference 3',
                'next_step' => 'Johannesburg Next step 3',
                'diary_note' => 'Customer Segment Wholesale diary 3 · Nia Osei Quietdock · Quietdock is a wholesale row for Quietdock in Johannesburg, South Africa. The amount on this row is 1228.00 ZAR. It belongs on the Diary · Quietdock book and is not reused by another application.'
            ]
        );
        CustomerSegmentWholesaleDiary::query()->updateOrCreate(
            ['owner_name' => 'Customer Segment Wholesale diary 4 · Sefu Boateng Quietdock · Quietdock'],
            [
                'owner_name' => 'Customer Segment Wholesale diary 4 · Sefu Boateng Quietdock · Quietdock',
                'location_name' => 'Sefu Boateng Quietdock',
                'closed_flag' => false,
                'attachment_ref' => 'Johannesburg File reference 4',
                'next_step' => 'Johannesburg Next step 4',
                'diary_note' => 'Customer Segment Wholesale diary 4 · Sefu Boateng Quietdock · Quietdock is a wholesale row for Quietdock in Johannesburg, South Africa. The amount on this row is 1252.00 ZAR. It belongs on the Diary · Quietdock book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'customer-segment-wholesale-open'],
            [
                'title' => 'How Quietdock opens Customer Segment Wholesale',
                'excerpt' => 'Quietdock\'s Customer Segment Wholesale is the wholesale record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Quietdock in Johannesburg runs Customer Segment Wholesale from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'customer-segment-wholesale-monday'],
            [
                'title' => 'Customer Segment Wholesale Monday checklist',
                'category' => 'wholesale',
                'body' => 'Open Customer Segment Wholesale, then Money · Quietdock, then Diary · Quietdock. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
