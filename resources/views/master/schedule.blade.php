@extends('layouts.app')

@section('title', 'Моё расписание')

@section('content')
<h1 style="color: white; margin-bottom: 30px;">Моё расписание</h1>

<div style="background: white; border-radius: 20px; padding: 25px; margin-bottom: 30px;">
    <form method="GET" action="{{ route('master.schedule') }}" style="display: flex; gap: 15px; align-items: center; flex-wrap: wrap;">
        <label>Дата:</label>
        <input type="date" name="date" value="{{ $date }}" style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 8px;">
        <button type="submit" class="btn btn-primary">Показать</button>
    </form>
</div>

<div style="background: white; border-radius: 20px; overflow: hidden;">
    <div style="background: #764ba2; color: white; padding: 15px 20px;">
        <h3>{{ \Carbon\Carbon::parse($date)->translatedFormat('d F Y, l') }}</h3>
    </div>
    
    @if($appointments->count() > 0)
        <div>
            @foreach($appointments as $appointment)
            <div style="padding: 15px 20px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
                <div>
                    <span style="font-weight: bold; font-size: 18px;">{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}</span>
                    <span style="margin-left: 20px;">{{ $appointment->client->name }}</span>
                    <span style="margin-left: 20px; color: #666;">{{ $appointment->service->name }}</span>
                </div>
                <div>
                    <span style="
                        @if($appointment->status == 'confirmed') color: green;
                        @elseif($appointment->status == 'cancelled') color: red;
                        @else color: orange;
                        @endif
                    ">
                        @if($appointment->status == 'pending') Ожидание
                        @elseif($appointment->status == 'confirmed') Подтверждено
                        @elseif($appointment->status == 'completed') Выполнено
                        @else Отменено
                        @endif
                    </span>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div style="padding: 40px; text-align: center; color: #999;">
            Нет записей на этот день
        </div>
    @endif
</div>
@endsection