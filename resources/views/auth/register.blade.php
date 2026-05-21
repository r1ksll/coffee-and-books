@extends('layouts.app')

@section('content')
<div class="register-page" style="background: #fdfbf7; padding: 80px 0;">
    <div class="container">
        <div style="max-width: 450px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 10px; border: 1px solid #eaddcf;">
            
            <h2 style="text-align: center; color: #4b3832; margin-bottom: 25px; font-family: serif;">Регистрация гостя</h2>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div style="margin-bottom: 15px;">
                    <label style="display:block; color: #634832; margin-bottom: 5px;">Как вас зовут?</label>
                    <input type="text" name="name" value="{{ old('name') }}" required 
                           style="width: 100%; padding: 10px; border: 1px solid #d1bfa7; border-radius: 5px;">
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="display:block; color: #634832; margin-bottom: 5px;">E-mail</label>
                    <input type="email" name="email" value="{{ old('email') }}" required 
                           style="width: 100%; padding: 10px; border: 1px solid #d1bfa7; border-radius: 5px;">
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="display:block; color: #634832; margin-bottom: 5px;">Пароль</label>
                    <input type="password" name="password" required 
                           style="width: 100%; padding: 10px; border: 1px solid #d1bfa7; border-radius: 5px;">
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display:block; color: #634832; margin-bottom: 5px;">Повторите пароль</label>
                    <input type="password" name="password_confirmation" required 
                           style="width: 100%; padding: 10px; border: 1px solid #d1bfa7; border-radius: 5px;">
                </div>

                <button type="submit" class="btn-primary" style="width: 100%; border: none; padding: 12px; cursor: pointer;">
                    Создать аккаунт
                </button>

                <div style="text-align: center; margin-top: 15px;">
                    <a href="{{ route('login') }}" style="color: #b99778; font-size: 14px;">Уже зарегистрированы? Войти</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection