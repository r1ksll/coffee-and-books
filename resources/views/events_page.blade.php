@extends('layouts.app')

@section('content')
<div class="content-wrapper" style="background: #fdfbf7; padding: 40px 0;">
    <div class="container">
        <h1 style="font-family: serif; color: #4b3832; margin-bottom: 30px; text-align: center;">Наши события</h1>

        @if($events->count() > 0)
            <div class="spisok-events">
                @foreach($events as $item)
                    <div class="event-box" style="background: white; border: 1px solid #eaddcf; border-radius: 12px; margin-bottom: 40px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.03); max-width: 800px; margin-left: auto; margin-right: auto;">
                        
                        <div class="info-inside" style="padding: 25px;">
                            <div style="color: #b99778; font-weight: bold; margin-bottom: 5px; font-size: 0.9rem;">
                                {{ \Carbon\Carbon::parse($item->date)->format('d.m.Y') }} в {{ $item->time }}
                            </div>
                            
                            <h2 style="margin-bottom: 15px; color: #4b3832; font-size: 1.6rem;">{{ $item->title }}</h2>
                            
                            <p style="color: #555; line-height: 1.6; margin-bottom: 15px;">
                                {{ $item->description }}
                            </p>
                            
                            <div style="font-size: 0.9rem; color: #999;">
                                Место встречи: {{ $item->location }}
                            </div>
                        </div>

                        <div class="image-bottom" style="width: 100%; border-top: 1px solid #eee;">
                            <img src="{{ $item->image ?? '/images/default_event.jpg' }}" alt="Баннер события" style="width: 100%; display: block;">
                        </div>

                    </div>
                @endforeach
            </div>
        @else
            <div style="text-align: center; padding: 80px 0;">
                <p style="color: #888;">Пока ничего не планируется, заходите позже!</p>
            </div>
        @endif
    </div>
</div>
@endsection