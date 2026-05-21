@extends('layouts.app')

@section('content')
<div class="container" style="padding: 100px 0 60px;">
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 50px; align-items: start;">
        
        <div>
            @if($product->image)
                <img src="{{ $product->image }}" alt="{{ $product->name }}" style="width: 100%; border-radius: 20px;">
            @else
                <div style="width: 100%; height: 400px; background: #f5f5f5; display: flex; align-items: center; justify-content: center; border-radius: 20px;">
                    <i class="fas fa-image fa-3x" style="color: #ccc;"></i>
                </div>
            @endif
        </div>
        
        <div>
            @if($product->is_new)
                <span style="display: inline-block; background: #111; color: white; font-size: 0.75rem; padding: 4px 12px; border-radius: 20px; margin-bottom: 15px;">Новинка</span>
            @endif
            <h1 style="font-size: 2rem; margin-bottom: 15px;">{{ $product->name }}</h1>
            <p style="color: #666; line-height: 1.6; margin-bottom: 20px;">{{ $product->description }}</p>
            <div style="font-size: 1.8rem; font-weight: 700; margin-bottom: 30px;">{{ number_format($product->price) }} ₽</div>
            
            <div style="display: flex; gap: 15px;">
                <button class="add-to-cart" style="background: #111; color: white; border: none; padding: 14px 30px; border-radius: 40px; cursor: pointer; font-size: 1rem;">
                    Добавить в корзину
                </button>
                <a href="/menu" style="background: transparent; border: 1px solid #111; color: #111; padding: 14px 30px; border-radius: 40px; text-decoration: none;">
                    Назад к меню
                </a>
            </div>
        </div>
        
    </div>
</div>

<script>
    document.querySelector('.add-to-cart')?.addEventListener('click', function() {
        alert('Товар добавлен в корзину');
    });
</script>
@endsection