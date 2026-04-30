@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
<div style="max-width: 400px; margin: 0 auto; background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
    <h2 style="text-align: center; margin-bottom: 30px;">Регистрация</h2>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px;">Имя</label>
            <input type="text" name="name" value="{{ old('name') }}" required
                    style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
            @error('name')
                <span style="color: red; font-size: 14px;">{{ $message }}</span>
            @enderror
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px;">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                    style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
            @error('email')
                <span style="color: red; font-size: 14px;">{{ $message }}</span>
            @enderror
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px;">Телефон</label>
            <input type="text" name="phone" value="{{ old('phone') }}"
                    style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px;">Пароль</label>
            <input type="password" name="password" required
                    style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
            @error('password')
                <span style="color: red; font-size: 14px;">{{ $message }}</span>
            @enderror
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px;">Подтверждение пароля</label>
            <input type="password" name="password_confirmation" required
                    style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; font-size: 16px;">
            Зарегистрироваться
        </button>
    </form>

    <p style="text-align: center; margin-top: 20px;">
        Уже есть аккаунт? <a href="{{ route('login') }}">Войти</a>
    </p>
</div>
@endsection