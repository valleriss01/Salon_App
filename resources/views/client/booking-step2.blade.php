@extends('layouts.app')

@section('title', 'Запись — выбор мастера')

@section('content')
<div style="background: white; border-radius: 20px; padding: 30px; max-width: 800px; margin: 0 auto;">
    <div style="margin-bottom: 30px;">
        <div style="display: flex; gap: 10px; margin-bottom: 10px;">
            <span style="background: #764ba2; color: white; width: 30px; height: 30px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center;">1</span>
            <span style="background: #764ba2; color: white; width: 30px; height: 30px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center;">2</span>
            <span style="color: #999;">3</span>
        </div>
        <h2>Выберите мастера</h2>
        <p style="color: #666;">Услуга: <strong>{{ $service->name }}</strong></p>
    </div>

    <form method="GET" action="{{ route('client.booking.time') }}">
        <input type="hidden" name="service_id" value="{{ $service->id }}">
        <input type="hidden" name="master_id" id="selected_master" value="">

        <div style="display: grid; gap: 15px; margin-bottom: 30px;">
            @foreach($masters as $master)
            <div class="master-card" data-id="{{ $master->id }}" onclick="selectMaster({{ $master->id }})" style="display: flex; align-items: center; gap: 20px; padding: 15px; border: 2px solid #e0e0e0; border-radius: 12px; cursor: pointer;">
                <div style="width: 50px; height: 50px; background: #764ba2; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 24px;">👤</div>
                <div style="flex: 1;">
                    <h3>{{ $master->user->name }}</h3>
                    <p style="color: #666; font-size: 14px;">⭐ 4.9 • {{ $master->experience }} лет опыта</p>
                </div>
                <div class="master-check" style="width: 24px; height: 24px; border: 2px solid #ccc; border-radius: 50%;"></div>
            </div>
            @endforeach
        </div>

        <div style="display: flex; gap: 15px;">
            <a href="{{ route('client.booking') }}" class="btn btn-secondary" style="flex: 1; text-align: center;">← Назад</a>
            <button type="submit" id="submitBtn" disabled class="btn btn-primary" style="flex: 1; opacity: 0.5;">Далее →</button>
        </div>
    </form>
</div>

<script>
    function selectMaster(id) {
        document.getElementById('selected_master').value = id;
        const btn = document.getElementById('submitBtn');
        btn.disabled = false;
        btn.style.opacity = '1';

        document.querySelectorAll('.master-card').forEach(card => {
            card.style.borderColor = '#e0e0e0';
            const checkCircle = card.querySelector('.master-check');
            checkCircle.style.borderColor = '#ccc';
            checkCircle.style.background = 'white';
        });

        const selected = document.querySelector(`.master-card[data-id="${id}"]`);
        selected.style.borderColor = '#764ba2';
        const selectedCheck = selected.querySelector('.master-check');
        selectedCheck.style.borderColor = '#764ba2';
        selectedCheck.style.background = '#764ba2';
    }
</script>
@endsection