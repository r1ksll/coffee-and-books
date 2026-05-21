@extends('layouts.app')

@section('content')
<div class="login-page" style="background: #fdfbf7; padding: 100px 0;">
    <div class="container">
        <div style="max-width: 400px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 10px; border: 1px solid #eaddcf;">
            
            <h2 style="text-align: center; color: #4b3832; margin-bottom: 25px; font-family: serif;">Вход в кофейню</h2>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div style="margin-bottom: 15px;">
                    <label style="display:block; color: #634832; margin-bottom: 5px;">Ваш E-mail</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus 
                           style="width: 100%; padding: 10px; border: 1px solid #d1bfa7; border-radius: 5px;">
                    @error('email') <span style="color:red; font-size: 12px;">{{ $message }}</span> @enderror
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="display:block; color: #634832; margin-bottom: 5px;">Пароль</label>
                    <input type="password" name="password" required 
                           style="width: 100%; padding: 10px; border: 1px solid #d1bfa7; border-radius: 5px;">
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="font-size: 14px; color: #888; cursor: pointer;">
                        <input type="checkbox" name="remember"> Запомнить меня
                    </label>
                </div>

                <div>
                    <button type="submit" class="btn-primary" style="width: 100%; border: none; padding: 12px; cursor: pointer;">
                        Войти
                    </button>
                </div>

                <div style="text-align: center; margin-top: 15px;">
                    <a href="{{ route('register') }}" style="color: #b99778; font-size: 14px;">Еще нет аккаунта? Регистрация</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection