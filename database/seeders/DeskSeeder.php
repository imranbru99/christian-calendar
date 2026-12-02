<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\FeastDay::query()->updateOrCreate(
            ['feast_name' => 'Feast 1'],
            [
                'feast_name' => 'Feast 1',
                'falls_on' => '2026-12-02',
                'rank_name' => 'solemnity',
                'color_name' => 'violet',
                'reading_ref' => 'Reading 1',
                'observed' => true,
                'notice' => 'Notes for parish notice on record 1.'
            ]
        );
        \App\Models\FeastDay::query()->updateOrCreate(
            ['feast_name' => 'Feast 2'],
            [
                'feast_name' => 'Feast 2',
                'falls_on' => '2026-12-03',
                'rank_name' => 'feast',
                'color_name' => 'white',
                'reading_ref' => 'Reading 2',
                'observed' => false,
                'notice' => 'Notes for parish notice on record 2.'
            ]
        );
        \App\Models\FeastDay::query()->updateOrCreate(
            ['feast_name' => 'Feast 3'],
            [
                'feast_name' => 'Feast 3',
                'falls_on' => '2026-12-04',
                'rank_name' => 'memorial',
                'color_name' => 'red',
                'reading_ref' => 'Reading 3',
                'observed' => true,
                'notice' => 'Notes for parish notice on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Feastday Ministry',
                'reach' => 'desk1@christian-calendar.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'deacon',
                'place_name' => 'Feastday Ministry',
                'reach' => 'desk2@christian-calendar.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'elder',
                'place_name' => 'Feastday Ministry',
                'reach' => 'desk3@christian-calendar.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
    }
}
