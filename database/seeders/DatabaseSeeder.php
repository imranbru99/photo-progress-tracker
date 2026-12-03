<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PhotoProgressTrackerRecord;
use App\Models\PhotoProgressTrackerParty;
use App\Models\PhotoProgressTrackerCash;
use App\Models\PhotoProgressTrackerCrew;
use App\Models\PhotoProgressTrackerSupply;
use App\Models\PhotoProgressTrackerDiary;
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
                'name' => 'Ridgeforge Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+35300000244',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@photo-progress-tracker.test'],
            [
                'name' => 'Elena Moreau Ridgeforge',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+353000002441',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@photo-progress-tracker.test'],
            [
                'name' => 'Jonas Costa Ridgeforge',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+353000002442',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Ridgeforge',
            'legal_name' => 'Ridgeforge Photo Progress Tracker',
            'tagline' => 'Photo Progress Tracker in Dublin',
            'brand_color' => '#0f766e',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Ireland',
            'city' => 'Dublin',
            'currency' => 'EUR',
            'address' => '344 Grafton Street, Dublin, Ireland',
            'timezone' => 'Europe/Dublin',
            'locale' => 'en_IE',
            'company_phone' => '+35300000244',
            'company_email' => 'hello@photo-progress-tracker.test',
            'whatsapp' => '35300000244',
            'service_area' => 'Dublin, Ireland',
            'tax_name' => 'VAT',
            'tax_rate' => '23',
            'invoice_prefix' => 'RIDG-0244',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                PhotoProgressTrackerRecord::query()->updateOrCreate(
            ['job_code' => 'Photo Progress Tracker record 1 · Elena Moreau Ridgeforge · Ridgeforge'],
            [
                'job_code' => 'Photo Progress Tracker record 1 · Elena Moreau Ridgeforge · Ridgeforge',
                'site_name' => 'Elena Moreau Ridgeforge',
                'percent_done' => 66,
                'money_amount' => 4676.00,
                'tax_amount' => 4676.00,
                'balance_due' => 4676.00
            ]
        );
        PhotoProgressTrackerRecord::query()->updateOrCreate(
            ['job_code' => 'Photo Progress Tracker record 2 · Jonas Costa Ridgeforge · Ridgeforge'],
            [
                'job_code' => 'Photo Progress Tracker record 2 · Jonas Costa Ridgeforge · Ridgeforge',
                'site_name' => 'Jonas Costa Ridgeforge',
                'percent_done' => 71,
                'money_amount' => 4700.00,
                'tax_amount' => 4700.00,
                'balance_due' => 4700.00
            ]
        );
        PhotoProgressTrackerRecord::query()->updateOrCreate(
            ['job_code' => 'Photo Progress Tracker record 3 · Ines Moreau Ridgeforge · Ridgeforge'],
            [
                'job_code' => 'Photo Progress Tracker record 3 · Ines Moreau Ridgeforge · Ridgeforge',
                'site_name' => 'Ines Moreau Ridgeforge',
                'percent_done' => 76,
                'money_amount' => 4724.00,
                'tax_amount' => 4724.00,
                'balance_due' => 4724.00
            ]
        );
        PhotoProgressTrackerRecord::query()->updateOrCreate(
            ['job_code' => 'Photo Progress Tracker record 4 · Hugo Costa Ridgeforge · Ridgeforge'],
            [
                'job_code' => 'Photo Progress Tracker record 4 · Hugo Costa Ridgeforge · Ridgeforge',
                'site_name' => 'Hugo Costa Ridgeforge',
                'percent_done' => 81,
                'money_amount' => 4748.00,
                'tax_amount' => 4748.00,
                'balance_due' => 4748.00
            ]
        );
        PhotoProgressTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Photo Progress Tracker party 1 · Greta Moreau Ridgeforge · Ridgeforge'],
            [
                'account_name' => 'Photo Progress Tracker party 1 · Greta Moreau Ridgeforge · Ridgeforge',
                'contact_name' => 'Greta Moreau Ridgeforge',
                'city_name' => 'Greta Moreau Ridgeforge',
                'window_end' => '2026-12-02 08:15:00',
                'condition_note' => 'Photo Progress Tracker party 1 · Greta Moreau Ridgeforge · Ridgeforge is a construction row for Ridgeforge in Dublin, Ireland. The amount on this row is 4687.00 EUR. It belongs on the Accounts · Photo Progress Tracker book and is not reused by another application.',
                'renewal_on' => '2026-12-02'
            ]
        );
        PhotoProgressTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Photo Progress Tracker party 2 · Luca Costa Ridgeforge · Ridgeforge'],
            [
                'account_name' => 'Photo Progress Tracker party 2 · Luca Costa Ridgeforge · Ridgeforge',
                'contact_name' => 'Luca Costa Ridgeforge',
                'city_name' => 'Luca Costa Ridgeforge',
                'window_end' => '2026-12-03 09:15:00',
                'condition_note' => 'Photo Progress Tracker party 2 · Luca Costa Ridgeforge · Ridgeforge is a construction row for Ridgeforge in Dublin, Ireland. The amount on this row is 4711.00 EUR. It belongs on the Accounts · Photo Progress Tracker book and is not reused by another application.',
                'renewal_on' => '2026-12-03'
            ]
        );
        PhotoProgressTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Photo Progress Tracker party 3 · Freya Moreau Ridgeforge · Ridgeforge'],
            [
                'account_name' => 'Photo Progress Tracker party 3 · Freya Moreau Ridgeforge · Ridgeforge',
                'contact_name' => 'Freya Moreau Ridgeforge',
                'city_name' => 'Freya Moreau Ridgeforge',
                'window_end' => '2026-12-04 10:15:00',
                'condition_note' => 'Photo Progress Tracker party 3 · Freya Moreau Ridgeforge · Ridgeforge is a construction row for Ridgeforge in Dublin, Ireland. The amount on this row is 4735.00 EUR. It belongs on the Accounts · Photo Progress Tracker book and is not reused by another application.',
                'renewal_on' => '2026-12-04'
            ]
        );
        PhotoProgressTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Photo Progress Tracker party 4 · Mateo Costa Ridgeforge · Ridgeforge'],
            [
                'account_name' => 'Photo Progress Tracker party 4 · Mateo Costa Ridgeforge · Ridgeforge',
                'contact_name' => 'Mateo Costa Ridgeforge',
                'city_name' => 'Mateo Costa Ridgeforge',
                'window_end' => '2026-12-05 11:15:00',
                'condition_note' => 'Photo Progress Tracker party 4 · Mateo Costa Ridgeforge · Ridgeforge is a construction row for Ridgeforge in Dublin, Ireland. The amount on this row is 4759.00 EUR. It belongs on the Accounts · Photo Progress Tracker book and is not reused by another application.',
                'renewal_on' => '2026-12-05'
            ]
        );
        PhotoProgressTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Photo Progress Tracker cash 1 · Clara Moreau Ridgeforge · Ridgeforge'],
            [
                'payer_name' => 'Photo Progress Tracker cash 1 · Clara Moreau Ridgeforge · Ridgeforge',
                'net_amount' => 4698.00,
                'paid_amount' => 4698.00,
                'reference_code' => 'Dublin Reference 1',
                'currency_code' => 'Dublin Currency 1',
                'money_note' => 'Photo Progress Tracker cash 1 · Clara Moreau Ridgeforge · Ridgeforge is a construction row for Ridgeforge in Dublin, Ireland. The amount on this row is 4698.00 EUR. It belongs on the Money · Ridgeforge book and is not reused by another application.'
            ]
        );
        PhotoProgressTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Photo Progress Tracker cash 2 · Soren Costa Ridgeforge · Ridgeforge'],
            [
                'payer_name' => 'Photo Progress Tracker cash 2 · Soren Costa Ridgeforge · Ridgeforge',
                'net_amount' => 4722.00,
                'paid_amount' => 4722.00,
                'reference_code' => 'Dublin Reference 2',
                'currency_code' => 'Dublin Currency 2',
                'money_note' => 'Photo Progress Tracker cash 2 · Soren Costa Ridgeforge · Ridgeforge is a construction row for Ridgeforge in Dublin, Ireland. The amount on this row is 4722.00 EUR. It belongs on the Money · Ridgeforge book and is not reused by another application.'
            ]
        );
        PhotoProgressTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Photo Progress Tracker cash 3 · Petra Moreau Ridgeforge · Ridgeforge'],
            [
                'payer_name' => 'Photo Progress Tracker cash 3 · Petra Moreau Ridgeforge · Ridgeforge',
                'net_amount' => 4746.00,
                'paid_amount' => 4746.00,
                'reference_code' => 'Dublin Reference 3',
                'currency_code' => 'Dublin Currency 3',
                'money_note' => 'Photo Progress Tracker cash 3 · Petra Moreau Ridgeforge · Ridgeforge is a construction row for Ridgeforge in Dublin, Ireland. The amount on this row is 4746.00 EUR. It belongs on the Money · Ridgeforge book and is not reused by another application.'
            ]
        );
        PhotoProgressTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Photo Progress Tracker cash 4 · Nolan Costa Ridgeforge · Ridgeforge'],
            [
                'payer_name' => 'Photo Progress Tracker cash 4 · Nolan Costa Ridgeforge · Ridgeforge',
                'net_amount' => 4770.00,
                'paid_amount' => 4770.00,
                'reference_code' => 'Dublin Reference 4',
                'currency_code' => 'Dublin Currency 4',
                'money_note' => 'Photo Progress Tracker cash 4 · Nolan Costa Ridgeforge · Ridgeforge is a construction row for Ridgeforge in Dublin, Ireland. The amount on this row is 4770.00 EUR. It belongs on the Money · Ridgeforge book and is not reused by another application.'
            ]
        );
        PhotoProgressTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Photo Progress Tracker crew 1 · Elena Moreau Ridgeforge · Ridgeforge'],
            [
                'role_title' => 'Photo Progress Tracker crew 1 · Elena Moreau Ridgeforge · Ridgeforge',
                'phone_no' => 'Dublin Phone 1',
                'skill_name' => 'Elena Moreau Ridgeforge',
                'badge_code' => 'Dublin Badge 1',
                'crew_note' => 'Photo Progress Tracker crew 1 · Elena Moreau Ridgeforge · Ridgeforge is a construction row for Ridgeforge in Dublin, Ireland. The amount on this row is 4709.00 EUR. It belongs on the Crew · Dublin book and is not reused by another application.',
                'emergency_name' => 'Elena Moreau Ridgeforge'
            ]
        );
        PhotoProgressTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Photo Progress Tracker crew 2 · Jonas Costa Ridgeforge · Ridgeforge'],
            [
                'role_title' => 'Photo Progress Tracker crew 2 · Jonas Costa Ridgeforge · Ridgeforge',
                'phone_no' => 'Dublin Phone 2',
                'skill_name' => 'Jonas Costa Ridgeforge',
                'badge_code' => 'Dublin Badge 2',
                'crew_note' => 'Photo Progress Tracker crew 2 · Jonas Costa Ridgeforge · Ridgeforge is a construction row for Ridgeforge in Dublin, Ireland. The amount on this row is 4733.00 EUR. It belongs on the Crew · Dublin book and is not reused by another application.',
                'emergency_name' => 'Jonas Costa Ridgeforge'
            ]
        );
        PhotoProgressTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Photo Progress Tracker crew 3 · Ines Moreau Ridgeforge · Ridgeforge'],
            [
                'role_title' => 'Photo Progress Tracker crew 3 · Ines Moreau Ridgeforge · Ridgeforge',
                'phone_no' => 'Dublin Phone 3',
                'skill_name' => 'Ines Moreau Ridgeforge',
                'badge_code' => 'Dublin Badge 3',
                'crew_note' => 'Photo Progress Tracker crew 3 · Ines Moreau Ridgeforge · Ridgeforge is a construction row for Ridgeforge in Dublin, Ireland. The amount on this row is 4757.00 EUR. It belongs on the Crew · Dublin book and is not reused by another application.',
                'emergency_name' => 'Ines Moreau Ridgeforge'
            ]
        );
        PhotoProgressTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Photo Progress Tracker crew 4 · Hugo Costa Ridgeforge · Ridgeforge'],
            [
                'role_title' => 'Photo Progress Tracker crew 4 · Hugo Costa Ridgeforge · Ridgeforge',
                'phone_no' => 'Dublin Phone 4',
                'skill_name' => 'Hugo Costa Ridgeforge',
                'badge_code' => 'Dublin Badge 4',
                'crew_note' => 'Photo Progress Tracker crew 4 · Hugo Costa Ridgeforge · Ridgeforge is a construction row for Ridgeforge in Dublin, Ireland. The amount on this row is 4781.00 EUR. It belongs on the Crew · Dublin book and is not reused by another application.',
                'emergency_name' => 'Hugo Costa Ridgeforge'
            ]
        );
        PhotoProgressTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Photo Progress Tracker supply 1 · Greta Moreau Ridgeforge · Ridgeforge'],
            [
                'item_name' => 'Photo Progress Tracker supply 1 · Greta Moreau Ridgeforge · Ridgeforge',
                'lead_days' => 66,
                'preferred' => true,
                'min_order' => 66,
                'quality_ok' => true,
                'tax_number' => 'Dublin Tax number 1'
            ]
        );
        PhotoProgressTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Photo Progress Tracker supply 2 · Luca Costa Ridgeforge · Ridgeforge'],
            [
                'item_name' => 'Photo Progress Tracker supply 2 · Luca Costa Ridgeforge · Ridgeforge',
                'lead_days' => 71,
                'preferred' => false,
                'min_order' => 71,
                'quality_ok' => false,
                'tax_number' => 'Dublin Tax number 2'
            ]
        );
        PhotoProgressTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Photo Progress Tracker supply 3 · Freya Moreau Ridgeforge · Ridgeforge'],
            [
                'item_name' => 'Photo Progress Tracker supply 3 · Freya Moreau Ridgeforge · Ridgeforge',
                'lead_days' => 76,
                'preferred' => true,
                'min_order' => 76,
                'quality_ok' => true,
                'tax_number' => 'Dublin Tax number 3'
            ]
        );
        PhotoProgressTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Photo Progress Tracker supply 4 · Mateo Costa Ridgeforge · Ridgeforge'],
            [
                'item_name' => 'Photo Progress Tracker supply 4 · Mateo Costa Ridgeforge · Ridgeforge',
                'lead_days' => 81,
                'preferred' => false,
                'min_order' => 81,
                'quality_ok' => false,
                'tax_number' => 'Dublin Tax number 4'
            ]
        );
        PhotoProgressTrackerDiary::query()->updateOrCreate(
            ['witness_name' => 'Photo Progress Tracker diary 1 · Clara Moreau Ridgeforge · Ridgeforge'],
            [
                'witness_name' => 'Photo Progress Tracker diary 1 · Clara Moreau Ridgeforge · Ridgeforge',
                'public_flag' => true,
                'next_step' => 'Dublin Next step 1',
                'happened_on' => '2026-12-02',
                'closed_flag' => true,
                'entry_body' => 'Photo Progress Tracker diary 1 · Clara Moreau Ridgeforge · Ridgeforge is a construction row for Ridgeforge in Dublin, Ireland. The amount on this row is 4731.00 EUR. It belongs on the Diary · Ridgeforge book and is not reused by another application.'
            ]
        );
        PhotoProgressTrackerDiary::query()->updateOrCreate(
            ['witness_name' => 'Photo Progress Tracker diary 2 · Soren Costa Ridgeforge · Ridgeforge'],
            [
                'witness_name' => 'Photo Progress Tracker diary 2 · Soren Costa Ridgeforge · Ridgeforge',
                'public_flag' => false,
                'next_step' => 'Dublin Next step 2',
                'happened_on' => '2026-12-03',
                'closed_flag' => false,
                'entry_body' => 'Photo Progress Tracker diary 2 · Soren Costa Ridgeforge · Ridgeforge is a construction row for Ridgeforge in Dublin, Ireland. The amount on this row is 4755.00 EUR. It belongs on the Diary · Ridgeforge book and is not reused by another application.'
            ]
        );
        PhotoProgressTrackerDiary::query()->updateOrCreate(
            ['witness_name' => 'Photo Progress Tracker diary 3 · Petra Moreau Ridgeforge · Ridgeforge'],
            [
                'witness_name' => 'Photo Progress Tracker diary 3 · Petra Moreau Ridgeforge · Ridgeforge',
                'public_flag' => true,
                'next_step' => 'Dublin Next step 3',
                'happened_on' => '2026-12-04',
                'closed_flag' => true,
                'entry_body' => 'Photo Progress Tracker diary 3 · Petra Moreau Ridgeforge · Ridgeforge is a construction row for Ridgeforge in Dublin, Ireland. The amount on this row is 4779.00 EUR. It belongs on the Diary · Ridgeforge book and is not reused by another application.'
            ]
        );
        PhotoProgressTrackerDiary::query()->updateOrCreate(
            ['witness_name' => 'Photo Progress Tracker diary 4 · Nolan Costa Ridgeforge · Ridgeforge'],
            [
                'witness_name' => 'Photo Progress Tracker diary 4 · Nolan Costa Ridgeforge · Ridgeforge',
                'public_flag' => false,
                'next_step' => 'Dublin Next step 4',
                'happened_on' => '2026-12-05',
                'closed_flag' => false,
                'entry_body' => 'Photo Progress Tracker diary 4 · Nolan Costa Ridgeforge · Ridgeforge is a construction row for Ridgeforge in Dublin, Ireland. The amount on this row is 4803.00 EUR. It belongs on the Diary · Ridgeforge book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'photo-progress-tracker-open'],
            [
                'title' => 'How Ridgeforge opens Photo Progress Tracker',
                'excerpt' => 'Photo Progress Tracker at Ridgeforge is how a Dublin site opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Ridgeforge in Dublin runs Photo Progress Tracker from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'photo-progress-tracker-monday'],
            [
                'title' => 'Photo Progress Tracker Monday checklist',
                'category' => 'construction',
                'body' => 'Open Photo Progress Tracker, then Money · Ridgeforge, then Diary · Ridgeforge. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
