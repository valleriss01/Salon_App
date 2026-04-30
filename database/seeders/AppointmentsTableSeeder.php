<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Appointment;
use App\Models\User;
use App\Models\Master;
use App\Models\Service;

class AppointmentsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $client = User::where('email', 'anna@mail.ru')->first();
        $master = Master::first();
        $service = Service::where('name', 'Стрижка женская')->first();

        Appointment::create([
            'client_id' => $client->id,
            'master_id' => $master->id,
            'service_id' => $service->id,
            'appointment_date' => now()->addDays(2),
            'appointment_time' => '14:00:00',
            'status' => 'confirmed',
        ]);
    }
}
