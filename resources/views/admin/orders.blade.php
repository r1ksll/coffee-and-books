@extends('layouts.app')

@section('content')
<div class="container" style="padding: 100px 0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h1 style="font-size: 2rem;">Управление заказами</h1>
    </div>
    
    @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 12px; border-radius: 8px; margin-bottom: 20px;">{{ session('success') }}</div>
    @endif
    
    <table style="width: 100%; border-collapse: collapse; background: white; border-radius: 16px; overflow: hidden;">
        <thead>
            <tr style="background: #f5f5f5;">
                <th style="padding: 12px; text-align: left;">№ заказа</th>
                <th style="padding: 12px; text-align: left;">Клиент</th>
                <th style="padding: 12px; text-align: left;">Сумма</th>
                <th style="padding: 12px; text-align: left;">Тип</th>
                <th style="padding: 12px; text-align: left;">Статус</th>
                <th style="padding: 12px; text-align: left;">Дата</th>
                <th style="padding: 12px; text-align: left;">Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 12px;">{{ $order->order_number }}</td>
                <td style="padding: 12px;">{{ $order->user->name ?? 'Гость' }}<br><small style="color: #666;">{{ $order->phone }}</small></td>
                <td style="padding: 12px;">{{ number_format($order->total_amount) }} ₽</td>
                <td style="padding: 12px;">{{ $order->delivery_type == 'pickup' ? 'Самовывоз' : 'Доставка' }}</td>
                <td style="padding: 12px;">
                    <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" style="display: flex; gap: 5px;">
                        @csrf
                        @method('PUT')
                        <select name="status" onchange="this.form.submit()" style="padding: 4px 8px; border-radius: 20px; border: 1px solid #ddd;">
                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Ожидает</option>
                            <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>Подтвержден</option>
                            <option value="preparing" {{ $order->status == 'preparing' ? 'selected' : '' }}>Готовится</option>
                            <option value="ready" {{ $order->status == 'ready' ? 'selected' : '' }}>Готов</option>
                            <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Выполнен</option>
                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Отменен</option>
                        </select>
                    </form>
                </td>
                <td style="padding: 12px;">{{ $order->created_at->format('d.m.Y H:i') }}</td>
                <td style="padding: 12px;">
                    <a href="/admin/orders/{{ $order->id }}" style="color: #007bff; text-decoration: none;">Подробнее</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div style="margin-top: 30px;">{{ $orders->links() }}</div>
</div>
@endsection