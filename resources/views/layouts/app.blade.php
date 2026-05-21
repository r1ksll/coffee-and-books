<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Кофе и Книги - Кофейня с душой</title>
    <meta name="description" content="Кофейня «Кофе и Книги» — уютное место, где можно насладиться ароматным кофе и погрузиться в мир книг.">
    <link rel="stylesheet" href="/css/app.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-top">
                <a href="/" class="logo">КОФЕ & КНИГИ</a>
                <div class="header-actions">
    <a href="/cart">
        <i class="fas fa-shopping-cart"></i>
        <span class="cart-count">0</span>
    </a>
    @auth
        @if(auth()->user()->is_admin)
            <a href="/admin" style="background: #111; color: white; padding: 6px 12px; border-radius: 30px; font-size: 0.8rem; text-decoration: none;">
                <i class="fas fa-cog"></i> Админ
            </a>
        @endif
        <a href="/dashboard"><i class="fas fa-user"></i></a>
        <a href="/logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="fas fa-sign-out-alt"></i>
        </a>
        <form id="logout-form" action="/logout" method="POST" style="display: none;">@csrf</form>
    @else
        <a href="/login"><i class="fas fa-user"></i></a>
    @endauth
    <a href="tel:{{ $phone->value ?? '+7 (999) 999-99-99' }}" class="phone-btn">
        <i class="fas fa-phone-alt"></i> Позвонить
    </a>
</div>
            </div>
            
            <nav class="nav">
                <a href="/">Главная</a>
                <a href="/about_us">О нас</a>
                <a href="/menu">Меню</a>
                <a href="/order">Заказ</a>
                <a href="/events_page">Мероприятия</a>
                <a href="/contacts">Контакты</a>
                <a href="{{ route('reviews.page') }}">Отзывы</a>
            </nav>
        </div>
    </header>

    <main class="main-content">
        @yield('content')
    </main>

    <footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <h4 class="footer-title">КОФЕ & КНИГИ</h4>
                <p class="footer-about">Уютная кофейня, где кофе встречается с книгами.</p>
            </div>
            <div>
                <h4 class="footer-title">Режим работы</h4>
                <p>{{ $settings['work_hours'] ?? 'Пн-Вс: 09:00 - 22:00' }}</p>
                <p><i class="fas fa-map-marker-alt"></i> {{ $settings['address'] ?? 'Ижевск, Пушкинская, 202' }}</p>
            </div>
            <div>
                <h4 class="footer-title">Контакты</h4>
                <p><i class="fas fa-phone-alt"></i> {{ $settings['phone'] ?? '+7 (999) 999-99-99' }}</p>
                <p><i class="fas fa-envelope"></i> {{ $settings['email'] ?? 'info@coffeeandbooks.ru' }}</p>
            </div>
            <div>
                <h4 class="footer-title">Подпишись</h4>
                <form action="/subscribe" method="POST" class="subscribe-form">
                    @csrf
                    <input type="email" name="email" placeholder="Ваш email" class="subscribe-input" required>
                    <button type="submit" class="subscribe-btn">→</button>
                </form>
                <div class="social-links">
                    <a href="#"><i class="fab fa-vk"></i></a>
                </div>
            </div>
        </div>
    </div>
</footer>


@if(session('subscribe_success'))
<div id="subscribeNotification" style="position: fixed; bottom: 20px; right: 20px; background: #111; color: white; padding: 12px 24px; border-radius: 40px; z-index: 9999; box-shadow: 0 4px 12px rgba(0,0,0,0.2);">
    {{ session('subscribe_success') }}
</div>
@endif

@if(session('subscribe_error'))
<div id="subscribeNotification" style="position: fixed; bottom: 20px; right: 20px; background: #f44336; color: white; padding: 12px 24px; border-radius: 40px; z-index: 9999; box-shadow: 0 4px 12px rgba(0,0,0,0.2);">
    {{ session('subscribe_error') }}
</div>
@endif

<script>
    setTimeout(function() {
        var msg = document.getElementById('subscribeNotification');
        if (msg) {
            msg.style.transition = 'opacity 0.5s';
            msg.style.opacity = '0';
            setTimeout(function() {
                msg.remove();
            }, 500);
        }
    }, 3000);
</script>
</body>
</html>