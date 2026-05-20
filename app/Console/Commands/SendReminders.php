<?php

namespace App\Console\Commands;

use App\Models\Appointment;
use App\Mail\AppointmentReminder;
use Illuminate\Console\Command;
use Mail;

class SendReminders extends Command
{
    protected $signature = 'reminders:send';
    protected $description = 'Отправка напоминаний о записи за день';

    public function handle()
    {
        $tomorrow = now()->addDay()->toDateString();

        $appointments = Appointment::where('appointment_date', $tomorrow)
            ->whereNotIn('status', ['cancelled'])
            ->with(['client', 'service', 'master.user'])
            ->get();

        $count = 0;
        foreach ($appointments as $appointment) {
            try {
                Mail::to($appointment->client->email)->send(new AppointmentReminder($appointment));
                $count++;
            } catch (\Exception $e) {
                \Log::error('Ошибка отправки напоминания: ' . $e->getMessage());
            }
        }

        $this->info("Отправлено {$count} напоминаний.");
    }
}
