<?php

namespace Database\Seeders;

use App\Models\SpecialEducationCentre;
use App\Models\User;
use Illuminate\Database\Seeder;

class SpecialEducationCentreSeeder extends Seeder
{
    public function run(): void
    {
        $ngo = User::where('user_role', 'ngo')->first();

        if (! $ngo) {
            $this->command->warn('No NGO account found. Centre seeding skipped.');

            return;
        }

        SpecialEducationCentre::firstOrCreate(
            ['centreName' => 'Learning Centre'],
            [
                'centreAddress' => 'Skudai, Johor',
                'contactNumber' => '070000001',
                'emailAddress' => 'learning@example.com',
                'centreType' => 'Private',
                'services' => 'Early Intervention Programme, Speech Therapy, Occupational Therapy',
                'ngoID' => $ngo->id,
            ]
        );

        SpecialEducationCentre::firstOrCreate(
            ['centreName' => 'Child Development Centre'],
            [
                'centreAddress' => 'Kuala Terengganu, Terengganu',
                'contactNumber' => '090000003',
                'emailAddress' => 'development@example.com',
                'centreType' => 'Public',
                'services' => 'Behavioural Support, Speech Therapy, Learning Support',
                'ngoID' => $ngo->id,
            ]
        );
    }
}
