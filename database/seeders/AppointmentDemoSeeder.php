<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\AvailabilitySlot;
use App\Models\User;
use App\Services\AppointmentService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Demo data. Every account uses the password:  password
 * Run with:  php artisan db:seed --class=AppointmentDemoSeeder
 *
 *   NGO     ngo@technova.test      / ngo2@technova.test
 *   Parent  parent@technova.test   / parent2@technova.test
 */
class AppointmentDemoSeeder extends Seeder
{
    public function run(): void
    {
        // helper: demo users count as verified, since the team's User model implements MustVerifyEmail
        $verified = function (User $user): User {
            $user->forceFill(['email_verified_at' => now()])->save();
            return $user;
        };

        $ngo1 = $verified(User::updateOrCreate(['email' => 'ngo@technova.test'], [
            'name' => 'Dr. Aisyah Rahman',
            'password' => Hash::make('password'),
            'user_role' => 'ngo',
            'phone' => '012-3456789',
            'organization' => 'Excellent Synergy Resources',
            'specialization' => 'Child Development & Autism Screening',
            'bio' => 'Early childhood development specialist helping families with autism early screening and intervention planning.',
        ]));

        $ngo2 = $verified(User::updateOrCreate(['email' => 'ngo2@technova.test'], [
            'name' => 'Mr. Daniel Lim',
            'password' => Hash::make('password'),
            'user_role' => 'ngo',
            'phone' => '013-9876543',
            'organization' => 'Excellent Synergy Resources',
            'specialization' => 'Speech & Behaviour Therapy',
            'bio' => 'Speech and behaviour therapist supporting parents with follow-up consultations.',
        ]));

        $parent1 = $verified(User::updateOrCreate(['email' => 'parent@technova.test'], [
            'name' => 'Nurul Huda',
            'password' => Hash::make('password'),
            'user_role' => 'parent',
            'phone' => '011-2223344',
        ]));

        $parent2 = $verified(User::updateOrCreate(['email' => 'parent2@technova.test'], [
            'name' => 'Kumar Raj',
            'password' => Hash::make('password'),
            'user_role' => 'parent',
            'phone' => '017-5556677',
        ]));

        if ($parent1->children()->count() === 0) {
            $parent1->children()->create([
                'child_code'=> 'CH-DEMO-001',
                'child_name' => 'Adam Haikal',
                'date_of_birth' => Carbon::now()->subMonths(26)->toDateString(),
                'gender' => 'male',
                'notes' => 'Limited eye contact, not yet combining words.',
            ]);
            $parent1->children()->create([
                'child_code' => 'CH-DEMO-002',
                'child_name' => 'Aina Sofea',
                'date_of_birth' => Carbon::now()->subYears(4)->subMonths(2)->toDateString(),
                'gender' => 'female',
            ]);
        }

        if ($parent2->children()->count() === 0) {
            $parent2->children()->create([
                'child_code' => 'CH-DEMO-003',
                'child_name' => 'Arjun Kumar',
                'date_of_birth' => Carbon::now()->subMonths(20)->toDateString(),
                'gender' => 'male',
            ]);
        }

        // Open slots for the next 7 weekdays: 09:00-11:00 and 14:00-16:00, 30 minutes each.
        $day = Carbon::today()->addDay();
        $created = 0;
        while ($created < 7) {
            if (! $day->isWeekend()) {
                foreach ([$ngo1, $ngo2] as $ngo) {
                    foreach (['09:00', '09:30', '10:00', '10:30', '14:00', '14:30', '15:00', '15:30'] as $start) {
                        $startAt = Carbon::parse($day->toDateString() . ' ' . $start);

                        AvailabilitySlot::firstOrCreate(
                            [
                                'ngo_id' => $ngo->id,
                                'slot_date' => $day->toDateString(),
                                'start_time' => $startAt->format('H:i:s'),
                            ],
                            [
                                'end_time' => $startAt->copy()->addMinutes(30)->format('H:i:s'),
                                'mode' => $ngo->id === $ngo1->id ? 'in_person' : 'online',
                                'location' => $ngo->id === $ngo1->id ? 'Excellent Synergy Resources, Johor Bahru' : null,
                                'status' => AvailabilitySlot::STATUS_OPEN,
                            ]
                        );
                    }
                }
                $created++;
            }
            $day->addDay();
        }

        // Two sample appointments (only once).
        if (Appointment::count() === 0) {
            $service = app(AppointmentService::class);
            $adam = $parent1->children()->where('child_name', 'Adam Haikal')->first();

            $openSlots = AvailabilitySlot::open()->upcoming()->where('ngo_id', $ngo1->id)
                ->orderBy('slot_date')->orderBy('start_time')->get();

            if ($adam && $openSlots->count() >= 2) {
                $service->book($parent1, [
                    'slot_id' => $openSlots[0]->id,
                    'child_id' => $adam->id,
                    'type' => 'screening',
                    'reason' => 'Concerned about speech delay and limited eye contact.',
                ]);

                $confirmed = $service->book($parent1, [
                    'slot_id' => $openSlots->first(fn ($s) => $s->dateKey() !== $openSlots[0]->dateKey())->id,
                    'child_id' => $adam->id,
                    'type' => 'consultation',
                    'reason' => 'Discuss screening results.',
                ]);

                $service->confirm($confirmed, 'See you then. Please bring your child\'s health booklet.');
            }
        }
    }
}
