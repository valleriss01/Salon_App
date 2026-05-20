@extends('layouts.app')

@section('title', 'Все записи')

@section('content')
<h1 style="color: white; margin-bottom: 30px;">Все записи</h1>

<div style="background: white; border-radius: 20px; padding: 25px; margin-bottom: 30px;">
    <form method="GET" action="{{ route('admin.appointments') }}" style="display: flex; gap: 15px; align-items: center; flex-wrap: wrap;">
        <div>
            <label>Дата:</label>
            <input type="date" name="date" value="{{ $date }}" style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 8px;">
        </div>
        <div>
            <label>Мастер:</label>
            <select name="master_id" style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 8px;">
                <option value="">Все мастера</option>
                @foreach($masters as $master)
                <option value="{{ $master->id }}" {{ $masterId == $master->id ? 'selected' : '' }}>
                    {{ $master->user->name }}
                </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Показать</button>
    </form>
</div>

<div style="background: white; border-radius: 20px; overflow-x: auto;">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f4f4f4;">
                <th style="padding: 15px; text-align: left;">Время</th>
                <th style="padding: 15px; text-align: left;">Клиент</th>
                <th style="padding: 15px; text-align: left;">Телефон</th>
                <th style="padding: 15px; text-align: left;">Мастер</th>
                <th style="padding: 15px; text-align: left;">Услуга</th>
                <th style="padding: 15px; text-align: left;">Статус</th>
                <th style="padding: 15px; text-align: center;">Действия</th>
            </tr>
        </thead>
        <tbody>
            @forelse($appointments as $appointment)
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 15px;">{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}</td>
                <td style="padding: 15px;">{{ $appointment->client->name }}</td>
                <td style="padding: 15px;">{{ $appointment->client->phone ?? '—' }}</td>
                <td style="padding: 15px;">{{ $appointment->master->user->name }}</td>
                <td style="padding: 15px;">{{ $appointment->service->name }}</td>
                <td style="padding: 15px;">
                    <form method="POST" action="{{ route('admin.appointment.update', $appointment) }}" style="display: inline;">
                        @csrf
                        @method('PATCH')
                        <select name="status" onchange="this.form.submit()" style="padding: 5px 10px; border-radius: 5px; border: 1px solid #ddd;
                            @if($appointment->status == 'confirmed' || $appointment->status == 'completed') background: #d4edda; color: #155724;
                            @elseif($appointment->status == 'cancelled') background: #f8d7da; color: #721c24;
                            @else background: #fff3cd; color: #856404;
                            @endif">
                            <option value="pending" {{ $appointment->status == 'pending' ? 'selected' : '' }}>Ожидание</option>
                            <option value="confirmed" {{ $appointment->status == 'confirmed' ? 'selected' : '' }}>Подтверждено</option>
                            <option value="completed" {{ $appointment->status == 'completed' ? 'selected' : '' }}>Выполнено</option>
                            <option value="cancelled" {{ $appointment->status == 'cancelled' ? 'selected' : '' }}>Отменено</option>
                        </select>
                    </form>
                </td>
                <td style="padding: 15px; text-align: center;">
                    <form method="POST" action="{{ route('admin.appointment.update', $appointment) }}" style="display: inline;">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="cancelled">
                        <button type="submit" class="btn btn-danger" style="padding: 5px 12px;" onclick="return confirm('Отменить запись?')">
                            Отменить
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="padding: 40px; text-align: center; color: #999;">
                    Нет записей на выбранную дату
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection