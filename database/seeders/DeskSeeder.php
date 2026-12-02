<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\RamadanDay::query()->updateOrCreate(
            ['day_label' => 'Day 1'],
            [
                'day_label' => 'Day 1',
                'fast_on' => '2026-12-02',
                'suhur_time' => 'Suhur 1',
                'iftar_time' => 'Iftar 1',
                'kept' => true,
                'qada' => true,
                'family_note' => 'Notes for household note on record 1.'
            ]
        );
        \App\Models\RamadanDay::query()->updateOrCreate(
            ['day_label' => 'Day 2'],
            [
                'day_label' => 'Day 2',
                'fast_on' => '2026-12-03',
                'suhur_time' => 'Suhur 2',
                'iftar_time' => 'Iftar 2',
                'kept' => false,
                'qada' => false,
                'family_note' => 'Notes for household note on record 2.'
            ]
        );
        \App\Models\RamadanDay::query()->updateOrCreate(
            ['day_label' => 'Day 3'],
            [
                'day_label' => 'Day 3',
                'fast_on' => '2026-12-04',
                'suhur_time' => 'Suhur 3',
                'iftar_time' => 'Iftar 3',
                'kept' => true,
                'qada' => true,
                'family_note' => 'Notes for household note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'household',
                'place_name' => 'Suhurlog Masjid',
                'reach' => 'desk1@ramadan-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'imam',
                'place_name' => 'Suhurlog Masjid',
                'reach' => 'desk2@ramadan-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'teacher',
                'place_name' => 'Suhurlog Masjid',
                'reach' => 'desk3@ramadan-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
    }
}
