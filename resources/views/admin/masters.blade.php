@extends('layouts.app')

@section('title', 'Управление мастерами')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <h1 style="color: white;">Управление мастерами</h1>
    <button onclick="openModal()" class="btn btn-primary">+ Добавить мастера</button>
</div>

<div style="display: grid; gap: 20px;">
    @foreach($masters as $master)
    <div style="background: white; border-radius: 20px; padding: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
        <div style="display: flex; gap: 20px; align-items: center;">
            <div style="width: 60px; height: 60px; background: #764ba2; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 24px;">
                👤
            </div>
            <div>
                <h3>{{ $master->user->name }}</h3>
                <p>{{ $master->experience }} лет опыта</p>
                <p style="color: #888; font-size: 14px;">
                    @foreach($master->services as $service)
                        <span style="background: #f0f0f0; padding: 2px 8px; border-radius: 15px; margin-right: 5px;">{{ $service->name }}</span>
                    @endforeach
                </p>
            </div>
        </div>
        <div style="display: flex; gap: 10px;">
            <button onclick="editMaster({{ $master->id }})" class="btn btn-primary">Редактировать</button>
            <form method="POST" action="{{ route('admin.masters.destroy', $master) }}" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Удалить мастера?')">Удалить</button>
            </form>
        </div>
    </div>
    @endforeach
</div>

<div id="modal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); justify-content: center; align-items: center; z-index: 1000;">
    <div style="background: white; border-radius: 20px; padding: 30px; width: 500px; max-width: 90%; max-height: 90vh; overflow-y: auto;">
        <h2 id="modal-title" style="margin-bottom: 20px;">Добавить мастера</h2>
        <form id="master-form" method="POST">
            @csrf
            <input type="hidden" name="_method" id="form-method" value="POST">
            <input type="hidden" name="master_id" id="master-id" value="">
            
            <div style="margin-bottom: 15px;">
                <label>Имя</label>
                <input type="text" name="name" id="master-name" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
            </div>
            
            <div style="margin-bottom: 15px;">
                <label>Email</label>
                <input type="email" name="email" id="master-email" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
            </div>
            
            <div style="margin-bottom: 15px;">
                <label>Телефон</label>
                <input type="text" name="phone" id="master-phone" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
            </div>
            
            <div style="margin-bottom: 15px;">
                <label>Опыт (лет)</label>
                <input type="number" name="experience" id="master-experience" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
            </div>
            
            <div style="margin-bottom: 15px;">
                <label>Биография</label>
                <textarea name="bio" id="master-bio" rows="3" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;"></textarea>
            </div>
            
            <div style="margin-bottom: 20px;">
                <label>Услуги</label>
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; margin-top: 10px;">
                    @foreach($services as $service)
                    <label style="display: flex; align-items: center; gap: 8px;">
                        <input type="checkbox" name="services[]" value="{{ $service->id }}" class="service-checkbox">
                        {{ $service->name }}
                    </label>
                    @endforeach
                </div>
            </div>
            
            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" onclick="closeModal()" class="btn btn-secondary">Отмена</button>
                <button type="submit" class="btn btn-primary">Сохранить</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal() {
        document.getElementById('modal').style.display = 'flex';
        document.getElementById('modal-title').innerText = 'Добавить мастера';
        document.getElementById('master-form').action = '{{ route("admin.masters.store") }}';
        document.getElementById('form-method').value = 'POST';
        document.getElementById('master-id').value = '';
        document.getElementById('master-name').value = '';
        document.getElementById('master-email').value = '';
        document.getElementById('master-phone').value = '';
        document.getElementById('master-experience').value = '';
        document.getElementById('master-bio').value = '';
        document.querySelectorAll('.service-checkbox').forEach(cb => cb.checked = false);
    }

    function closeModal() {
        document.getElementById('modal').style.display = 'none';
    }

    function editMaster(id) {
        fetch(`/admin/masters/${id}/edit`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('modal').style.display = 'flex';
                document.getElementById('modal-title').innerText = 'Редактировать мастера';
                document.getElementById('master-form').action = `/admin/masters/${id}`;
                document.getElementById('form-method').value = 'PUT';
                document.getElementById('master-id').value = id;
                document.getElementById('master-name').value = data.name;
                document.getElementById('master-email').value = data.email;
                document.getElementById('master-phone').value = data.phone || '';
                document.getElementById('master-experience').value = data.experience;
                document.getElementById('master-bio').value = data.bio || '';
                
                document.querySelectorAll('.service-checkbox').forEach(cb => {
                    cb.checked = data.services && data.services.includes(parseInt(cb.value));
                });
            })
            .catch(error => {
                console.error('Ошибка:', error);
                alert('Не удалось загрузить данные мастера');
            });
    }

    window.onclick = function(event) {
        const modal = document.getElementById('modal');
        if (event.target === modal) {
            closeModal();
        }
    }
</script>
@endsection