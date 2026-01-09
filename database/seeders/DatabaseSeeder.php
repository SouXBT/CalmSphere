<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;
    public function run(): void
    {
        \App\Models\User::factory()->create([
            'name' => 'Avel',
            'email' => 'avel@example.com',
            'password' => bcrypt('password'),
        ]);
        $this->call([
            TherapistSeeder::class,
            ModuleSeeder::class,
            MoodSeeder::class,
            AppointmentSeeder::class,
        ]);
    }
}
