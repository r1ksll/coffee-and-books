@extends('layouts.app')

@section('content')

<section class="top" style="padding: 100px 0; background: #ffffff;">
    <div class="container">
        <div class="top-inner" style="display: flex; align-items: center; gap: 60px; flex-wrap: wrap-reverse;">
            <div class="top-image" style="flex: 1; min-width: 300px;">
                <img src="/images/2.jpg" alt="Наш интерьер" style="border-radius: 30px; box-shadow: 0 15px 30px rgba(0,0,0,0.05);">
            </div>
            <div class="top-text" style="flex: 1; min-width: 300px;">
                <h1 style="font-family: 'Segoe UI', Roboto, sans-serif; font-weight: 700; color: #555;">Наша история</h1>
                <div class="divider" style="margin-left: 0;"></div>
                <p style="font-size: 1.1rem; line-height: 1.8; color: #555;">
                    Проект «Кофе и Книги» вырос из простой мечты: создать в Ижевске место, где время замедляется. 
                    Мы начали с одной полки любимых книг, а сегодня у нас целая библиотека и сотни постоянных гостей.
                </p>
                <p style="font-size: 1.1rem; line-height: 1.8; color: #555; margin-top: 15px;">
                    Здесь аромат свежемолотого зерна встречается с шелестом страниц. Мы верим, что хороший кофе 
                    лучше всего дополняется хорошей историей.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="about gray" style="padding: 80px 0;">
    <div class="container">
        <h2 style="font-family: 'Segoe UI', Roboto, sans-serif; font-weight: 700;">Команда проекта</h2>
        <div class="divider"></div>
        
        @if(isset($team) && $team->count() > 0)
        <div class="product-list" style="display: flex; justify-content: center; gap: 30px; flex-wrap: wrap; margin-top: 40px;">
            @foreach($team as $member)
            <div class="product" style="width: 280px; padding: 0; overflow: hidden; border-radius: 20px; transition: transform 0.3s ease;">
                <div style="height: 250px; overflow: hidden;">
                    <img src="{{ $member->image ?? '/images/team/default.jpg' }}" alt="{{ $member->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div class="product-info" style="padding: 20px; text-align: center;">
                    <h3 style="font-family: 'Segoe UI', sans-serif; font-weight: 700; margin-bottom: 5px;">{{ $member->name }}</h3>
                    <div class="price" style="font-size: 0.9rem; color: #b99778; margin-bottom: 10px; font-weight: 600; text-transform: uppercase;">{{ $member->position }}</div>
                    <p style="font-size: 0.85rem; color: #777; line-height: 1.5;">{{ $member->bio }}</p>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="empty-box">
            <p>Мы скоро познакомим вас с нашей командой</p>
        </div>
        @endif
    </div>
</section>

<section class="contacts" style="padding: 80px 0; background: white;">
    <div class="container">
        <div class="contact-wrap" style="display: flex; gap: 40px; align-items: center;">
            <div class="contact-info" style="flex: 1;">
                <h2 style="font-family: 'Segoe UI', sans-serif; font-weight: 700; text-align: left;">Будем рады встрече</h2>
                <div class="divider" style="margin-left: 0;"></div>
                
                <div style="margin-top: 30px;">
                    <div class="contact-item" style="margin-bottom: 20px;">
                        <i class="fas fa-map-marker-alt" style="color: #b99778; margin-right: 15px;"></i>
                        <span style="font-size: 1.1rem; color: #444;">{{ $settings['address'] ?? 'Ижевск, ул. Пушкинская, 202' }}</span>
                    </div>
                    <div class="contact-item" style="margin-bottom: 20px;">
                        <i class="fas fa-phone-alt" style="color: #b99778; margin-right: 15px;"></i>
                        <span style="font-size: 1.1rem; color: #444;">{{ $settings['phone'] ?? '+7 (999) 999-99-99' }}</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope" style="color: #b99778; margin-right: 15px;"></i>
                        <span style="font-size: 1.1rem; color: #444;">{{ $settings['email'] ?? 'info@coffeeandbooks.ru' }}</span>
                    </div>
                </div>
                
                
            </div>
            
            <div class="map" style="flex: 1; height: 350px; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
                 <iframe src="https://yandex.ru/map-widget/v1/?ll=53.212083,56.851838&z=17&l=map&pt=53.212083,56.851838,pmrdl" width="100%" height="100%" frameborder="0"></iframe>
            </div>
        </div>
    </div>
</section>

@endsection