@extends('layouts.app')

@section('title', 'Мой доход')

@section('content')
<h1 style="color: white; margin-bottom: 30px;">Мой доход</h1>

<div style="background: white; border-radius: 20px; padding: 25px; margin-bottom: 30px;">
    <form method="GET" action="{{ route('master.earnings') }}" style="display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap;">
        <div>
            <label style="display: block; margin-bottom: 5px;">Дата от:</label>
            <input type="date" name="start_date" value="{{ $startDate }}" style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 8px;">
        </div>
        <div>
            <label style="display: block; margin-bottom: 5px;">Дата до:</label>
            <input type="date" name="end_date" value="{{ $endDate }}" style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 8px;">
        </div>
        <button type="submit" class="btn btn-primary">Показать</button>
    </form>
</div>

<div style="background: white; border-radius: 20px; padding: 25px; margin-bottom: 30px; text-align: center;">
    <h2 style="color: #764ba2; margin-bottom: 10px;">Ваш доход за выбранный период</h2>
    <p style="font-size: 48px; font-weight: bold; color: #2c3e50; margin: 20px 0;">{{ number_format($earnings, 0, ',', ' ') }} ₽</p>
</div>

<div style="background: white; border-radius: 20px; overflow-x: auto;">
    <h3 style="padding: 20px 20px 0 20px;">Детализация записей</h3>
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f4f4f4;">
                <th style="padding: 15px; text-align: left;">Дата</th>
                <th style="padding: 15px; text-align: left;">Услуга</th>
                <th style="padding: 15px; text-align: left;">Клиент</th>
                <th style="padding: 15px; text-align: left;">Стоимость</th>
            </tr>
        </thead>
        <tbody>
            @forelse($appointments as $appointment)
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 15px;">{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d.m.Y') }}</td>
                <td style="padding: 15px;">{{ $appointment->service->name }}</td>
                <td style="padding: 15px;">{{ $appointment->client->name }}</td>
                <td style="padding: 15px; font-weight: bold;">{{ number_format($appointment->service->price, 0, ',', ' ') }} ₽</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="padding: 40px; text-align: center; color: #999;">
                    Нет завершённых записей за выбранный период
                </td>
            </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr style="background: #f0f0f0;">
                <td colspan="3" style="padding: 15px; text-align: right; font-weight: bold;">Итого:</td>
                <td style="padding: 15px; font-weight: bold; color: #764ba2;">{{ number_format($earnings, 0, ',', ' ') }} ₽</td>
            </tr>
        </tfoot>
    </table>
</div>
@endsection