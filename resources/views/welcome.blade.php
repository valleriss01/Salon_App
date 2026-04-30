@extends('layouts.app')

@section('title', 'Главная')

@section('content')
<div style="text-align: center; padding: 150px 20px;">
    <div style="max-width: 800px; margin: 0 auto;">
        <h1 style="color: white; font-size: 52px; margin-bottom: 20px;">Добро пожаловать в салон красоты</h1>
        <p style="color: white; font-size: 20px; margin-bottom: 30px;">Место, где начинается ваша красота</p>
        <a href="{{ route('client.booking') }}" class="btn btn-primary" style="padding: 14px 35px; font-size: 18px;">Войти</a>
    </div>

    <div style="display: flex; justify-content: center; gap: 60px; flex-wrap: wrap; margin-top: 100px;">
        <div>
            <div style="font-size: 36px; font-weight: bold; color: white;">5+</div>
            <div style="color: rgba(255,255,255,0.8);">лет на рынке</div>
        </div>
        <div>
            <div style="font-size: 36px; font-weight: bold; color: white;">10+</div>
            <div style="color: rgba(255,255,255,0.8);">мастеров</div>
        </div>
        <div>
            <div style="font-size: 36px; font-weight: bold; color: white;">20+</div>
            <div style="color: rgba(255,255,255,0.8);">услуг</div>
        </div>
        <div>
            <div style="font-size: 36px; font-weight: bold; color: white;">1000+</div>
            <div style="color: rgba(255,255,255,0.8);">довольных клиентов</div>
        </div>
    </div>
</div>
@endsection