@extends('layouts.app')

@section('content')
<div class="container" style="padding: 100px 0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h1 style="font-size: 2rem;">Управление товарами</h1>
        <a href="/admin/products/create" style="background: #111; color: white; padding: 10px 20px; border-radius: 40px; text-decoration: none;">+ Добавить товар</a>
    </div>
    
    @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 12px; border-radius: 8px; margin-bottom: 20px;">{{ session('success') }}</div>
    @endif
    
    <table style="width: 100%; border-collapse: collapse; background: white; border-radius: 16px; overflow: hidden;">
        <thead>
            <tr style="background: #f5f5f5;">
                <th style="padding: 12px; text-align: left;">ID</th>
                <th style="padding: 12px; text-align: left;">Фото</th>
                <th style="padding: 12px; text-align: left;">Название</th>
                <th style="padding: 12px; text-align: left;">Категория</th>
                <th style="padding: 12px; text-align: left;">Цена</th>
                <th style="padding: 12px; text-align: left;">Статус</th>
                <th style="padding: 12px; text-align: left;">Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 12px;">{{ $product->id }}</td>
                <td style="padding: 12px;">
                    @if($product->image)
                        <img src="{{ $product->image }}" style="width: 40px; height: 40px; object-fit: cover; border-radius: 8px;">
                    @else
                        <div style="width: 40px; height: 40px; background: #eee; border-radius: 8px;"></div>
                    @endif
                </td>
                <td style="padding: 12px;">{{ $product->name }}</td>
                <td style="padding: 12px;">{{ $product->category->name ?? '-' }}</td>
                <td style="padding: 12px;">{{ number_format($product->price) }} ₽</td>
                <td style="padding: 12px;">
                    <span style="background: {{ $product->is_active ? '#d4edda' : '#f8d7da' }}; padding: 4px 8px; border-radius: 20px; font-size: 0.75rem;">
                        {{ $product->is_active ? 'Активен' : 'Неактивен' }}
                    </span>
                </td>
                <td style="padding: 12px;">
                    <a href="/admin/products/{{ $product->id }}/edit" style="margin-right: 10px; color: #007bff;">Редакт.</a>
                    <form action="/admin/products/{{ $product->id }}" method="POST" style="display: inline;" onsubmit="return confirm('Удалить?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background: none; border: none; color: #dc3545; cursor: pointer;">Удалить</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div style="margin-top: 30px;">{{ $products->links() }}</div>
</div>
@endsection