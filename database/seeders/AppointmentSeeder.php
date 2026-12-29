<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Appointment;
use App\Models\Cut;
use App\Models\User;

class AppointmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $barber = User::where('role', 'barber')->first();
        $client = User::where('role', 'client')->first();

        Appointment::create([
            'status'=>'scheduled',
            'service'=>'corte',
            'price' => 45,
            'starts_at' => now()->addDay()->setHour(14)->setMinute(0),
            'ends_at' => now()->addDay()->setHour(14)->setMinute(30),
            'client_id' => $client->id,
            'barber_id' => $barber->id,
        ]);
    }
}
