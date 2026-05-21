@extends('layouts.app')

@section('content')
<div class="container" style="padding: 100px 0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h1 style="font-size: 2rem;">Управление мероприятиями</h1>
        <a href="/admin/events/create" style="background: #111; color: white; padding: 10px 20px; border-radius: 40px; text-decoration: none;">+ Добавить мероприятие</a>
    </div>
    
    @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 12px; border-radius: 8px; margin-bottom: 20px;">{{ session('success') }}</div>
    @endif
    
    <table style="width: 100%; border-collapse: collapse; background: white; border-radius: 16px; overflow: hidden;">
        <thead>
            <tr style="background: #f5f5f5;">
                <th style="padding: 12px; text-align: left;">ID</th>
                <th style="padding: 12px; text-align: left;">Название</th>
                <th style="padding: 12px; text-align: left;">Дата</th>
                <th style="padding: 12px; text-align: left;">Время</th>
                <th style="padding: 12px; text-align: left;">Статус</th>
                <th style="padding: 12px; text-align: left;">Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($events as $event)
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 12px;">{{ $event->id }}</td>
                <td style="padding: 12px;">{{ $event->title }}</td>
                <td style="padding: 12px;">{{ \Carbon\Carbon::parse($event->date)->format('d.m.Y') }}</td>
                <td style="padding: 12px;">{{ $event->time }}</td>
                <td style="padding: 12px;">
                    <span style="background: {{ $event->is_active ? '#d4edda' : '#f8d7da' }}; padding: 4px 8px; border-radius: 20px; font-size: 0.75rem;">
                        {{ $event->is_active ? 'Активно' : 'Неактивно' }}
                    </span>
                </td>
                <td style="padding: 12px;">
                    <a href="/admin/events/{{ $event->id }}/edit" style="margin-right: 10px; color: #007bff;">Редакт.</a>
                    <form action="/admin/events/{{ $event->id }}" method="POST" style="display: inline;" onsubmit="return confirm('Удалить?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background: none; border: none; color: #dc3545; cursor: pointer;">Удалить</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div style="margin-top: 30px;">{{ $events->links() }}</div>
</div>
@endsection