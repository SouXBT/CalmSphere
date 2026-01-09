<?php
namespace Database\Seeders;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
class AppointmentSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\Appointment::create([
            'user_id' => 1,
            'therapist_id' => 1, 
            'appointment_time' => now()->addHours(2),
            'status' => 'scheduled',
            'type' => 'Video Call',
        ]);
        \App\Models\Appointment::create([
            'user_id' => 1,
            'therapist_id' => 2, 
            'appointment_time' => now()->addDay()->setHour(10)->setMinute(0),
            'status' => 'scheduled',
            'type' => 'Video Call',
        ]);
    }
}
