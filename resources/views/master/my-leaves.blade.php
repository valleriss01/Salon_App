@extends('layouts.app')

@section('title', 'Мои заявки')

@section('content')
<h1 style="color: white; margin-bottom: 30px;">Мои заявки</h1>

<div style="background: white; border-radius: 20px; overflow: hidden;">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f4f4f4;">
                <th style="padding: 15px; text-align: left;">Даты</th>
                <th style="padding: 15px; text-align: left;">Причина</th>
                <th style="padding: 15px; text-align: left;">Статус</th>
            </tr>
        </thead>
        <tbody>
            @foreach($leaves as $leave)
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 15px;">{{ \Carbon\Carbon::parse($leave->start_date)->format('d.m.Y') }} — {{ \Carbon\Carbon::parse($leave->end_date)->format('d.m.Y') }}</td>
                <td style="padding: 15px;">
                    @if($leave->reason == 'отпуск')
                        Отпуск
                    @elseif($leave->reason == 'больничный')
                        Больничный
                    @else
                        Личные дела
                    @endif
                </td>
                <td style="padding: 15px;">
                    @if($leave->status == 'pending')
                        <span class="status-pending">Ожидает</span>
                    @elseif($leave->status == 'approved')
                        <span class="status-approved">Одобрено</span>
                    @else
                        <span class="status-rejected">Отклонено</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection