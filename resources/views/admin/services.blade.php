@extends('layouts.app')

@section('title', 'Управление услугами')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <h1 style="color: white;">Управление услугами</h1>
    <button onclick="openModal()" class="btn btn-primary">+ Добавить услугу</button>
</div>

<div style="background: white; border-radius: 20px; overflow-x: auto;">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f4f4f4;">
                <th style="padding: 15px; text-align: left;">ID</th>
                <th style="padding: 15px; text-align: left;">Название</th>
                <th style="padding: 15px; text-align: left;">Категория</th>
                <th style="padding: 15px; text-align: left;">Цена</th>
                <th style="padding: 15px; text-align: left;">Длительность</th>
                <th style="padding: 15px; text-align: center;">Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($services as $service)
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 15px;">{{ $service->id }}</td>
                <td style="padding: 15px; font-weight: 500;">{{ $service->name }}</td>
                <td style="padding: 15px;">
                    <span style="background: #f0f0f0; padding: 4px 10px; border-radius: 20px; font-size: 12px;">
                        {{ $service->category->name }}
                    </span>
                </td>
                <td style="padding: 15px; color: #764ba2; font-weight: bold;">
                    {{ number_format($service->price, 0, ',', ' ') }} ₽
                </td>
                <td style="padding: 15px;">{{ $service->duration }} мин</td>
                <td style="padding: 15px; text-align: center;">
                    <button onclick="editService({{ $service->id }})" class="btn btn-primary" style="padding: 5px 12px; margin-right: 5px;">
                        Редактировать
                    </button>
                    <form method="POST" action="{{ route('admin.services.destroy', $service) }}" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" style="padding: 5px 12px;" onclick="return confirm('Удалить услугу?')">
                            Удалить
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div id="modal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); justify-content: center; align-items: center; z-index: 1000;">
    <div style="background: white; border-radius: 20px; padding: 30px; width: 500px; max-width: 90%;">
        <h2 id="modal-title" style="margin-bottom: 20px;">Добавить услугу</h2>
        <form id="service-form" method="POST">
            @csrf
            <input type="hidden" name="_method" id="form-method" value="POST">
            
            <div style="margin-bottom: 15px;">
                <label>Название</label>
                <input type="text" name="name" id="service-name" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
            </div>
            
            <div style="margin-bottom: 15px;">
                <label>Категория</label>
                <select name="category_id" id="service-category" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            
            <div style="margin-bottom: 15px;">
                <label>Цена (₽)</label>
                <input type="number" name="price" id="service-price" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
            </div>
            
            <div style="margin-bottom: 15px;">
                <label>Длительность (мин)</label>
                <input type="number" name="duration" id="service-duration" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
            </div>
            
            <div style="margin-bottom: 20px;">
                <label>Описание</label>
                <textarea name="description" id="service-description" rows="3" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 5px;"></textarea>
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
        document.getElementById('modal-title').innerText = 'Добавить услугу';
        document.getElementById('service-form').action = '{{ route("admin.services.store") }}';
        document.getElementById('form-method').value = 'POST';
        document.getElementById('service-name').value = '';
        document.getElementById('service-category').selectedIndex = 0;
        document.getElementById('service-price').value = '';
        document.getElementById('service-duration').value = '';
        document.getElementById('service-description').value = '';
    }

    function closeModal() {
        document.getElementById('modal').style.display = 'none';
    }

    function editService(id) {
        fetch(`/admin/services/${id}/edit`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('modal').style.display = 'flex';
                document.getElementById('modal-title').innerText = 'Редактировать услугу';
                document.getElementById('service-form').action = `/admin/services/${id}`;
                document.getElementById('form-method').value = 'PUT';
                document.getElementById('service-name').value = data.name;
                document.getElementById('service-category').value = data.category_id;
                document.getElementById('service-price').value = data.price;
                document.getElementById('service-duration').value = data.duration;
                document.getElementById('service-description').value = data.description || '';
            })
            .catch(error => {
                console.error('Ошибка:', error);
                alert('Не удалось загрузить данные услуги');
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