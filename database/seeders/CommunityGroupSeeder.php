<?php

namespace Database\Seeders;

use App\Models\CommunityGroup;
use Illuminate\Database\Seeder;

class CommunityGroupSeeder extends Seeder
{
    public function run(): void
    {
        CommunityGroup::firstOrCreate(
            ['groupName' => 'Johor ASD Parent Support Circle'],
            [
                'groupDescription' => 'Connect with parents and caregivers to share autism screening experiences and support.',
                'category' => 'Diagnosis Support',
            ]
        );

        CommunityGroup::firstOrCreate(
            ['groupName' => 'Sensory-Friendly Activities KL'],
            [
                'groupDescription' => 'Share sensory-friendly activities and practical tips for daily routines.',
                'category' => 'Sensory Tips',
            ]
        );

        CommunityGroup::firstOrCreate(
            ['groupName' => 'Early Intervention Network MY'],
            [
                'groupDescription' => 'Discuss early intervention programmes, special education and learning resources.',
                'category' => 'School & Edu',
            ]
        );

        CommunityGroup::firstOrCreate(
            ['groupName' => 'Weekend Meetup: Playdates & Parks'],
            [
                'groupDescription' => 'Connect with local families through playdates and community activities.',
                'category' => 'Local Meetups',
            ]
        );
    }
}
