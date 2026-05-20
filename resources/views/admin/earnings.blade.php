@extends('layouts.app')

@section('title', 'Доходы мастеров')

@section('content')
<h1 style="color: white; margin-bottom: 30px;">Доходы мастеров</h1>

<div style="background: white; border-radius: 20px; padding: 25px; margin-bottom: 30px;">
    <form method="GET" action="{{ route('admin.earnings') }}" style="display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap;">
        <div>
            <label style="display: block; margin-bottom: 5px;">Дата от:</label>
            <input type="date" name="start_date" value="{{ $startDate }}" style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 8px;">
        </div>
        <div>
            <label style="display: block; margin-bottom: 5px;">Дата до:</label>
            <input type="date" name="end_date" value="{{ $endDate }}" style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 8px;">
        </div>
        <button type="submit" class="btn btn-primary">Показать</button>
        <a href="{{ route('admin.earnings.export', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-secondary">Экспорт в Excel</a>
    </form>
</div>

<div style="background: white; border-radius: 20px; overflow-x: auto;">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f4f4f4;">
                <th style="padding: 15px; text-align: left;">№</th>
                <th style="padding: 15px; text-align: left;">Мастер</th>
                <th style="padding: 15px; text-align: left;">Доход за период</th>
                <th style="padding: 15px; text-align: left;">Доля</th>
            </tr>
        </thead>
        <tbody>
            @forelse($earningsData as $index => $data)
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 15px;">{{ $index + 1 }}</td>
                <td style="padding: 15px; font-weight: 500;">{{ $data['name'] }}</td>
                <td style="padding: 15px; color: #764ba2; font-weight: bold;">{{ number_format($data['earnings'] ?? 0, 0, ',', ' ') }} ₽</td>
                <td style="padding: 15px;">
                    @if($totalEarnings > 0)
                        {{ round(($data['earnings'] / $totalEarnings) * 100, 1) }}%
                    @else
                        0%
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="padding: 40px; text-align: center; color: #999;">
                    Нет мастеров
                </td>
            </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr style="background: #f0f0f0;">
                <td colspan="2" style="padding: 15px; text-align: right; font-weight: bold;">Общий доход:</td>
                <td colspan="2" style="padding: 15px; font-weight: bold; color: #764ba2;">{{ number_format($totalEarnings, 0, ',', ' ') }} ₽</td>
            </tr>
        </tfoot>
    </table>
</div>
@endsection