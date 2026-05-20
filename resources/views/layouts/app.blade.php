<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Салон красоты')</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #7b90ee 0%, #6b3e97 100%);
            min-height: 100vh;
        }

        nav {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #6b3e97;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: #333;
            transition: 0.3s;
        }

        .nav-links a:hover {
            color: #6b3e97;
        }

        .nav-links a.active {
            color: #6b3e97;
            font-weight: bold;
        }

        .btn-logout {
            background: #ff4757;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
        }

        .btn-logout:hover {
            background: #e03e4e;
        }

        .dropdown {
            position: relative;
            display: inline-block;
        }

        .dropdown-btn {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 16px;
            color: #333;
        }

        .dropdown-btn:hover {
            color: #764ba2;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background: white;
            min-width: 180px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
            border-radius: 8px;
            z-index: 1;
        }

        .dropdown:hover .dropdown-content {
            display: block;
        }

        .dropdown-content a {
            display: block;
            padding: 12px 16px;
            text-decoration: none;
            color: #333;
        }

        .dropdown-content a:hover {
            background: #f4f4f4;
            color: #764ba2;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            transition: 0.3s;
            cursor: pointer;
            border: none;
            font-size: 14px;
        }

        .btn-primary {
            background: #764ba2;
            color: white;
        }

        .btn-primary:hover {
            background: #5a3a7a;
        }

        .btn-danger {
            background: #ff4757;
            color: white;
        }

        .btn-danger:hover {
            background: #e03e4e;
        }

        .btn-secondary {
            background: #f0f0f0;
            color: #666;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            display: inline-block;
        }

        .status-approved {
            background: #d4edda;
            color: #155724;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            display: inline-block;
        }

        .status-rejected {
            background: #f8d7da;
            color: #721c24;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            display: inline-block;
        }

        @media (max-width: 768px) {
            nav {
                flex-direction: column;
                gap: 15px;
            }
            .container {
                padding: 0 15px;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav>
        <a href="/" class="logo">Салон Красоты</a>
        <div class="nav-links">
            @auth
                <span>Привет, {{ Auth::user()->name }}</span>
                
                @if(Auth::user()->isAdmin())
                    <div class="dropdown">
                        <button class="dropdown-btn">Админ-панель ▼</button>
                        <div class="dropdown-content">
                            <a href="{{ route('admin.services') }}" class="{{ request()->routeIs('admin.services*') ? 'active' : '' }}">
                                Услуги
                            </a>
                            <a href="{{ route('admin.masters') }}" class="{{ request()->routeIs('admin.masters*') ? 'active' : '' }}">
                                Мастера
                            </a>
                            <a href="{{ route('admin.appointments') }}" class="{{ request()->routeIs('admin.appointments*') ? 'active' : '' }}">
                                Расписание
                            </a>
                            <a href="{{ route('admin.leaves') }}" class="{{ request()->routeIs('admin.leaves*') ? 'active' : '' }}">
                                Заявки мастеров
                            </a>
                            <a href="{{ route('admin.earnings') }}" class="{{ request()->routeIs('admin.earnings*') ? 'active' : '' }}">
                                Доходы мастеров
                            </a>
                        </div>
                    </div>
                @endif
                
                @if(Auth::user()->isMaster())
                    <a href="{{ route('master.schedule') }}" class="{{ request()->routeIs('master.schedule*') ? 'active' : '' }}">
                        Моё расписание
                    </a>
                    <a href="{{ route('master.leave.form') }}" class="{{ request()->routeIs('master.leave.form') ? 'active' : '' }}">
                        Заявка на отсутствие
                    </a>
                    <a href="{{ route('master.leaves') }}" class="{{ request()->routeIs('master.leaves') ? 'active' : '' }}">
                        Мои заявки
                    </a>
                    <a href="{{ route('master.earnings') }}" class="{{ request()->routeIs('master.earnings*') ? 'active' : '' }}">
                        Мой доход
                    </a>
                @endif
                
                @if(Auth::user()->isClient())
                    <a href="{{ route('client.dashboard') }}" class="{{ request()->routeIs('client.dashboard*') ? 'active' : '' }}">
                        Мои записи
                    </a>
                    <a href="{{ route('client.booking') }}" class="{{ request()->routeIs('client.booking*') ? 'active' : '' }}">
                        Записаться
                    </a>
                @endif
                
                <form method="POST" action="{{ route('logout') }}" style="display:inline">
                    @csrf
                    <button type="submit" class="btn-logout">Выйти</button>
                </form>
            @else
                <a href="{{ route('login') }}">Вход</a>
                <a href="{{ route('register') }}">Регистрация</a>
            @endauth
        </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </div>

    @stack('scripts')
</body>
</html>