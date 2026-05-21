@extends('layouts.app')

@section('content')

<section class="top-contacts-header" style="background: #fdfbf7; padding: 60px 0; border-bottom: 1px solid #f2ede7; text-align: center;">
    <div class="container">
        <h1 style="font-family: 'Segoe UI', Roboto, sans-serif; font-weight: 700; font-size: 2.8rem; color: #4b3832; margin-bottom: 10px;">Контакты</h1>
        <p style="color: #b99778; font-size: 1.1rem; font-weight: 500; text-transform: uppercase; letter-spacing: 1px;">Всегда рады гостям и открыты для общения</p>
    </div>
</section>

<section class="contacts" style="padding: 80px 0; background: white;">
    <div class="container">
        <div class="contact-wrap" style="display: flex; gap: 50px; flex-wrap: wrap; align-items: flex-start;">
            
            <div class="contact-info" style="flex: 1; min-width: 300px;">
                <h2 style="font-family: 'Segoe UI', sans-serif; font-weight: 700; color: #4b3832; margin-bottom: 10px;">Как нас найти</h2>
                <div class="divider" style="margin-left: 0; margin-bottom: 30px;"></div>
                
                <div class="contact-details-list" style="display: flex; flex-direction: column; gap: 25px;">
                    
                    <div class="contact-item" style="display: flex; align-items: center; gap: 15px;">
                        <div style="background: #faf8f6; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #b99778; font-size: 1.2rem;">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <strong style="display: block; color: #4b3832; font-size: 0.9rem; text-transform: uppercase; color: #b99778;">Наш адрес</strong>
                            <span style="font-size: 1.1rem; color: #555;">Ижевск, Пушкинская улица, 202</span>
                        </div>
                    </div>

                    <div class="contact-item" style="display: flex; align-items: center; gap: 15px;">
                        <div style="background: #faf8f6; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #b99778; font-size: 1.2rem;">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <strong style="display: block; color: #4b3832; font-size: 0.9rem; text-transform: uppercase; color: #b99778;">Режим работы</strong>
                            <span style="font-size: 1.1rem; color: #555; display: block;">Будни: 08:00 — 22:00</span>
                            <span style="font-size: 1.1rem; color: #555; display: block;">Выходные: 09:00 — 23:00</span>
                        </div>
                    </div>

                    <div class="contact-item" style="display: flex; align-items: center; gap: 15px;">
                        <div style="background: #faf8f6; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #b99778; font-size: 1.2rem;">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div>
                            <strong style="display: block; color: #4b3832; font-size: 0.9rem; text-transform: uppercase; color: #b99778;">Телефон</strong>
                            <span style="font-size: 1.1rem; color: #555;">{{ $phone->value ?? '+7 (999) 123-45-67' }}</span>
                        </div>
                    </div>

                    <div class="contact-item" style="display: flex; align-items: center; gap: 15px;">
                        <div style="background: #faf8f6; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #b99778; font-size: 1.2rem;">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <strong style="display: block; color: #4b3832; font-size: 0.9rem; text-transform: uppercase; color: #b99778;">Электронная почта</strong>
                            <span style="font-size: 1.1rem; color: #555;">info@coffeeandbooks.ru</span>
                        </div>
                    </div>

                </div>
            </div>

            <div class="map" style="flex: 1; min-width: 350px; height: 450px; border-radius: 24px; overflow: hidden; box-shadow: 0 15px 35px rgba(75, 56, 50, 0.08);">
                <iframe src="https://yandex.ru/map-widget/v1/?ll=53.212083,56.851838&z=17&l=map&pt=53.212083,56.851838,pmrdl" width="100%" height="100%" frameborder="0" allowfullscreen style="display: block;"></iframe>
            </div>

        </div>
    </div>
</section>



@endsection