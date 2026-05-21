@extends('layouts.app')

@section('content')
<div class="container" style="padding: 100px 0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h1 style="font-size: 2rem;">Настройки сайта</h1>
        <a href="/admin" style="background: #111; color: white; padding: 10px 20px; border-radius: 40px; text-decoration: none;">← Назад</a>
    </div>
    
    @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 12px; border-radius: 8px; margin-bottom: 20px;">{{ session('success') }}</div>
    @endif
    
    <form action="{{ route('admin.settings.update') }}" method="POST" style="max-width: 500px;">
        @csrf
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px;">Телефон для кнопки "Позвонить"</label>
            <input type="text" name="phone" value="{{ $settings['phone'] ?? '+7 (999) 123-45-67' }}" placeholder="+7 (999) 123-45-67" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
            <small style="color: #666;">Формат: +7 (999) 123-45-67</small>
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px;">Email</label>
            <input type="email" name="email" value="{{ $settings['email'] ?? 'info@coffeeandbooks.ru' }}" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px;">Адрес</label>
            <input type="text" name="address" value="{{ $settings['address'] ?? 'Ижевск, Пушкинская улица, 202' }}" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px;">Режим работы</label>
            <input type="text" name="work_hours" value="{{ $settings['work_hours'] ?? 'Пн-Вс: 09:00 - 22:00' }}" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
        </div>
        
        <button type="submit" style="background: #111; color: white; padding: 12px 24px; border: none; border-radius: 40px; cursor: pointer;">Сохранить настройки</button>
    </form>
</div>
@endsection