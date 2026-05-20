<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Category;
use App\Models\Master;
use App\Models\User;
use App\Models\Appointment;
use App\Models\MasterLeave;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Exports\EarningsExport;
use Maatwebsite\Excel\Facades\Excel;

class AdminController extends Controller
{
    public function services()
    {
        $services = Service::with('category')->get();
        $categories = Category::all();
        return view('admin.services', compact('services', 'categories'));
    }

    public function storeService(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'duration' => 'required|integer|min:5',
            'description' => 'nullable|string',
        ]);

        Service::create($validated);
        return redirect()->route('admin.services')->with('success', 'Услуга добавлена');
    }

    public function editService(Service $service)
    {
        return response()->json([
            'id' => $service->id,
            'name' => $service->name,
            'category_id' => $service->category_id,
            'price' => $service->price,
            'duration' => $service->duration,
            'description' => $service->description,
        ]);
    }

    public function updateService(Request $request, Service $service)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'duration' => 'required|integer|min:5',
            'description' => 'nullable|string',
        ]);

        $service->update($validated);
        return redirect()->route('admin.services')->with('success', 'Услуга обновлена');
    }

    public function destroyService(Service $service)
    {
        $service->delete();
        return redirect()->route('admin.services')->with('success', 'Услуга удалена');
    }

    public function masters()
    {
        $masters = Master::with('user', 'services')->get();
        $services = Service::all();
        return view('admin.masters', compact('masters', 'services'));
    }

    public function storeMaster(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'nullable|string',
            'bio' => 'nullable|string',
            'experience' => 'nullable|integer',
            'services' => 'array',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make('password'),
            'phone' => $validated['phone'] ?? null,
            'role_id' => 2,
        ]);

        $master = Master::create([
            'user_id' => $user->id,
            'bio' => $validated['bio'],
            'experience' => $validated['experience'],
        ]);

        if (isset($validated['services'])) {
            $master->services()->sync($validated['services']);
        }

        return redirect()->route('admin.masters')->with('success', 'Мастер добавлен');
    }

    public function editMaster(Master $master)
    {
        return response()->json([
            'id' => $master->id,
            'name' => $master->user->name,
            'email' => $master->user->email,
            'phone' => $master->user->phone,
            'experience' => $master->experience,
            'bio' => $master->bio,
            'services' => $master->services->pluck('id')->toArray(),
        ]);
    }

    public function updateMaster(Request $request, Master $master)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string',
            'bio' => 'nullable|string',
            'experience' => 'nullable|integer',
            'services' => 'array',
        ]);

        $master->user->update([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
        ]);

        $master->update([
            'bio' => $validated['bio'],
            'experience' => $validated['experience'],
        ]);

        if (isset($validated['services'])) {
            $master->services()->sync($validated['services']);
        } else {
            $master->services()->sync([]);
        }

        return redirect()->route('admin.masters')->with('success', 'Мастер обновлён');
    }

    public function destroyMaster(Master $master)
    {
        $user = $master->user;
        $master->delete();
        $user->delete();
        return redirect()->route('admin.masters')->with('success', 'Мастер удалён');
    }

    public function appointments(Request $request)
    {
        $date = $request->get('date', now()->toDateString());
        $masterId = $request->get('master_id');

        $query = Appointment::with(['client', 'master.user', 'service']);

        if ($masterId) {
            $query->where('master_id', $masterId);
        }

        $appointments = $query->where('appointment_date', $date)
            ->orderBy('appointment_time')
            ->get();

        $masters = Master::with('user')->get();

        return view('admin.appointments', compact('appointments', 'date', 'masters', 'masterId'));
    }

    public function updateAppointmentStatus(Request $request, Appointment $appointment)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled',
        ]);

        $appointment->update(['status' => $request->status]);
        return back()->with('success', 'Статус записи обновлён');
    }

    public function leaves()
    {
        $leaves = MasterLeave::with('master.user')->orderBy('created_at', 'desc')->get();
        return view('admin.leaves', compact('leaves'));
    }

    public function earnings(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->endOfMonth()->toDateString());
        
        $masters = Master::with('user')->get();
        
        $earningsData = [];
        foreach ($masters as $masterItem) {
            $earningsData[] = [
                'id' => $masterItem->id,
                'name' => $masterItem->user->name,
                'earnings' => $masterItem->getEarnings($startDate, $endDate) ?: 0,
            ];
        }
        
        usort($earningsData, fn($a, $b) => $b['earnings'] <=> $a['earnings']);
        
        $totalEarnings = array_sum(array_column($earningsData, 'earnings'));
        
        return view('admin.earnings', compact('earningsData', 'startDate', 'endDate', 'totalEarnings'));
    }

    public function updateLeave(Request $request, MasterLeave $leave)
    {
        $validated = $request->validate([
        'status' => 'required|in:approved,rejected',
        'comment' => 'nullable|string',
    ]);

    $leave->update([
        'status' => $validated['status'],
        'comment' => $validated['comment'] ?? null,
    ]);

    $statusText = $validated['status'] == 'approved' ? 'одобрена' : 'отклонена';
    return back()->with('success', "Заявка {$statusText}");
    }

    public function exportEarnings(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->endOfMonth()->toDateString());
        
        return Excel::download(new EarningsExport($startDate, $endDate), 'доходы_мастеров_' . now()->format('Y-m-d') . '.xlsx');
    }
}