@extends('layouts.app')

@section('content')

<section class="top-reviews-header" style="background: #fdfbf7; padding: 60px 0; border-bottom: 1px solid #f2ede7; text-align: center;">
    <div class="container">
        <h1 style="font-family: 'Segoe UI', Roboto, sans-serif; font-weight: 700; font-size: 2.8rem; color: #4b3832; margin-bottom: 10px;">Отзывы гостей</h1>
        <p style="color: #b99778; font-size: 1.1rem; font-weight: 500; text-transform: uppercase; letter-spacing: 1px;">Мнение наших читателей и кофеманов</p>
    </div>
</section>

<section class="reviews-main-section" style="padding: 80px 0; background: white;">
    <div class="container" style="display: flex; gap: 50px; flex-wrap: wrap; align-items: flex-start;">
        
        <div class="reviews-list-box" style="flex: 2; min-width: 350px;">
            <h2 style="font-family: 'Segoe UI', sans-serif; font-weight: 700; color: #4b3832;">Что о нас говорят</h2>
            <div class="divider" style="margin-left: 0; margin-bottom: 30px;"></div>

            @if(session('success'))
                <div style="background: #e8f5e9; color: #2e7d32; padding: 15px; border-radius: 12px; margin-bottom: 20px; font-weight: 500;">
                    {{ session('success') }}
                </div>
            @endif

            @if($reviews->count() > 0)
                <div class="grid-reviews-page" style="display: flex; flex-direction: column; gap: 20px;">
                    @foreach($reviews as $review)
                    <div class="review-card" style="background: #faf8f6; padding: 25px; border-radius: 20px; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.02); width: 100%;">
                        <div class="stars" style="color: #b99778; font-size: 1.2rem; margin-bottom: 10px;">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $review->rating) ★ @else ☆ @endif
                            @endfor
                        </div>
                        <p style="font-style: italic; color: #4b3832; line-height: 1.6; font-size: 1.05rem; margin-bottom: 15px;">
                            «{{ $review->comment }}»
                        </p>
                        <p class="author" style="font-weight: 600; color: #b99778; text-align: right; margin: 0;">
                            — {{ $review->user->name ?? 'Гость кофейни' }}
                        </p>
                    </div>
                    @endforeach
                </div>

                <div class="pagination-box" style="margin-top: 40px;">
                    {{ $reviews->links() }}
                </div>
            @else
                <div class="empty-box" style="text-align: center; padding: 50px 0; border: 2px dashed #eaddcf; border-radius: 20px;">
                    <i class="fas fa-comment-dots" style="font-size: 3rem; color: #eaddcf; margin-bottom: 15px;"></i>
                    <p style="color: #888;">Вы будете первым, кто оставит здесь отзыв!</p>
                </div>
            @endif
        </div>

        <div class="review-form-box" style="flex: 1; min-width: 300px; background: #faf8f6; padding: 30px; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); position: sticky; top: 20px;">
            <h3 style="font-family: 'Segoe UI', sans-serif; font-weight: 700; color: #4b3832; margin-bottom: 20px;">Оставить отзыв</h3>
            
            @auth
                <form action="{{ route('reviews.store') }}" method="POST">
                    @csrf
                    
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; color: #6d635b; font-weight: 500;">Ваша оценка</label>
                        <select name="rating" required style="width: 100%; padding: 12px; border: 1px solid #eaddcf; border-radius: 10px; background: white; font-family: sans-serif;">
                            <option value="5">⭐⭐⭐⭐⭐ (Отлично)</option>
                            <option value="4">⭐⭐⭐⭐ (Хорошо)</option>
                            <option value="3">⭐⭐⭐ (Нормально)</option>
                            <option value="2">⭐⭐ (Плохо)</option>
                            <option value="1">⭐ (Ужасно)</option>
                        </select>
                    </div>

                    <div style="margin-bottom: 25px;">
                        <label style="display: block; margin-bottom: 8px; color: #6d635b; font-weight: 500;">Ваши впечатления</label>
                        <textarea name="comment" rows="5" placeholder="Поделитесь мнением о кофе или книгах..." required style="width: 100%; padding: 12px; border: 1px solid #eaddcf; border-radius: 10px; font-family: sans-serif; resize: none;"></textarea>
                    </div>

                    <button type="submit" class="btn btn-dark" style="width: 100%; padding: 14px; border-radius: 10px; font-weight: 600; border: none; cursor: pointer;">
                        Отправить
                    </button>
                </form>
            @else
                <div style="text-align: center; padding: 20px 0;">
                    <i class="fas fa-lock" style="font-size: 2rem; color: #b99778; margin-bottom: 15px;"></i>
                    <p style="color: #6d635b; font-size: 0.95rem; line-height: 1.5; margin-bottom: 20px;">
                        Писать отзывы могут только зарегистрированные гости кофейни.
                    </p>
                    <a href="{{ route('login') }}" class="btn btn-dark" style="display: inline-block; padding: 10px 20px; text-decoration: none; font-size: 0.9rem;">Войти на сайт</a>
                </div>
            @endauth
        </div>

    </div>
</section>

@endsection