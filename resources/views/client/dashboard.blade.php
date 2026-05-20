@extends('layouts.app')

@section('title', 'Мои записи')

@section('content')
<h1 style="color: white; margin-bottom: 30px;">Мои записи</h1>

@if($appointments->count() > 0)
    <div style="display: grid; gap: 20px;">
        @foreach($appointments as $appointment)
        <div style="background: white; border-radius: 15px; padding: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
            <div>
                <h3>{{ $appointment->service->name }}</h3>
                <p>Мастер: {{ $appointment->master->user->name }}</p>
                <p>Дата: {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d.m.Y') }} в {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}</p>
                <p>Статус: 
                    <span style="
                        @if($appointment->status == 'confirmed' || $appointment->status == 'completed') color: green;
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
                </p>
            </div>
            @if($appointment->status != 'cancelled' && $appointment->status != 'completed')
            <form method="POST" action="{{ route('client.appointment.cancel', $appointment) }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-danger">Отменить</button>
            </form>
            @endif
        </div>
        @endforeach
    </div>
@else
    <div style="background: white; border-radius: 15px; padding: 40px; text-align: center;">
        <p style="margin-bottom: 20px;">У вас пока нет записей</p>
        <a href="{{ route('client.booking') }}" class="btn btn-primary">Записаться</a>
    </div>
@endif
@endsection