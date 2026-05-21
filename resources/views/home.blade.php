@extends('layouts.app')

@section('content')

<section class="top">
    <div class="container">
        <div class="top-inner">
            <div class="top-text">
                <h1>Кофе и Книги</h1>
                <p>Кофейня с душой и библиотекой. Приходите читать, общаться и наслаждаться лучшим кофе в городе.</p>
                <div class="top-buttons">
                    <a href="/menu" class="btn btn-dark">Смотреть меню</a>
                    <a href="/events" class="btn btn-light">Мероприятия</a>
                </div>
            </div>
            <div class="top-image">
                <img src="/images/2.jpg" alt="Наша кофейня">
            </div>
        </div>
    </div>
</section>

<section class="about">
    <div class="container">
        <h2>О нас</h2>
        <div class="divider"></div>
        <p class="about-text">
            «Кофе и Книги» — это пространство, где можно выпить чашечку отличного кофе и взять с полки любимую книгу. 
            Мы объединили уют кофейни и атмосферу библиотеки. У нас вы можете не только заказать напиток, 
            но и читать наши книги совершенно бесплатно. Проводим книжные клубы, поэтические вечера и встречи с интересными людьми.
        </p>
        
        <div class="features">
            <div class="feature">
                <i class="fas fa-mug-hot"></i>
                <h3>Авторский кофе</h3>
                <p>Зерна из лучших регионов, ручная обжарка</p>
            </div>
            <div class="feature">
                <i class="fas fa-book-open"></i>
                <h3>Библиотека</h3>
                <p>500+ книг бесплатно для наших гостей</p>
            </div>
            <div class="feature">
                <i class="fas fa-calendar-alt"></i>
                <h3>События</h3>
                <p>Книжные встречи и лекции каждую неделю</p>
            </div>
        </div>
    </div>
</section>

<section class="menu-section gray">
    <div class="container">
        <h2>Меню</h2>
        <div class="divider"></div>
        
        @if(isset($newProducts) && $newProducts->count() > 0)
        <div class="product-list">
            @foreach($newProducts as $product)
            <div class="product">
                @if($product->image)
                <img src="{{ $product->image }}" alt="{{ $product->name }}">
                @else
                <div class="no-image">
                    <i class="fas fa-image"></i>
                </div>
                @endif
                <div class="product-info">
                    <h3>{{ $product->name }}</h3>
                    <p>{{ Str::limit($product->description, 60) }}</p>
                    <div class="price">{{ number_format($product->price) }} ₽</div>
                    <button class="cart-btn">В корзину</button>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="empty-box">
            <i class="fas fa-utensils"></i>
            <p>Скоро здесь появится меню</p>
        </div>
        @endif
        
        <div class="center">
            <a href="/menu" class="btn btn-outline-dark">Полное меню →</a>
        </div>
    </div>
</section>

<section class="events">
    <div class="container">
        <h2>Мероприятия</h2>
        <div class="divider"></div>
        
        @if(isset($events) && $events->count() > 0)
        <div class="event-list">
            @foreach($events as $event)
            <div class="event-card">
                <div class="date">{{ \Carbon\Carbon::parse($event->date)->format('d M, H:i') }}</div>
                <h3>{{ $event->title }}</h3>
                <p>{{ Str::limit($event->description, 80) }}</p>
                <a href="/events/{{ $event->slug }}" class="more">Подробнее →</a>
            </div>
            @endforeach
        </div>
        @else
        <div class="empty-box">
            <p>Анонсы мероприятий появятся скоро</p>
        </div>
        @endif
    </div>
</section>

<section class="reviews gray">
    <div class="container">
        <h2>Отзывы гостей</h2>
        <div class="divider"></div>
        
        @if(isset($reviews) && $reviews->count() > 0)
        <div class="review-list">
            @foreach($reviews as $review)
            <div class="review-card">
                <div class="stars">
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= $review->rating) ★ @else ☆ @endif
                    @endfor
                </div>
                <p>«{{ Str::limit($review->comment, 120) }}»</p>
                <p class="author">— {{ $review->user->name ?? 'Аноним' }}</p>
            </div>
            @endforeach
        </div>
        @else
        <div class="empty-box">
            <i class="fas fa-comment-dots"></i>
            <p>Пока нет отзывов</p>
            <a href="/reviews-list" class="more">Оставить отзыв →</a>
        </div>
        @endif
    </div>
</section>

<section class="contacts">
    <div class="container">
        <div class="contact-wrap">
            <div class="contact-info">
                <h3>Как нас найти</h3>
                <div class="contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>Ижевск, Пушкинская улица, 202</span>
                </div>
                <div class="contact-item">
                    <i class="fas fa-clock"></i>
                    <span>Пн-Вс: 09:00 - 22:00</span>
                </div>
                <div class="contact-item">
                    <i class="fas fa-phone-alt"></i>
                    <span>{{ $phone->value ?? '+7 (999) 123-45-67' }}</span>
                </div>
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <span>info@coffeeandbooks.ru</span>
                </div>
                <a href="/contacts" class="btn btn-dark">Подробнее</a>
            </div>
            <div class="map">
                <iframe src="https://yandex.ru/map-widget/v1/?ll=53.212083,56.851838&z=17&l=map&pt=53.212083,56.851838,pmrdl" frameborder="0" allowfullscreen></iframe>
            </div>
        </div>
    </div>
</section>

@endsection