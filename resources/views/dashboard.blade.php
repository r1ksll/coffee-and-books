@extends('layouts.app')

@section('content')
<section class="user-cabinet" style="padding: 60px 0; background: #fdfbf7; min-height: 85vh;">
    <div class="container">
        <h1 style="color: #4b3832; margin-bottom: 30px; font-family: serif;">Личный кабинет</h1>

        <div class="cabinet-grid" style="display: flex; gap: 30px; flex-wrap: wrap;">
            
            <div class="user-info-card" style="flex: 1; min-width: 280px; background: white; padding: 25px; border-radius: 12px; height: fit-content; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                <h3 style="margin-bottom: 15px; border-bottom: 1px solid #eee; padding-bottom: 10px;">Профиль</h3>
                <p><strong>Имя:</strong> {{ auth()->user()->name }}</p>
                <p><strong>E-mail:</strong> {{ auth()->user()->email }}</p>
                <p><strong>Телефон:</strong> {{ auth()->user()->phone ?? 'не указан' }}</p>
                
                <form method="POST" action="{{ route('logout') }}" style="margin-top: 20px;">
                    @csrf
                    <button type="submit" style="background: none; border: none; color: #b99778; cursor: pointer; text-decoration: underline; padding: 0;">Выйти из аккаунта</button>
                </form>
            </div>

            <div class="orders-history" style="flex: 3; min-width: 350px;">
                <h3 style="margin-bottom: 20px; color: #4b3832;">История ваших заказов</h3>

                @if($orders->count() > 0)
                    @foreach($orders as $order)
                    <div class="order-item" style="background: white; padding: 20px; border-radius: 10px; margin-bottom: 15px; border: 1px solid #eaddcf; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <span style="font-weight: 700; color: #b99778;">Заказ №{{ $order->order_number }}</span>
                            <div style="font-size: 0.85rem; color: #888;">{{ \Carbon\Carbon::parse($order->created_at)->format('d.m.Y H:i') }}</div>
                            <div style="margin-top: 5px;">Статус: 
                                <span style="background: #f1f1f1; padding: 2px 8px; border-radius: 4px; font-size: 0.8rem;">
                                    @if($order->status == 'pending') Ожидает @else Завершен @endif
                                </span>
                            </div>
                        </div>
                        
                        <div style="text-align: right;">
                            <div style="font-weight: 700; font-size: 1.1rem; margin-bottom: 10px;">{{ $order->total_amount }} ₽</div>
                            <form action="/reorder/{{ $order->id }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-primary" style="padding: 8px 15px; font-size: 0.85rem; border: none; cursor: pointer;">
                                    Повторить заказ
                                </button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div style="background: white; padding: 40px; text-align: center; border-radius: 12px; border: 2px dashed #eaddcf;">
                        <p style="color: #888;">Вы еще не делали заказов. Самое время попробовать наш кофе!</p>
                        <a href="/menu" style="color: #b99778; font-weight: 700;">Перейти в меню →</a>
                    </div>
                @endif
            </div>

        </div>
    </div>
</section>
@endsection