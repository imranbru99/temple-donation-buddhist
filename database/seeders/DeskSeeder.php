<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\DanaGift::query()->updateOrCreate(
            ['donor_name' => 'Donor 1'],
            [
                'donor_name' => 'Donor 1',
                'given_on' => '2026-12-02',
                'amount' => 18.50,
                'purpose' => 'Purpose 1',
                'center_name' => 'Center 1',
                'receipt' => true,
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\DanaGift::query()->updateOrCreate(
            ['donor_name' => 'Donor 2'],
            [
                'donor_name' => 'Donor 2',
                'given_on' => '2026-12-03',
                'amount' => 36.50,
                'purpose' => 'Purpose 2',
                'center_name' => 'Center 2',
                'receipt' => false,
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\DanaGift::query()->updateOrCreate(
            ['donor_name' => 'Donor 3'],
            [
                'donor_name' => 'Donor 3',
                'given_on' => '2026-12-04',
                'amount' => 54.50,
                'purpose' => 'Purpose 3',
                'center_name' => 'Center 3',
                'receipt' => true,
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'sitter',
                'place_name' => 'Danaalms Center',
                'reach' => 'desk1@temple-donation-buddhist.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'teacher',
                'place_name' => 'Danaalms Center',
                'reach' => 'desk2@temple-donation-buddhist.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'novice',
                'place_name' => 'Danaalms Center',
                'reach' => 'desk3@temple-donation-buddhist.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
    }
}
