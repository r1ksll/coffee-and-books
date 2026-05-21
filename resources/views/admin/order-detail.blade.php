@extends('layouts.app')

@section('content')
<div class="container" style="padding: 100px 0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h1 style="font-size: 2rem;">Заказ №{{ $order->order_number }}</h1>
        <a href="/admin/orders" style="background: #111; color: white; padding: 10px 20px; border-radius: 40px; text-decoration: none;">← Назад</a>
    </div>
    
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
        <div style="background: white; border: 1px solid #e0e0e0; border-radius: 16px; padding: 20px;">
            <h3 style="margin-bottom: 20px;">Информация о заказе</h3>
            <p><strong>Статус:</strong> 
                <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('PUT')
                    <select name="status" onchange="this.form.submit()" style="padding: 4px 8px; border-radius: 20px;">
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Ожидает</option>
                        <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>Подтвержден</option>
                        <option value="preparing" {{ $order->status == 'preparing' ? 'selected' : '' }}>Готовится</option>
                        <option value="ready" {{ $order->status == 'ready' ? 'selected' : '' }}>Готов</option>
                        <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Выполнен</option>
                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Отменен</option>
                    </select>
                </form>
            </p>
            <p><strong>Способ получения:</strong> {{ $order->delivery_type == 'pickup' ? 'Самовывоз' : 'Доставка' }}</p>
            @if($order->address)
                <p><strong>Адрес:</strong> {{ $order->address }}</p>
            @endif
            <p><strong>Телефон:</strong> {{ $order->phone }}</p>
            @if($order->comment)
                <p><strong>Комментарий:</strong> {{ $order->comment }}</p>
            @endif
            <p><strong>Дата заказа:</strong> {{ $order->created_at->format('d.m.Y H:i') }}</p>
        </div>
        
        <div style="background: white; border: 1px solid #e0e0e0; border-radius: 16px; padding: 20px;">
            <h3 style="margin-bottom: 20px;">Товары в заказе</h3>
            <table style="width: 100%;">
                @foreach($order->items as $item)
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 8px;">{{ $item->product->name ?? 'Товар удален' }}</td>
                    <td style="padding: 8px;">x{{ $item->quantity }}</td>
                    <td style="padding: 8px;">{{ number_format($item->price * $item->quantity) }} ₽</td>
                </tr>
                @endforeach
                <tr style="font-weight: bold; border-top: 2px solid #ddd;">
                    <td style="padding: 10px;">Итого:</td>
                    <td></td>
                    <td style="padding: 10px;">{{ number_format($order->total_amount) }} ₽</td>
                </tr>
            </table>
        </div>
    </div>
</div>
@endsection