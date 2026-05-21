@extends('layouts.app')

@section('content')
<div class="container" style="padding: 100px 0;">
    <h1 style="font-size: 2rem; margin-bottom: 10px;">Админ панель</h1>
    <p style="color: #666; margin-bottom: 40px;">Добро пожаловать, {{ auth()->user()->name }}!</p>
    
   
    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 40px;">
        <div style="background: white; border: 1px solid #e0e0e0; border-radius: 16px; padding: 20px; text-align: center;">
            <h3 style="font-size: 2rem; margin-bottom: 5px;">{{ $stats['orders_count'] }}</h3>
            <p style="color: #666;">Заказов</p>
        </div>
        <div style="background: white; border: 1px solid #e0e0e0; border-radius: 16px; padding: 20px; text-align: center;">
            <h3 style="font-size: 2rem; margin-bottom: 5px;">{{ $stats['products_count'] }}</h3>
            <p style="color: #666;">Товаров</p>
        </div>
        <div style="background: white; border: 1px solid #e0e0e0; border-radius: 16px; padding: 20px; text-align: center;">
            <h3 style="font-size: 2rem; margin-bottom: 5px;">{{ $stats['users_count'] }}</h3>
            <p style="color: #666;">Пользователей</p>
        </div>
        <div style="background: white; border: 1px solid #e0e0e0; border-radius: 16px; padding: 20px; text-align: center;">
            <h3 style="font-size: 2rem; margin-bottom: 5px;">{{ number_format($stats['revenue']) }} ₽</h3>
            <p style="color: #666;">Выручка</p>
        </div>
    </div>
    
   
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 40px;">
        <a href="/admin/products" style="background: #f5f5f5; padding: 30px; border-radius: 16px; text-decoration: none; text-align: center; color: #111; transition: all 0.3s;">
            <i class="fas fa-coffee" style="font-size: 2rem; margin-bottom: 10px;"></i>
            <h3>Товары</h3>
            <p style="color: #666; font-size: 0.85rem;">Управление меню</p>
        </a>
        <a href="/admin/orders" style="background: #f5f5f5; padding: 30px; border-radius: 16px; text-decoration: none; text-align: center; color: #111;">
            <i class="fas fa-shopping-cart" style="font-size: 2rem; margin-bottom: 10px;"></i>
            <h3>Заказы</h3>
            <p style="color: #666; font-size: 0.85rem;">Просмотр и статусы</p>
        </a>
        <a href="/admin/events" style="background: #f5f5f5; padding: 30px; border-radius: 16px; text-decoration: none; text-align: center; color: #111;">
            <i class="fas fa-calendar-alt" style="font-size: 2rem; margin-bottom: 10px;"></i>
            <h3>Мероприятия</h3>
            <p style="color: #666; font-size: 0.85rem;">Создание и редактирование</p>
        </a>
        <a href="/admin/reviews" style="background: #f5f5f5; padding: 30px; border-radius: 16px; text-decoration: none; text-align: center; color: #111;">
            <i class="fas fa-star" style="font-size: 2rem; margin-bottom: 10px;"></i>
            <h3>Отзывы</h3>
            <p style="color: #666; font-size: 0.85rem;">Модерация</p>
        </a>
        <a href="/admin/settings" style="background: #f5f5f5; padding: 30px; border-radius: 16px; text-decoration: none; text-align: center; color: #111;">
            <i class="fas fa-cog" style="font-size: 2rem; margin-bottom: 10px;"></i>
            <h3>Настройки</h3>
            <p style="color: #666; font-size: 0.85rem;">Телефон, адрес и др.</p>
        </a>
        <a href="/admin/statistics" style="background: #f5f5f5; padding: 30px; border-radius: 16px; text-decoration: none; text-align: center; color: #111;">
            <i class="fas fa-chart-line" style="font-size: 2rem; margin-bottom: 10px;"></i>
            <h3>Статистика</h3>
            <p style="color: #666; font-size: 0.85rem;">Продажи и активность</p>
        </a>
    </div>
    
  
    
</div>
@endsection