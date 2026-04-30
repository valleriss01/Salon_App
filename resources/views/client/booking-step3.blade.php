@extends('layouts.app')

@section('title', 'Запись — выбор времени')

@section('content')
<div style="background: white; border-radius: 20px; padding: 30px; max-width: 800px; margin: 0 auto;">
    <div style="margin-bottom: 30px;">
        <div style="display: flex; gap: 10px; margin-bottom: 10px;">
            <span style="background: #764ba2; color: white; width: 30px; height: 30px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center;">1</span>
            <span style="background: #764ba2; color: white; width: 30px; height: 30px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center;">2</span>
            <span style="background: #764ba2; color: white; width: 30px; height: 30px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center;">3</span>
        </div>
        <h2>Выберите дату и время</h2>
    </div>

    @if($errors->any())
        <div style="background: #f8d7da; color: #721c24; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div style="background: #f8f8f8; padding: 20px; border-radius: 12px; margin-bottom: 30px;">
        <p><strong>Услуга:</strong> {{ $service->name }}</p>
        <p><strong>Мастер:</strong> {{ $master->user->name }}</p>
        <p><strong>Стоимость:</strong> {{ number_format($service->price, 0, ',', ' ') }} ₽</p>
    </div>

    <form method="POST" action="{{ route('client.booking.store') }}" id="bookingForm">
        @csrf
        <input type="hidden" name="service_id" value="{{ $service->id }}">
        <input type="hidden" name="master_id" value="{{ $master->id }}">
        <input type="hidden" name="appointment_date" id="selected_date" value="">
        <input type="hidden" name="appointment_time" id="selected_time" value="">

        <div style="margin-bottom: 25px;">
            <label style="font-weight: bold;">Дата:</label>
            <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-top: 10px;" id="dates-container">
                @foreach(range(0, 6) as $days)
                    @php
                        $date = \Carbon\Carbon::now()->addDays($days);
                        $dateStr = $date->format('Y-m-d');
                        $isUnavailable = in_array($dateStr, $unavailableDates ?? []);
                    @endphp
                    
                    @if($isUnavailable)
                        <button type="button" 
                                class="date-btn" 
                                data-date="{{ $dateStr }}" 
                                disabled
                                title="Мастер не работает в этот день (отпуск/больничный)"
                                style="padding: 10px 15px; border: 1px solid #ddd; background: #f0f0f0; border-radius: 8px; opacity: 0.5; text-decoration: line-through; cursor: not-allowed;">
                            {{ $date->format('d.m') }}<br>
                            <small>{{ $date->format('D') }}</small>
                        </button>
                    @else
                        <button type="button" 
                                class="date-btn" 
                                data-date="{{ $dateStr }}" 
                                onclick="selectDate('{{ $dateStr }}')"
                                style="padding: 10px 15px; border: 1px solid #ddd; background: white; border-radius: 8px; cursor: pointer;">
                            {{ $date->format('d.m') }}<br>
                            <small>{{ $date->format('D') }}</small>
                        </button>
                    @endif
                @endforeach
            </div>
        </div>

        <div style="margin-bottom: 30px;" id="times-container">
            <label style="font-weight: bold;">Время:</label>
            <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-top: 10px;" id="time-buttons">
                <p style="color: #999;">Сначала выберите дату</p>
            </div>
        </div>

        <div style="display: flex; gap: 15px;">
            <a href="{{ route('client.booking.master', ['service_id' => $service->id]) }}" class="btn btn-secondary" style="flex: 1; text-align: center;">← Назад</a>
            <button type="submit" id="submitBtn" disabled class="btn btn-primary" style="flex: 1; opacity: 0.5;">Записаться</button>
        </div>
    </form>
</div>

<script>
    let masterBookedTimes = @json($masterBookedTimes);
    let clientBookedTimes = @json($clientBookedTimes);
    let unavailableDates = @json($unavailableDates ?? []);
    let selectedDate = null;
    let selectedTime = null;

    window.selectDate = function(date) {
        if (unavailableDates.includes(date)) {
            alert('Мастер не работает в этот день (отпуск/больничный)');
            return;
        }
        
        selectedDate = date;
        document.getElementById('selected_date').value = date;
        
        document.querySelectorAll('.date-btn').forEach(btn => {
            btn.style.background = 'white';
            btn.style.borderColor = '#ddd';
            btn.style.color = '#333';
        });
        const selectedBtn = document.querySelector(`.date-btn[data-date="${date}"]`);
        if (selectedBtn) {
            selectedBtn.style.background = '#764ba2';
            selectedBtn.style.color = 'white';
        }
        
        generateTimeSlots(date);
    };

    function generateTimeSlots(date) {
        const times = ['10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00', '19:00'];
        
        const normalizeDate = (d) => d.split('T')[0];
        
        const normalizeTime = (t) => t.substring(0, 5);
        
        const masterBooked = masterBookedTimes
            .filter(item => normalizeDate(item.appointment_date) === date)
            .map(item => normalizeTime(item.appointment_time));
        
        const clientBooked = clientBookedTimes
            .filter(item => normalizeDate(item.appointment_date) === date)
            .map(item => normalizeTime(item.appointment_time));
        
        const allBooked = [...new Set([...masterBooked, ...clientBooked])];
        
        console.log('Выбранная дата:', date);
        console.log('Занято мастером:', masterBooked);
        console.log('Занято клиентом:', clientBooked);
        console.log('Все занятое время:', allBooked);
        
        const container = document.getElementById('times-container');
        container.innerHTML = '<label style="font-weight: bold;">Время:</label><div style="display: flex; gap: 10px; flex-wrap: wrap; margin-top: 10px;" id="time-buttons"></div>';
        const timeButtonsDiv = document.getElementById('time-buttons');
        
        times.forEach(time => {
            const isBooked = allBooked.includes(time);
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.textContent = time;
            btn.style.padding = '10px 20px';
            btn.style.border = '1px solid #ddd';
            btn.style.borderRadius = '8px';
            
            if (isBooked) {
                btn.disabled = true;
                btn.style.cursor = 'not-allowed';
                btn.style.background = '#f0f0f0';
                btn.style.color = '#999';
                btn.style.textDecoration = 'line-through';
                btn.title = 'Это время уже занято';
            } else {
                btn.style.cursor = 'pointer';
                btn.style.background = 'white';
                btn.style.color = '#333';
                btn.onclick = () => selectTime(time, btn);
            }
            
            timeButtonsDiv.appendChild(btn);
        });
    }

    window.selectTime = function(time, buttonElement) {
        selectedTime = time;
        document.getElementById('selected_time').value = time;
        
        const submitBtn = document.getElementById('submitBtn');
        submitBtn.disabled = false;
        submitBtn.style.opacity = '1';
        
        document.querySelectorAll('#time-buttons button').forEach(btn => {
            btn.style.background = 'white';
            btn.style.borderColor = '#ddd';
            btn.style.color = '#333';
        });
        
        buttonElement.style.background = '#764ba2';
        buttonElement.style.color = 'white';
        buttonElement.style.borderColor = '#764ba2';
    };

    function resetTimeSelection() {
        selectedTime = null;
        document.getElementById('selected_time').value = '';
        const submitBtn = document.getElementById('submitBtn');
        submitBtn.disabled = true;
        submitBtn.style.opacity = '0.5';
    }
</script>
@endsection