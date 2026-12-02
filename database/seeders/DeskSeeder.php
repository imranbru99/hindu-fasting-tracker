<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\VratDay::query()->updateOrCreate(
            ['vrat_name' => 'Vrat 1'],
            [
                'vrat_name' => 'Vrat 1',
                'kept_on' => '2026-12-02',
                'allowed_food' => 'Allowed food 1',
                'kept' => true,
                'until_hour' => 'Until 1',
                'vrata_type' => 'ekadashi',
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\VratDay::query()->updateOrCreate(
            ['vrat_name' => 'Vrat 2'],
            [
                'vrat_name' => 'Vrat 2',
                'kept_on' => '2026-12-03',
                'allowed_food' => 'Allowed food 2',
                'kept' => false,
                'until_hour' => 'Until 2',
                'vrata_type' => 'pradosh',
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\VratDay::query()->updateOrCreate(
            ['vrat_name' => 'Vrat 3'],
            [
                'vrat_name' => 'Vrat 3',
                'kept_on' => '2026-12-04',
                'allowed_food' => 'Allowed food 3',
                'kept' => true,
                'until_hour' => 'Until 3',
                'vrata_type' => 'navratri',
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'family',
                'place_name' => 'Vratlog Temple',
                'reach' => 'desk1@hindu-fasting-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'priest',
                'place_name' => 'Vratlog Temple',
                'reach' => 'desk2@hindu-fasting-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'volunteer',
                'place_name' => 'Vratlog Temple',
                'reach' => 'desk3@hindu-fasting-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
    }
}
