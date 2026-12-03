<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\StaffPerformanceHotelRecord;
use App\Models\StaffPerformanceHotelParty;
use App\Models\StaffPerformanceHotelCash;
use App\Models\StaffPerformanceHotelCrew;
use App\Models\StaffPerformanceHotelSupply;
use App\Models\StaffPerformanceHotelDiary;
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
                'name' => 'Kindredmill Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9000000576',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@staff-performance-hotel.test'],
            [
                'name' => 'Omar Qureshi Kindredmill',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+90000005761',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@staff-performance-hotel.test'],
            [
                'name' => 'Layla Haddad Kindredmill',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+90000005762',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Kindredmill',
            'legal_name' => 'Kindredmill Staff Performance Hotel',
            'tagline' => 'Staff Performance Hotel in Istanbul',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Turkey',
            'city' => 'Istanbul',
            'currency' => 'TRY',
            'address' => '676 Istiklal Caddesi, Istanbul, Turkey',
            'timezone' => 'Europe/Istanbul',
            'locale' => 'tr_TR',
            'company_phone' => '+9000000576',
            'company_email' => 'hello@staff-performance-hotel.test',
            'whatsapp' => '9000000576',
            'service_area' => 'Istanbul, Turkey',
            'tax_name' => 'KDV',
            'tax_rate' => '20',
            'invoice_prefix' => 'KIND-0576',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                StaffPerformanceHotelRecord::query()->updateOrCreate(
            ['folio_no' => 'Staff Performance Hotel record 1 · Omar Qureshi Kindredmill · Kindredmill'],
            [
                'folio_no' => 'Staff Performance Hotel record 1 · Omar Qureshi Kindredmill · Kindredmill',
                'room_code' => 'Istanbul Room 1',
                'checked_in' => true,
                'priority_band' => 'low',
                'condition_note' => 'Staff Performance Hotel record 1 · Omar Qureshi Kindredmill · Kindredmill is a hospitality row for Kindredmill in Istanbul, Turkey. The amount on this row is 1384.00 TRY. It belongs on the Staff Performance Hotel book and is not reused by another application.',
                'source_name' => 'Omar Qureshi Kindredmill'
            ]
        );
        StaffPerformanceHotelRecord::query()->updateOrCreate(
            ['folio_no' => 'Staff Performance Hotel record 2 · Layla Haddad Kindredmill · Kindredmill'],
            [
                'folio_no' => 'Staff Performance Hotel record 2 · Layla Haddad Kindredmill · Kindredmill',
                'room_code' => 'Istanbul Room 2',
                'checked_in' => false,
                'priority_band' => 'normal',
                'condition_note' => 'Staff Performance Hotel record 2 · Layla Haddad Kindredmill · Kindredmill is a hospitality row for Kindredmill in Istanbul, Turkey. The amount on this row is 1408.00 TRY. It belongs on the Staff Performance Hotel book and is not reused by another application.',
                'source_name' => 'Layla Haddad Kindredmill'
            ]
        );
        StaffPerformanceHotelRecord::query()->updateOrCreate(
            ['folio_no' => 'Staff Performance Hotel record 3 · Hassan Qureshi Kindredmill · Kindredmill'],
            [
                'folio_no' => 'Staff Performance Hotel record 3 · Hassan Qureshi Kindredmill · Kindredmill',
                'room_code' => 'Istanbul Room 3',
                'checked_in' => true,
                'priority_band' => 'high',
                'condition_note' => 'Staff Performance Hotel record 3 · Hassan Qureshi Kindredmill · Kindredmill is a hospitality row for Kindredmill in Istanbul, Turkey. The amount on this row is 1432.00 TRY. It belongs on the Staff Performance Hotel book and is not reused by another application.',
                'source_name' => 'Hassan Qureshi Kindredmill'
            ]
        );
        StaffPerformanceHotelRecord::query()->updateOrCreate(
            ['folio_no' => 'Staff Performance Hotel record 4 · Yara Haddad Kindredmill · Kindredmill'],
            [
                'folio_no' => 'Staff Performance Hotel record 4 · Yara Haddad Kindredmill · Kindredmill',
                'room_code' => 'Istanbul Room 4',
                'checked_in' => false,
                'priority_band' => 'urgent',
                'condition_note' => 'Staff Performance Hotel record 4 · Yara Haddad Kindredmill · Kindredmill is a hospitality row for Kindredmill in Istanbul, Turkey. The amount on this row is 1456.00 TRY. It belongs on the Staff Performance Hotel book and is not reused by another application.',
                'source_name' => 'Yara Haddad Kindredmill'
            ]
        );
        StaffPerformanceHotelParty::query()->updateOrCreate(
            ['guest_name' => 'Staff Performance Hotel party 1 · Karim Qureshi Kindredmill · Kindredmill'],
            [
                'guest_name' => 'Staff Performance Hotel party 1 · Karim Qureshi Kindredmill · Kindredmill',
                'folio_no' => 'Istanbul Folio 1',
                'nights' => 38,
                'priority_band' => 'low',
                'handler_name' => 'Karim Qureshi Kindredmill',
                'window_start' => '2026-12-10 08:15:00'
            ]
        );
        StaffPerformanceHotelParty::query()->updateOrCreate(
            ['guest_name' => 'Staff Performance Hotel party 2 · Hiba Haddad Kindredmill · Kindredmill'],
            [
                'guest_name' => 'Staff Performance Hotel party 2 · Hiba Haddad Kindredmill · Kindredmill',
                'folio_no' => 'Istanbul Folio 2',
                'nights' => 43,
                'priority_band' => 'normal',
                'handler_name' => 'Hiba Haddad Kindredmill',
                'window_start' => '2026-12-11 09:15:00'
            ]
        );
        StaffPerformanceHotelParty::query()->updateOrCreate(
            ['guest_name' => 'Staff Performance Hotel party 3 · Samir Qureshi Kindredmill · Kindredmill'],
            [
                'guest_name' => 'Staff Performance Hotel party 3 · Samir Qureshi Kindredmill · Kindredmill',
                'folio_no' => 'Istanbul Folio 3',
                'nights' => 48,
                'priority_band' => 'high',
                'handler_name' => 'Samir Qureshi Kindredmill',
                'window_start' => '2026-12-12 10:15:00'
            ]
        );
        StaffPerformanceHotelParty::query()->updateOrCreate(
            ['guest_name' => 'Staff Performance Hotel party 4 · Dina Haddad Kindredmill · Kindredmill'],
            [
                'guest_name' => 'Staff Performance Hotel party 4 · Dina Haddad Kindredmill · Kindredmill',
                'folio_no' => 'Istanbul Folio 4',
                'nights' => 53,
                'priority_band' => 'urgent',
                'handler_name' => 'Dina Haddad Kindredmill',
                'window_start' => '2026-12-13 11:15:00'
            ]
        );
        StaffPerformanceHotelCash::query()->updateOrCreate(
            ['money_title' => 'Staff Performance Hotel cash 1 · Rashid Qureshi Kindredmill · Kindredmill'],
            [
                'money_title' => 'Staff Performance Hotel cash 1 · Rashid Qureshi Kindredmill · Kindredmill',
                'due_on' => '2026-12-10',
                'paid_amount' => 1406.00,
                'money_state' => 'draft',
                'reference_code' => 'Istanbul Reference 1',
                'chase_on' => '2026-12-10'
            ]
        );
        StaffPerformanceHotelCash::query()->updateOrCreate(
            ['money_title' => 'Staff Performance Hotel cash 2 · Salma Haddad Kindredmill · Kindredmill'],
            [
                'money_title' => 'Staff Performance Hotel cash 2 · Salma Haddad Kindredmill · Kindredmill',
                'due_on' => '2026-12-11',
                'paid_amount' => 1430.00,
                'money_state' => 'sent',
                'reference_code' => 'Istanbul Reference 2',
                'chase_on' => '2026-12-11'
            ]
        );
        StaffPerformanceHotelCash::query()->updateOrCreate(
            ['money_title' => 'Staff Performance Hotel cash 3 · Farid Qureshi Kindredmill · Kindredmill'],
            [
                'money_title' => 'Staff Performance Hotel cash 3 · Farid Qureshi Kindredmill · Kindredmill',
                'due_on' => '2026-12-12',
                'paid_amount' => 1454.00,
                'money_state' => 'partial',
                'reference_code' => 'Istanbul Reference 3',
                'chase_on' => '2026-12-12'
            ]
        );
        StaffPerformanceHotelCash::query()->updateOrCreate(
            ['money_title' => 'Staff Performance Hotel cash 4 · Amira Haddad Kindredmill · Kindredmill'],
            [
                'money_title' => 'Staff Performance Hotel cash 4 · Amira Haddad Kindredmill · Kindredmill',
                'due_on' => '2026-12-13',
                'paid_amount' => 1478.00,
                'money_state' => 'paid',
                'reference_code' => 'Istanbul Reference 4',
                'chase_on' => '2026-12-13'
            ]
        );
        StaffPerformanceHotelCrew::query()->updateOrCreate(
            ['crew_name' => 'Staff Performance Hotel crew 1 · Omar Qureshi Kindredmill · Kindredmill'],
            [
                'crew_name' => 'Staff Performance Hotel crew 1 · Omar Qureshi Kindredmill · Kindredmill',
                'hourly_rate' => 1417.00,
                'station_name' => 'Omar Qureshi Kindredmill',
                'review_on' => '2026-12-10',
                'badge_code' => 'Istanbul Badge 1',
                'crew_note' => 'Staff Performance Hotel crew 1 · Omar Qureshi Kindredmill · Kindredmill is a hospitality row for Kindredmill in Istanbul, Turkey. The amount on this row is 1417.00 TRY. It belongs on the Crew · Istanbul book and is not reused by another application.'
            ]
        );
        StaffPerformanceHotelCrew::query()->updateOrCreate(
            ['crew_name' => 'Staff Performance Hotel crew 2 · Layla Haddad Kindredmill · Kindredmill'],
            [
                'crew_name' => 'Staff Performance Hotel crew 2 · Layla Haddad Kindredmill · Kindredmill',
                'hourly_rate' => 1441.00,
                'station_name' => 'Layla Haddad Kindredmill',
                'review_on' => '2026-12-11',
                'badge_code' => 'Istanbul Badge 2',
                'crew_note' => 'Staff Performance Hotel crew 2 · Layla Haddad Kindredmill · Kindredmill is a hospitality row for Kindredmill in Istanbul, Turkey. The amount on this row is 1441.00 TRY. It belongs on the Crew · Istanbul book and is not reused by another application.'
            ]
        );
        StaffPerformanceHotelCrew::query()->updateOrCreate(
            ['crew_name' => 'Staff Performance Hotel crew 3 · Hassan Qureshi Kindredmill · Kindredmill'],
            [
                'crew_name' => 'Staff Performance Hotel crew 3 · Hassan Qureshi Kindredmill · Kindredmill',
                'hourly_rate' => 1465.00,
                'station_name' => 'Hassan Qureshi Kindredmill',
                'review_on' => '2026-12-12',
                'badge_code' => 'Istanbul Badge 3',
                'crew_note' => 'Staff Performance Hotel crew 3 · Hassan Qureshi Kindredmill · Kindredmill is a hospitality row for Kindredmill in Istanbul, Turkey. The amount on this row is 1465.00 TRY. It belongs on the Crew · Istanbul book and is not reused by another application.'
            ]
        );
        StaffPerformanceHotelCrew::query()->updateOrCreate(
            ['crew_name' => 'Staff Performance Hotel crew 4 · Yara Haddad Kindredmill · Kindredmill'],
            [
                'crew_name' => 'Staff Performance Hotel crew 4 · Yara Haddad Kindredmill · Kindredmill',
                'hourly_rate' => 1489.00,
                'station_name' => 'Yara Haddad Kindredmill',
                'review_on' => '2026-12-13',
                'badge_code' => 'Istanbul Badge 4',
                'crew_note' => 'Staff Performance Hotel crew 4 · Yara Haddad Kindredmill · Kindredmill is a hospitality row for Kindredmill in Istanbul, Turkey. The amount on this row is 1489.00 TRY. It belongs on the Crew · Istanbul book and is not reused by another application.'
            ]
        );
        StaffPerformanceHotelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Staff Performance Hotel supply 1 · Karim Qureshi Kindredmill · Kindredmill'],
            [
                'supplier_name' => 'Staff Performance Hotel supply 1 · Karim Qureshi Kindredmill · Kindredmill',
                'last_cost' => 1428.00,
                'lead_days' => 38,
                'contact_name' => 'Karim Qureshi Kindredmill',
                'warehouse_name' => 'Karim Qureshi Kindredmill',
                'tax_number' => 'Istanbul Tax number 1'
            ]
        );
        StaffPerformanceHotelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Staff Performance Hotel supply 2 · Hiba Haddad Kindredmill · Kindredmill'],
            [
                'supplier_name' => 'Staff Performance Hotel supply 2 · Hiba Haddad Kindredmill · Kindredmill',
                'last_cost' => 1452.00,
                'lead_days' => 43,
                'contact_name' => 'Hiba Haddad Kindredmill',
                'warehouse_name' => 'Hiba Haddad Kindredmill',
                'tax_number' => 'Istanbul Tax number 2'
            ]
        );
        StaffPerformanceHotelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Staff Performance Hotel supply 3 · Samir Qureshi Kindredmill · Kindredmill'],
            [
                'supplier_name' => 'Staff Performance Hotel supply 3 · Samir Qureshi Kindredmill · Kindredmill',
                'last_cost' => 1476.00,
                'lead_days' => 48,
                'contact_name' => 'Samir Qureshi Kindredmill',
                'warehouse_name' => 'Samir Qureshi Kindredmill',
                'tax_number' => 'Istanbul Tax number 3'
            ]
        );
        StaffPerformanceHotelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Staff Performance Hotel supply 4 · Dina Haddad Kindredmill · Kindredmill'],
            [
                'supplier_name' => 'Staff Performance Hotel supply 4 · Dina Haddad Kindredmill · Kindredmill',
                'last_cost' => 1500.00,
                'lead_days' => 53,
                'contact_name' => 'Dina Haddad Kindredmill',
                'warehouse_name' => 'Dina Haddad Kindredmill',
                'tax_number' => 'Istanbul Tax number 4'
            ]
        );
        StaffPerformanceHotelDiary::query()->updateOrCreate(
            ['entry_title' => 'Staff Performance Hotel diary 1 · Rashid Qureshi Kindredmill · Kindredmill'],
            [
                'entry_title' => 'Staff Performance Hotel diary 1 · Rashid Qureshi Kindredmill · Kindredmill',
                'location_name' => 'Rashid Qureshi Kindredmill',
                'entry_body' => 'Staff Performance Hotel diary 1 · Rashid Qureshi Kindredmill · Kindredmill is a hospitality row for Kindredmill in Istanbul, Turkey. The amount on this row is 1439.00 TRY. It belongs on the Diary · Kindredmill book and is not reused by another application.',
                'severity' => 'info',
                'attachment_ref' => 'Istanbul File reference 1',
                'cost_impact' => 1439.00
            ]
        );
        StaffPerformanceHotelDiary::query()->updateOrCreate(
            ['entry_title' => 'Staff Performance Hotel diary 2 · Salma Haddad Kindredmill · Kindredmill'],
            [
                'entry_title' => 'Staff Performance Hotel diary 2 · Salma Haddad Kindredmill · Kindredmill',
                'location_name' => 'Salma Haddad Kindredmill',
                'entry_body' => 'Staff Performance Hotel diary 2 · Salma Haddad Kindredmill · Kindredmill is a hospitality row for Kindredmill in Istanbul, Turkey. The amount on this row is 1463.00 TRY. It belongs on the Diary · Kindredmill book and is not reused by another application.',
                'severity' => 'watch',
                'attachment_ref' => 'Istanbul File reference 2',
                'cost_impact' => 1463.00
            ]
        );
        StaffPerformanceHotelDiary::query()->updateOrCreate(
            ['entry_title' => 'Staff Performance Hotel diary 3 · Farid Qureshi Kindredmill · Kindredmill'],
            [
                'entry_title' => 'Staff Performance Hotel diary 3 · Farid Qureshi Kindredmill · Kindredmill',
                'location_name' => 'Farid Qureshi Kindredmill',
                'entry_body' => 'Staff Performance Hotel diary 3 · Farid Qureshi Kindredmill · Kindredmill is a hospitality row for Kindredmill in Istanbul, Turkey. The amount on this row is 1487.00 TRY. It belongs on the Diary · Kindredmill book and is not reused by another application.',
                'severity' => 'act',
                'attachment_ref' => 'Istanbul File reference 3',
                'cost_impact' => 1487.00
            ]
        );
        StaffPerformanceHotelDiary::query()->updateOrCreate(
            ['entry_title' => 'Staff Performance Hotel diary 4 · Amira Haddad Kindredmill · Kindredmill'],
            [
                'entry_title' => 'Staff Performance Hotel diary 4 · Amira Haddad Kindredmill · Kindredmill',
                'location_name' => 'Amira Haddad Kindredmill',
                'entry_body' => 'Staff Performance Hotel diary 4 · Amira Haddad Kindredmill · Kindredmill is a hospitality row for Kindredmill in Istanbul, Turkey. The amount on this row is 1511.00 TRY. It belongs on the Diary · Kindredmill book and is not reused by another application.',
                'severity' => 'stop',
                'attachment_ref' => 'Istanbul File reference 4',
                'cost_impact' => 1511.00
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'staff-performance-hotel-open'],
            [
                'title' => 'How Kindredmill opens Staff Performance Hotel',
                'excerpt' => 'For hospitality in Istanbul, Kindredmill uses Staff Performance Hotel instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Kindredmill in Istanbul runs Staff Performance Hotel from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'staff-performance-hotel-monday'],
            [
                'title' => 'Staff Performance Hotel Monday checklist',
                'category' => 'hospitality',
                'body' => 'Open Staff Performance Hotel, then Money · Kindredmill, then Diary · Kindredmill. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
