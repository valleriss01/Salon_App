@extends('layouts.app')

@section('title', 'Заявка на отсутствие')

@section('content')
<div style="max-width: 600px; margin: 0 auto; background: white; border-radius: 20px; padding: 30px;">
    <h2 style="margin-bottom: 20px;">Заявка на отсутствие</h2>
    
    <form method="POST" action="{{ route('master.leave.store') }}">
        @csrf
        
        <div style="margin-bottom: 15px;">
            <label>Тип отсутствия</label>
            <select name="reason" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 8px;">
                <option value="отпуск">Отпуск</option>
                <option value="больничный">Больничный</option>
                <option value="личные_дела">Личные дела</option>
            </select>
        </div>
        
        <div style="margin-bottom: 15px;">
            <label>Дата начала</label>
            <input type="date" name="start_date" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 8px;">
        </div>
        
        <div style="margin-bottom: 20px;">
            <label>Дата окончания</label>
            <input type="date" name="end_date" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 8px;">
        </div>
        
        <button type="submit" class="btn btn-primary" style="width: 100%;">Отправить заявку</button>
    </form>
</div>
@endsection