<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Master extends Model
{
    protected $fillable = ['user_id', 'bio', 'photo', 'experience'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'master_service');
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function schedule()
    {
        return $this->hasMany(WorkSchedule::class);
    }

    public function leaves()
    {
        return $this->hasMany(MasterLeave::class);
    }

    public function isOnLeave($date)
    {
        return $this->leaves()
            ->where('status', 'approved')
            ->where('start_date', '<=', $date)
            ->where('end_date', '>=', $date)
            ->exists();
    }

    public function getEarnings($startDate, $endDate)
    {
        return (float) $this->appointments()
            ->where('status', 'completed')
            ->whereBetween('appointment_date', [$startDate, $endDate])
            ->with('service')
            ->get()
            ->sum(function ($appointment) {
                return $appointment->service->price ?? 0;
            });
    }
}
