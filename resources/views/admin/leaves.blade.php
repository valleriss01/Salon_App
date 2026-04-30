@extends('layouts.app')

@section('title', 'Заявки на отсутствие')

@section('content')
<h1 style="color: white; margin-bottom: 30px;">Заявки мастеров</h1>

<div style="background: white; border-radius: 20px; overflow-x: auto;">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f4f4f4;">
                <th style="padding: 15px; text-align: left;">Мастер</th>
                <th style="padding: 15px; text-align: left;">Период</th>
                <th style="padding: 15px; text-align: left;">Причина</th>
                <th style="padding: 15px; text-align: left;">Статус</th>
                <th style="padding: 15px; text-align: left;">Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($leaves as $leave)
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 15px;">{{ $leave->master->user->name }}</td>
                <td style="padding: 15px;">{{ \Carbon\Carbon::parse($leave->start_date)->format('d.m.Y') }} — {{ \Carbon\Carbon::parse($leave->end_date)->format('d.m.Y') }}</td>
                <td style="padding: 15px;">
                    @if($leave->reason == 'отпуск') Отпуск
                    @elseif($leave->reason == 'больничный') Больничный
                    @else Личные дела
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
                <td style="padding: 15px;">
                    @if($leave->status == 'pending')
                    <form method="POST" action="{{ route('admin.leaves.update', $leave) }}" style="display: inline-block;">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="approved">
                        <button type="submit" class="btn btn-primary" style="padding: 5px 10px;">Одобрить</button>
                    </form>
                    <form method="POST" action="{{ route('admin.leaves.update', $leave) }}" style="display: inline-block;">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="rejected">
                        <button type="submit" class="btn btn-danger" style="padding: 5px 10px;">Отклонить</button>
                    </form>
                    @else
                    —
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection