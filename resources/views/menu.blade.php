@extends('layouts.app')

@section('content')
<div class="container" style="padding: 100px 0 60px;">
    
    <h1 style="font-size: 2.5rem; text-align: center; margin-bottom: 10px;">Наше меню</h1>
    <p style="text-align: center; color: #666; margin-bottom: 40px;">Кофе, чай, десерты и выпечка</p>
    <div style="width: 60px; height: 3px; background: #111; margin: 0 auto 50px auto;"></div>
    
  
    <form method="GET" action="/menu" style="margin-bottom: 50px;">
        <div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
            
            <select name="category" onchange="this.form.submit()" style="padding: 10px 20px; border: 1px solid #ddd; border-radius: 40px; background: white;">
                <option value="">Все категории</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            
            <select name="price" onchange="this.form.submit()" style="padding: 10px 20px; border: 1px solid #ddd; border-radius: 40px; background: white;">
                <option value="">По цене</option>
                <option value="low" {{ request('price') == 'low' ? 'selected' : '' }}>Сначала дешевле</option>
                <option value="high" {{ request('price') == 'high' ? 'selected' : '' }}>Сначала дороже</option>
            </select>
            
            <label style="display: flex; align-items: center; gap: 8px; padding: 10px 20px; border: 1px solid #ddd; border-radius: 40px; cursor: pointer;">
                <input type="checkbox" name="is_new" value="true" {{ request('is_new') == 'true' ? 'checked' : '' }} onchange="this.form.submit()">
                <span>Новинки</span>
            </label>
            
            @if(request()->anyFilled(['category', 'price', 'is_new']))
                <a href="/menu" style="padding: 10px 20px; border: 1px solid #ddd; border-radius: 40px; text-decoration: none; color: #666;">Сбросить</a>
            @endif
        </div>
    </form>
    
  
    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 30px;">
        @forelse($products as $product)
        <div style="background: white; border: 1px solid #e0e0e0; border-radius: 16px; overflow: hidden; transition: all 0.3s;">
            <a href="/menu/{{ $product->slug }}" style="text-decoration: none; color: inherit;">
                @if($product->image)
                    <img src="{{ $product->image }}" alt="{{ $product->name }}" style="width: 100%; height: 200px; object-fit: cover;">
                @else
                    <div style="width: 100%; height: 200px; background: #f5f5f5; display: flex; align-items: center; justify-content: center; color: #999;">
                        <i class="fas fa-image fa-2x"></i>
                    </div>
                @endif
                
                <div style="padding: 20px;">
                    @if($product->is_new)
                        <span style="display: inline-block; background: #111; color: white; font-size: 0.7rem; padding: 3px 10px; border-radius: 20px; margin-bottom: 10px;">Новинка</span>
                    @endif
                    <h3 style="font-size: 1.1rem; margin-bottom: 8px;">{{ $product->name }}</h3>
                    <p style="color: #666; font-size: 0.85rem; margin-bottom: 12px; line-height: 1.4;">{{ Str::limit($product->description, 60) }}</p>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-size: 1.2rem; font-weight: 700; color: #111;">{{ number_format($product->price) }} ₽</span>
                        <button class="add-to-cart" data-id="{{ $product->id }}" style="background: #111; color: white; border: none; padding: 8px 16px; border-radius: 30px; cursor: pointer; font-size: 0.8rem;">
                            В корзину
                        </button>
                    </div>
                </div>
            </a>
        </div>
        @empty
        <div style="grid-column: span 4; text-align: center; padding: 60px; color: #666;">
            <i class="fas fa-coffee" style="font-size: 3rem; margin-bottom: 15px; opacity: 0.5;"></i>
            <p>Товары не найдены</p>
        </div>
        @endforelse
    </div>
    
    <div style="margin-top: 50px;">
        {{ $products->appends(request()->query())->links() }}
    </div>
</div>

<style>
    .add-to-cart:hover {
        background: #333 !important;
    }
    
    nav .pagination {
        display: flex;
        justify-content: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    
    nav .pagination .page-item .page-link {
        padding: 8px 15px;
        border: 1px solid #ddd;
        border-radius: 30px;
        text-decoration: none;
        color: #111;
    }
    
    nav .pagination .active .page-link {
        background: #111;
        border-color: #111;
        color: white;
    }
</style>

<script>
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            const productId = this.getAttribute('data-id');

            fetch('/cart/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}' 
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: 1
                })
            })
            .then(response => {
                if (response.status === 401) {
                    alert('Для добавления товара в корзину необходимо авторизоваться!');
                    window.location.href = '/login';
                    return;
                }
                return response.json();
            })
            .then(data => {
                if (data && data.success) {
                    alert('Товар успешно добавлен в корзину!');
                }
            })
            .catch(error => {
                console.error('Ошибка:', error);
            });
        });
    });
</script>
@endsection