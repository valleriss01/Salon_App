@extends('layouts.app')

@section('title', 'Запись — выбор услуги')

@section('content')
<div style="background: white; border-radius: 20px; padding: 30px; max-width: 800px; margin: 0 auto;">
    <div style="margin-bottom: 30px;">
        <div style="display: flex; gap: 10px; margin-bottom: 10px;">
            <span style="background: #764ba2; color: white; width: 30px; height: 30px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center;">1</span>
            <span style="color: #999;">2</span>
            <span style="color: #999;">3</span>
        </div>
        <h2>Выберите услугу</h2>
    </div>

    <form method="GET" action="{{ route('client.booking.master') }}">
        <input type="hidden" name="service_id" id="selected_service" value="">

        <div style="display: grid; gap: 15px; margin-bottom: 30px;">
            @foreach($services as $service)
            <div class="service-card" data-id="{{ $service->id }}" onclick="selectService({{ $service->id }})" style="padding: 15px; border: 2px solid #e0e0e0; border-radius: 12px; cursor: pointer;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h3>{{ $service->name }}</h3>
                        <p style="color: #666; font-size: 14px;">{{ $service->description }}</p>
                        <p style="margin-top: 8px;">
                            <span style="color: #764ba2; font-weight: bold;">{{ number_format($service->price, 0, ',', ' ') }} ₽</span>
                            <span style="color: #999; margin-left: 15px;">⏱ {{ $service->duration }} мин</span>
                        </p>
                    </div>
                    <div class="service-check" style="width: 24px; height: 24px; border: 2px solid #ccc; border-radius: 50%;"></div>
                </div>
            </div>
            @endforeach
        </div>

        <button type="submit" id="submitBtn" disabled class="btn btn-primary" style="width: 100%; padding: 12px; opacity: 0.5;">
            Далее →
        </button>
    </form>
</div>

<script>
    let selectedServiceId = null;

    function selectService(id) {
        selectedServiceId = id;
        document.getElementById('selected_service').value = id;
        const btn = document.getElementById('submitBtn');
        btn.disabled = false;
        btn.style.opacity = '1';

        document.querySelectorAll('.service-card').forEach(card => {
            card.style.borderColor = '#e0e0e0';
            card.querySelector('.service-check').style.borderColor = '#ccc';
            card.querySelector('.service-check').style.background = 'white';
        });

        const selected = document.querySelector(`.service-card[data-id="${id}"]`);
        selected.style.borderColor = '#764ba2';
        selected.querySelector('.service-check').style.borderColor = '#764ba2';
        selected.querySelector('.service-check').style.background = '#764ba2';
    }
</script>
@endsection