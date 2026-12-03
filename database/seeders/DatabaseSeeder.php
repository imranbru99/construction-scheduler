<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ConstructionSchedulerRecord;
use App\Models\ConstructionSchedulerParty;
use App\Models\ConstructionSchedulerCash;
use App\Models\ConstructionSchedulerCrew;
use App\Models\ConstructionSchedulerSupply;
use App\Models\ConstructionSchedulerDiary;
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
                'name' => 'Kindredforge Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6600000226',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@construction-scheduler.test'],
            [
                'name' => 'Hana Suzuki Kindredforge',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+66000002261',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@construction-scheduler.test'],
            [
                'name' => 'Kenji Sato Kindredforge',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+66000002262',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Kindredforge',
            'legal_name' => 'Kindredforge Construction Scheduler',
            'tagline' => 'Construction Scheduler in Bangkok',
            'brand_color' => '#0e7490',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Thailand',
            'city' => 'Bangkok',
            'currency' => 'THB',
            'address' => '326 Sukhumvit, Bangkok, Thailand',
            'timezone' => 'Asia/Bangkok',
            'locale' => 'th_TH',
            'company_phone' => '+6600000226',
            'company_email' => 'hello@construction-scheduler.test',
            'whatsapp' => '6600000226',
            'service_area' => 'Bangkok, Thailand',
            'tax_name' => 'VAT',
            'tax_rate' => '7',
            'invoice_prefix' => 'KIND-0226',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ConstructionSchedulerRecord::query()->updateOrCreate(
            ['job_code' => 'Construction Scheduler record 1 · Hana Suzuki Kindredforge · Kindredforge'],
            [
                'job_code' => 'Construction Scheduler record 1 · Hana Suzuki Kindredforge · Kindredforge',
                'site_name' => 'Hana Suzuki Kindredforge',
                'percent_done' => 48,
                'priority_band' => 'low',
                'window_start' => '2026-12-11 08:15:00',
                'tax_amount' => 4334.00
            ]
        );
        ConstructionSchedulerRecord::query()->updateOrCreate(
            ['job_code' => 'Construction Scheduler record 2 · Kenji Sato Kindredforge · Kindredforge'],
            [
                'job_code' => 'Construction Scheduler record 2 · Kenji Sato Kindredforge · Kindredforge',
                'site_name' => 'Kenji Sato Kindredforge',
                'percent_done' => 53,
                'priority_band' => 'normal',
                'window_start' => '2026-12-12 09:15:00',
                'tax_amount' => 4358.00
            ]
        );
        ConstructionSchedulerRecord::query()->updateOrCreate(
            ['job_code' => 'Construction Scheduler record 3 · Mei Suzuki Kindredforge · Kindredforge'],
            [
                'job_code' => 'Construction Scheduler record 3 · Mei Suzuki Kindredforge · Kindredforge',
                'site_name' => 'Mei Suzuki Kindredforge',
                'percent_done' => 58,
                'priority_band' => 'high',
                'window_start' => '2026-12-13 10:15:00',
                'tax_amount' => 4382.00
            ]
        );
        ConstructionSchedulerRecord::query()->updateOrCreate(
            ['job_code' => 'Construction Scheduler record 4 · Sora Sato Kindredforge · Kindredforge'],
            [
                'job_code' => 'Construction Scheduler record 4 · Sora Sato Kindredforge · Kindredforge',
                'site_name' => 'Sora Sato Kindredforge',
                'percent_done' => 63,
                'priority_band' => 'urgent',
                'window_start' => '2026-12-14 11:15:00',
                'tax_amount' => 4406.00
            ]
        );
        ConstructionSchedulerParty::query()->updateOrCreate(
            ['account_name' => 'Construction Scheduler party 1 · Minh Suzuki Kindredforge · Kindredforge'],
            [
                'account_name' => 'Construction Scheduler party 1 · Minh Suzuki Kindredforge · Kindredforge',
                'contact_name' => 'Minh Suzuki Kindredforge',
                'city_name' => 'Minh Suzuki Kindredforge',
                'channel_name' => 'Minh Suzuki Kindredforge',
                'condition_note' => 'Construction Scheduler party 1 · Minh Suzuki Kindredforge · Kindredforge is a construction row for Kindredforge in Bangkok, Thailand. The amount on this row is 4345.00 THB. It belongs on the Accounts · Construction Scheduler book and is not reused by another application.',
                'sequence_no' => 48
            ]
        );
        ConstructionSchedulerParty::query()->updateOrCreate(
            ['account_name' => 'Construction Scheduler party 2 · Aya Sato Kindredforge · Kindredforge'],
            [
                'account_name' => 'Construction Scheduler party 2 · Aya Sato Kindredforge · Kindredforge',
                'contact_name' => 'Aya Sato Kindredforge',
                'city_name' => 'Aya Sato Kindredforge',
                'channel_name' => 'Aya Sato Kindredforge',
                'condition_note' => 'Construction Scheduler party 2 · Aya Sato Kindredforge · Kindredforge is a construction row for Kindredforge in Bangkok, Thailand. The amount on this row is 4369.00 THB. It belongs on the Accounts · Construction Scheduler book and is not reused by another application.',
                'sequence_no' => 53
            ]
        );
        ConstructionSchedulerParty::query()->updateOrCreate(
            ['account_name' => 'Construction Scheduler party 3 · Wei Suzuki Kindredforge · Kindredforge'],
            [
                'account_name' => 'Construction Scheduler party 3 · Wei Suzuki Kindredforge · Kindredforge',
                'contact_name' => 'Wei Suzuki Kindredforge',
                'city_name' => 'Wei Suzuki Kindredforge',
                'channel_name' => 'Wei Suzuki Kindredforge',
                'condition_note' => 'Construction Scheduler party 3 · Wei Suzuki Kindredforge · Kindredforge is a construction row for Kindredforge in Bangkok, Thailand. The amount on this row is 4393.00 THB. It belongs on the Accounts · Construction Scheduler book and is not reused by another application.',
                'sequence_no' => 58
            ]
        );
        ConstructionSchedulerParty::query()->updateOrCreate(
            ['account_name' => 'Construction Scheduler party 4 · Haruto Sato Kindredforge · Kindredforge'],
            [
                'account_name' => 'Construction Scheduler party 4 · Haruto Sato Kindredforge · Kindredforge',
                'contact_name' => 'Haruto Sato Kindredforge',
                'city_name' => 'Haruto Sato Kindredforge',
                'channel_name' => 'Haruto Sato Kindredforge',
                'condition_note' => 'Construction Scheduler party 4 · Haruto Sato Kindredforge · Kindredforge is a construction row for Kindredforge in Bangkok, Thailand. The amount on this row is 4417.00 THB. It belongs on the Accounts · Construction Scheduler book and is not reused by another application.',
                'sequence_no' => 63
            ]
        );
        ConstructionSchedulerCash::query()->updateOrCreate(
            ['payer_name' => 'Construction Scheduler cash 1 · Linh Suzuki Kindredforge · Kindredforge'],
            [
                'payer_name' => 'Construction Scheduler cash 1 · Linh Suzuki Kindredforge · Kindredforge',
                'due_on' => '2026-12-11',
                'method_name' => 'cash',
                'money_state' => 'draft',
                'reference_code' => 'Bangkok Reference 1',
                'chase_on' => '2026-12-11'
            ]
        );
        ConstructionSchedulerCash::query()->updateOrCreate(
            ['payer_name' => 'Construction Scheduler cash 2 · Jiwoo Sato Kindredforge · Kindredforge'],
            [
                'payer_name' => 'Construction Scheduler cash 2 · Jiwoo Sato Kindredforge · Kindredforge',
                'due_on' => '2026-12-12',
                'method_name' => 'card',
                'money_state' => 'sent',
                'reference_code' => 'Bangkok Reference 2',
                'chase_on' => '2026-12-12'
            ]
        );
        ConstructionSchedulerCash::query()->updateOrCreate(
            ['payer_name' => 'Construction Scheduler cash 3 · An Suzuki Kindredforge · Kindredforge'],
            [
                'payer_name' => 'Construction Scheduler cash 3 · An Suzuki Kindredforge · Kindredforge',
                'due_on' => '2026-12-13',
                'method_name' => 'transfer',
                'money_state' => 'partial',
                'reference_code' => 'Bangkok Reference 3',
                'chase_on' => '2026-12-13'
            ]
        );
        ConstructionSchedulerCash::query()->updateOrCreate(
            ['payer_name' => 'Construction Scheduler cash 4 · Riku Sato Kindredforge · Kindredforge'],
            [
                'payer_name' => 'Construction Scheduler cash 4 · Riku Sato Kindredforge · Kindredforge',
                'due_on' => '2026-12-14',
                'method_name' => 'credit',
                'money_state' => 'paid',
                'reference_code' => 'Bangkok Reference 4',
                'chase_on' => '2026-12-14'
            ]
        );
        ConstructionSchedulerCrew::query()->updateOrCreate(
            ['role_title' => 'Construction Scheduler crew 1 · Hana Suzuki Kindredforge · Kindredforge'],
            [
                'role_title' => 'Construction Scheduler crew 1 · Hana Suzuki Kindredforge · Kindredforge',
                'phone_no' => 'Bangkok Phone 1',
                'hired_on' => '2026-12-11',
                'hours_week' => 48,
                'active_crew' => true,
                'crew_note' => 'Construction Scheduler crew 1 · Hana Suzuki Kindredforge · Kindredforge is a construction row for Kindredforge in Bangkok, Thailand. The amount on this row is 4367.00 THB. It belongs on the Crew · Bangkok book and is not reused by another application.'
            ]
        );
        ConstructionSchedulerCrew::query()->updateOrCreate(
            ['role_title' => 'Construction Scheduler crew 2 · Kenji Sato Kindredforge · Kindredforge'],
            [
                'role_title' => 'Construction Scheduler crew 2 · Kenji Sato Kindredforge · Kindredforge',
                'phone_no' => 'Bangkok Phone 2',
                'hired_on' => '2026-12-12',
                'hours_week' => 53,
                'active_crew' => false,
                'crew_note' => 'Construction Scheduler crew 2 · Kenji Sato Kindredforge · Kindredforge is a construction row for Kindredforge in Bangkok, Thailand. The amount on this row is 4391.00 THB. It belongs on the Crew · Bangkok book and is not reused by another application.'
            ]
        );
        ConstructionSchedulerCrew::query()->updateOrCreate(
            ['role_title' => 'Construction Scheduler crew 3 · Mei Suzuki Kindredforge · Kindredforge'],
            [
                'role_title' => 'Construction Scheduler crew 3 · Mei Suzuki Kindredforge · Kindredforge',
                'phone_no' => 'Bangkok Phone 3',
                'hired_on' => '2026-12-13',
                'hours_week' => 58,
                'active_crew' => true,
                'crew_note' => 'Construction Scheduler crew 3 · Mei Suzuki Kindredforge · Kindredforge is a construction row for Kindredforge in Bangkok, Thailand. The amount on this row is 4415.00 THB. It belongs on the Crew · Bangkok book and is not reused by another application.'
            ]
        );
        ConstructionSchedulerCrew::query()->updateOrCreate(
            ['role_title' => 'Construction Scheduler crew 4 · Sora Sato Kindredforge · Kindredforge'],
            [
                'role_title' => 'Construction Scheduler crew 4 · Sora Sato Kindredforge · Kindredforge',
                'phone_no' => 'Bangkok Phone 4',
                'hired_on' => '2026-12-14',
                'hours_week' => 63,
                'active_crew' => false,
                'crew_note' => 'Construction Scheduler crew 4 · Sora Sato Kindredforge · Kindredforge is a construction row for Kindredforge in Bangkok, Thailand. The amount on this row is 4439.00 THB. It belongs on the Crew · Bangkok book and is not reused by another application.'
            ]
        );
        ConstructionSchedulerSupply::query()->updateOrCreate(
            ['item_name' => 'Construction Scheduler supply 1 · Minh Suzuki Kindredforge · Kindredforge'],
            [
                'item_name' => 'Construction Scheduler supply 1 · Minh Suzuki Kindredforge · Kindredforge',
                'last_cost' => 4378.00,
                'next_delivery' => '2026-12-11',
                'preferred' => true,
                'contract_until' => '2026-12-11',
                'tax_number' => 'Bangkok Tax number 1'
            ]
        );
        ConstructionSchedulerSupply::query()->updateOrCreate(
            ['item_name' => 'Construction Scheduler supply 2 · Aya Sato Kindredforge · Kindredforge'],
            [
                'item_name' => 'Construction Scheduler supply 2 · Aya Sato Kindredforge · Kindredforge',
                'last_cost' => 4402.00,
                'next_delivery' => '2026-12-12',
                'preferred' => false,
                'contract_until' => '2026-12-12',
                'tax_number' => 'Bangkok Tax number 2'
            ]
        );
        ConstructionSchedulerSupply::query()->updateOrCreate(
            ['item_name' => 'Construction Scheduler supply 3 · Wei Suzuki Kindredforge · Kindredforge'],
            [
                'item_name' => 'Construction Scheduler supply 3 · Wei Suzuki Kindredforge · Kindredforge',
                'last_cost' => 4426.00,
                'next_delivery' => '2026-12-13',
                'preferred' => true,
                'contract_until' => '2026-12-13',
                'tax_number' => 'Bangkok Tax number 3'
            ]
        );
        ConstructionSchedulerSupply::query()->updateOrCreate(
            ['item_name' => 'Construction Scheduler supply 4 · Haruto Sato Kindredforge · Kindredforge'],
            [
                'item_name' => 'Construction Scheduler supply 4 · Haruto Sato Kindredforge · Kindredforge',
                'last_cost' => 4450.00,
                'next_delivery' => '2026-12-14',
                'preferred' => false,
                'contract_until' => '2026-12-14',
                'tax_number' => 'Bangkok Tax number 4'
            ]
        );
        ConstructionSchedulerDiary::query()->updateOrCreate(
            ['location_name' => 'Construction Scheduler diary 1 · Linh Suzuki Kindredforge · Kindredforge'],
            [
                'location_name' => 'Construction Scheduler diary 1 · Linh Suzuki Kindredforge · Kindredforge',
                'severity' => 'info',
                'witness_name' => 'Linh Suzuki Kindredforge',
                'minutes_spent' => 48,
                'next_step' => 'Bangkok Next step 1',
                'happened_on' => '2026-12-11'
            ]
        );
        ConstructionSchedulerDiary::query()->updateOrCreate(
            ['location_name' => 'Construction Scheduler diary 2 · Jiwoo Sato Kindredforge · Kindredforge'],
            [
                'location_name' => 'Construction Scheduler diary 2 · Jiwoo Sato Kindredforge · Kindredforge',
                'severity' => 'watch',
                'witness_name' => 'Jiwoo Sato Kindredforge',
                'minutes_spent' => 53,
                'next_step' => 'Bangkok Next step 2',
                'happened_on' => '2026-12-12'
            ]
        );
        ConstructionSchedulerDiary::query()->updateOrCreate(
            ['location_name' => 'Construction Scheduler diary 3 · An Suzuki Kindredforge · Kindredforge'],
            [
                'location_name' => 'Construction Scheduler diary 3 · An Suzuki Kindredforge · Kindredforge',
                'severity' => 'act',
                'witness_name' => 'An Suzuki Kindredforge',
                'minutes_spent' => 58,
                'next_step' => 'Bangkok Next step 3',
                'happened_on' => '2026-12-13'
            ]
        );
        ConstructionSchedulerDiary::query()->updateOrCreate(
            ['location_name' => 'Construction Scheduler diary 4 · Riku Sato Kindredforge · Kindredforge'],
            [
                'location_name' => 'Construction Scheduler diary 4 · Riku Sato Kindredforge · Kindredforge',
                'severity' => 'stop',
                'witness_name' => 'Riku Sato Kindredforge',
                'minutes_spent' => 63,
                'next_step' => 'Bangkok Next step 4',
                'happened_on' => '2026-12-14'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'construction-scheduler-open'],
            [
                'title' => 'How Kindredforge opens Construction Scheduler',
                'excerpt' => 'In Bangkok, Kindredforge runs Construction Scheduler as the daily book of the site, from the first quote to the paid invoice.',
                'body' => 'Kindredforge in Bangkok runs Construction Scheduler from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'construction-scheduler-monday'],
            [
                'title' => 'Construction Scheduler Monday checklist',
                'category' => 'construction',
                'body' => 'Open Construction Scheduler, then Money · Kindredforge, then Diary · Kindredforge. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
