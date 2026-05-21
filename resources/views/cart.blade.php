@extends('layouts.app')

@section('content')

<section style="background: #fdfbf7; padding: 50px 0; border-bottom: 1px solid #f2ede7; text-align: center;">
    <div class="container">
        <h1 style="font-family: 'Segoe UI', sans-serif; font-weight: 700; color: #4b3832;">Ваша корзина</h1>
        <p style="color: #b99778; font-weight: 500; text-transform: uppercase; letter-spacing: 1px; font-size: 0.9rem;">Проверьте выбранные книги и напитки</p>
    </div>
</section>

<section style="padding: 60px 0; background: white;">
    <div class="container">
        @if($cartItems->count() > 0)
            <div style="display: flex; gap: 50px; flex-wrap: wrap; align-items: flex-start;">
                
                <div style="flex: 2; min-width: 350px;">
                    <div style="display: flex; flex-direction: column; gap: 20px;">
                        @foreach($cartItems as $item)
                        <div style="display: flex; align-items: center; justify-content: space-between; padding: 20px; border: 1px solid #eaddcf; border-radius: 16px; background: white;">
                            
                            <div style="display: flex; align-items: center; gap: 20px;">
                                @if($item->image)
                                    <img src="{{ $item->image }}" style="width: 70px; height: 70px; object-fit: cover; border-radius: 10px;">
                                @else
                                    <div style="width: 70px; height: 70px; background: #faf8f6; display: flex; align-items: center; justify-content: center; border-radius: 10px; color: #b99778;">
                                        <i class="fas fa-coffee fa-lg"></i>
                                    </div>
                                @endif
                                <div>
                                    <h3 style="font-size: 1.1rem; color: #4b3832; margin-bottom: 5px;">{{ $item->name }}</h3>
                                    <span style="color: #b99778; font-weight: 600;">{{ number_format($item->price) }} ₽</span>
                                </div>
                            </div>

                            <div style="display: flex; align-items: center; gap: 30px;">
                                <span style="font-size: 1.1rem; font-weight: bold; color: #4b3832;">{{ $item->quantity }} шт.</span>
                                
                                <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background: none; border: none; color: #e53e3e; cursor: pointer; font-size: 1.1rem;">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>

                        </div>
                        @endforeach
                    </div>
                </div>

                <div style="flex: 1; min-width: 300px; background: #faf8f6; padding: 30px; border-radius: 24px; border: 1px solid #eaddcf;">
                    <h3 style="font-family: 'Segoe UI', sans-serif; font-weight: 600; color: #4b3832; margin-bottom: 20px;">Итог корзины</h3>
                    
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; padding-bottom: 15px; border-bottom: 1px dashed #eaddcf;">
                        <span style="color: #6d635b; font-weight: 500;">Сумма товаров:</span>
                        <strong style="font-size: 1.4rem; color: #4b3832;">{{ number_format($totalAmount) }} ₽</strong>
                    </div>

                    <a href="{{ route('order.show') }}" class="btn btn-dark" style="display: block; text-align: center; padding: 14px; border-radius: 12px; font-weight: 600; text-decoration: none; font-size: 1rem;">
                        Перейти к оформлению
                    </a>
                </div>

            </div>
        @else
            <div style="text-align: center; padding: 60px 0;">
                <i class="fas fa-shopping-basket" style="font-size: 4rem; color: #eaddcf; margin-bottom: 20px;"></i>
                <h2 style="color: #4b3832; margin-bottom: 10px;">Ваша корзина пока пуста</h2>
                <p style="color: #888; margin-bottom: 25px;">Загляните в наше меню, чтобы выбрать что-нибудь вкусное!</p>
                <a href="/menu" class="btn btn-dark" style="display: inline-block; padding: 12px 28px; text-decoration: none; border-radius: 30px;">В меню кофейни</a>
            </div>
        @endif
    </div>
</section>

@endsection