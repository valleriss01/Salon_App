<?php

namespace App\Http\Controllers;

use Mail;
use App\Mail\AppointmentCreated;
use App\Models\Service;
use App\Models\Master;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientController extends Controller
{
    public function dashboard()
    {
        $appointments = Appointment::where('client_id', Auth::id())
            ->with(['service', 'master.user'])
            ->orderBy('appointment_date', 'desc')
            ->get();

        return view('client.dashboard', compact('appointments'));
    }

    public function bookingStep1()
    {
        $services = Service::with('category')->get();
        return view('client.booking-step1', compact('services'));
    }

    public function bookingStep2(Request $request)
    {
        $service = Service::findOrFail($request->service_id);
        $masters = $service->masters()->with('user')->get();

        return view('client.booking-step2', compact('service', 'masters'));
    }

    public function bookingStep3(Request $request)
    {
        $service = Service::findOrFail($request->service_id);
        $master = Master::with('user')->findOrFail($request->master_id);

        $masterBookedTimes = Appointment::where('master_id', $master->id)
            ->where('appointment_date', '>=', now()->toDateString())
            ->where('appointment_date', '<=', now()->addDays(7)->toDateString())
            ->whereIn('status', ['pending', 'confirmed', 'completed'])
            ->get(['appointment_date', 'appointment_time'])
            ->map(function ($item) {
                return [
                    'appointment_date' => \Carbon\Carbon::parse($item->appointment_date)->format('Y-m-d'),
                    'appointment_time' => $item->appointment_time,
                ];
            })
            ->toArray();

        $clientBookedTimes = Appointment::where('client_id', Auth::id())
            ->where('appointment_date', '>=', now()->toDateString())
            ->where('appointment_date', '<=', now()->addDays(7)->toDateString())
            ->whereIn('status', ['pending', 'confirmed', 'completed'])
            ->get(['appointment_date', 'appointment_time'])
            ->map(function ($item) {
                return [
                    'appointment_date' => \Carbon\Carbon::parse($item->appointment_date)->format('Y-m-d'),
                    'appointment_time' => $item->appointment_time,
                ];
            })
            ->toArray();

        $unavailableDates = [];
        $leaves = $master->leaves()
            ->where('status', 'approved')
            ->where('end_date', '>=', now()->toDateString())
            ->get();

        foreach ($leaves as $leave) {
            $start = \Carbon\Carbon::parse($leave->start_date);
            $end = \Carbon\Carbon::parse($leave->end_date);
            for ($date = $start; $date->lte($end); $date->addDay()) {
                $unavailableDates[] = $date->toDateString();
            }
        }

        return view('client.booking-step3', compact('service', 'master', 'masterBookedTimes', 'clientBookedTimes', 'unavailableDates'));
    }

    public function storeBooking(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'master_id' => 'required|exists:masters,id',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
        ]);

        $master = Master::findOrFail($validated['master_id']);
        if ($master->isOnLeave($validated['appointment_date'])) {
            return back()->withErrors([
                'time' => 'Мастер не работает в выбранную дату (отпуск/больничный).'
            ])->withInput();
        }

        $masterBusy = Appointment::where('master_id', $validated['master_id'])
            ->where('appointment_date', $validated['appointment_date'])
            ->where('appointment_time', $validated['appointment_time'])
            ->whereNotIn('status', ['cancelled'])
            ->exists();

        if ($masterBusy) {
            return back()->withErrors([
                'time' => 'Это время уже занято. Пожалуйста, выберите другое время.'
            ])->withInput();
        }

        $clientBusy = Appointment::where('client_id', Auth::id())
            ->where('appointment_date', $validated['appointment_date'])
            ->where('appointment_time', $validated['appointment_time'])
            ->whereNotIn('status', ['cancelled'])
            ->exists();

        if ($clientBusy) {
            return back()->withErrors([
                'time' => 'У вас уже есть запись на это время. Выберите другое время.'
            ])->withInput();
        }

        $appointment = Appointment::create([
            'client_id' => Auth::id(),
            'service_id' => $validated['service_id'],
            'master_id' => $validated['master_id'],
            'appointment_date' => $validated['appointment_date'],
            'appointment_time' => $validated['appointment_time'],
            'status' => 'pending',
        ]);

        try {
            Mail::to($appointment->client->email)->send(new AppointmentCreated($appointment));
        } catch (\Exception $e) {
            \Log::error('Ошибка отправки письма: ' . $e->getMessage());
        }

        return redirect()->route('client.dashboard')->with('success', 'Запись создана!');
    }

    public function cancelAppointment(Appointment $appointment)
    {
        if ($appointment->client_id !== Auth::id()) {
            abort(403);
        }

        $appointment->update(['status' => 'cancelled']);
        return back()->with('success', 'Запись отменена');
    }
}