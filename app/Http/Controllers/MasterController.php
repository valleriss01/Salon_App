<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\MasterLeave;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MasterController extends Controller
{
    public function schedule(Request $request)
    {
        $date = $request->get('date', now()->toDateString());

        $master = Auth::user()->master;

        $appointments = Appointment::where('master_id', $master->id)
            ->where('appointment_date', $date)
            ->with(['client', 'service'])
            ->orderBy('appointment_time')
            ->get();

        return view('master.schedule', compact('appointments', 'date'));
    }

    public function leaveForm()
    {
        return view('master.leave-form');
    }

    public function storeLeave(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|in:отпуск,больничный,личные_дела',
        ]);

        MasterLeave::create([
            'master_id' => Auth::user()->master->id,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'reason' => $validated['reason'],
            'status' => 'pending',
        ]);

        return redirect()->route('master.schedule')->with('success', 'Заявка отправлена администратору');
    }

    public function myLeaves()
    {
        $leaves = Auth::user()->master->leaves()->orderBy('created_at', 'desc')->get();
        return view('master.my-leaves', compact('leaves'));
    }

    public function earnings(Request $request)
    {
        $master = Auth::user()->master;
        
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->endOfMonth()->toDateString());
        
        $earnings = $master->getEarnings($startDate, $endDate);
        
        $appointments = $master->appointments()
            ->where('status', 'completed')
            ->whereBetween('appointment_date', [$startDate, $endDate])
            ->with('service', 'client')
            ->orderBy('appointment_date', 'desc')
            ->get();
        
        return view('master.earnings', compact('earnings', 'startDate', 'endDate', 'appointments'));
    }
}