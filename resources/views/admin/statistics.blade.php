@extends('layouts.app')

@section('content')
<div class="container" style="padding: 100px 0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h1 style="font-size: 2rem;">Статистика</h1>
        <a href="/admin" style="background: #111; color: white; padding: 10px 20px; border-radius: 40px; text-decoration: none;">← Назад</a>
    </div>
    
   
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 40px;">
        <div style="background: white; border: 1px solid #e0e0e0; border-radius: 16px; padding: 20px; text-align: center;">
            <h3 style="font-size: 2rem;">{{ $totalUsers }}</h3>
            <p style="color: #666;">Всего пользователей</p>
        </div>
        <div style="background: white; border: 1px solid #e0e0e0; border-radius: 16px; padding: 20px; text-align: center;">
            <h3 style="font-size: 2rem;">{{ $totalOrders }}</h3>
            <p style="color: #666;">Всего заказов</p>
        </div>
        <div style="background: white; border: 1px solid #e0e0e0; border-radius: 16px; padding: 20px; text-align: center;">
            <h3 style="font-size: 2rem;">{{ number_format($totalRevenue) }} ₽</h3>
            <p style="color: #666;">Общая выручка</p>
        </div>
    </div>
    
   
    <div style="background: white; border: 1px solid #e0e0e0; border-radius: 16px; padding: 20px; margin-bottom: 40px;">
        <h3 style="margin-bottom: 20px;">Продажи по месяцам</h3>
        <table style="width: 100%;">
            <thead>
                <tr style="border-bottom: 1px solid #eee;">
                    <th style="text-align: left; padding: 10px;">Месяц</th>
                    <th style="text-align: left; padding: 10px;">Кол-во заказов</th>
                    <th style="text-align: left; padding: 10px;">Сумма</th>
                </tr>
            </thead>
            <tbody>
                @foreach($salesByMonth as $sale)
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 10px;">{{ $sale->month }}</td>
                    <td style="padding: 10px;">{{ $sale->count }}</td>
                    <td style="padding: 10px;">{{ number_format($sale->total) }} ₽</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    
    <div style="background: white; border: 1px solid #e0e0e0; border-radius: 16px; padding: 20px; margin-bottom: 40px;">
        <h3 style="margin-bottom: 20px;">Популярные товары</h3>
        <table style="width: 100%;">
            <thead>
                <tr style="border-bottom: 1px solid #eee;">
                    <th style="text-align: left; padding: 10px;">Товар</th>
                    <th style="text-align: left; padding: 10px;">Продано шт.</th>
                </tr>
            </thead>
            <tbody>
                @foreach($popularProducts as $product)
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 10px;">{{ $product->product->name ?? 'Товар удален' }}</td>
                    <td style="padding: 10px;">{{ $product->total_sold }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
   
    <div style="background: white; border: 1px solid #e0e0e0; border-radius: 16px; padding: 20px;">
        <h3 style="margin-bottom: 20px;">Статусы заказов</h3>
        <div style="display: flex; gap: 20px; flex-wrap: wrap;">
            @foreach($ordersByStatus as $status)
            <div style="text-align: center; min-width: 100px;">
                <div style="font-size: 1.5rem; font-weight: bold;">{{ $status->count }}</div>
                <div style="color: #666; font-size: 0.85rem;">
                    @if($status->status == 'pending') Ожидает
                    @elseif($status->status == 'confirmed') Подтвержден
                    @elseif($status->status == 'preparing') Готовится
                    @elseif($status->status == 'ready') Готов
                    @elseif($status->status == 'completed') Выполнен
                    @else Отменен
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection