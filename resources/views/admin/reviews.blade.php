@extends('layouts.app')

@section('content')
<div class="container" style="padding: 100px 0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h1 style="font-size: 2rem;">Управление отзывами</h1>
        <a href="/admin" style="background: #111; color: white; padding: 10px 20px; border-radius: 40px; text-decoration: none;">← Назад</a>
    </div>
    
    @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 12px; border-radius: 8px; margin-bottom: 20px;">{{ session('success') }}</div>
    @endif
    
    <div style="display: flex; flex-direction: column; gap: 20px;">
        @foreach($reviews as $review)
        <div style="background: white; border: 1px solid #e0e0e0; border-radius: 16px; padding: 20px;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap;">
                <div style="flex: 1;">
                    <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 10px; flex-wrap: wrap;">
                        <strong style="font-size: 1.1rem;">{{ $review->user->name ?? 'Аноним' }}</strong>
                        <div style="color: #f5a623;">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $review->rating) ★ @else ☆ @endif
                            @endfor
                        </div>
                        @if(!$review->is_approved)
                            <span style="background: #f0ad4e; color: white; padding: 2px 8px; border-radius: 20px; font-size: 0.7rem;">На модерации</span>
                        @else
                            <span style="background: #5cb85c; color: white; padding: 2px 8px; border-radius: 20px; font-size: 0.7rem;">Одобрен</span>
                        @endif
                        <small style="color: #999;">{{ \Carbon\Carbon::parse($review->created_at)->format('d.m.Y H:i') }}</small>
                    </div>
                    <p style="color: #555; line-height: 1.5;">{{ $review->comment }}</p>
                </div>
                
                <div style="display: flex; gap: 10px; margin-top: 10px;">
                    @if(!$review->is_approved)
                    <form action="{{ route('admin.reviews.approve', $review->id) }}" method="POST">
                        @csrf
                        <button type="submit" style="background: #5cb85c; color: white; border: none; padding: 8px 16px; border-radius: 30px; cursor: pointer;">
                            <i class="fas fa-check"></i> Одобрить
                        </button>
                    </form>
                    @endif
                    
                    <form action="{{ route('admin.reviews.delete', $review->id) }}" method="POST" onsubmit="return confirm('Удалить этот отзыв?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background: #dc3545; color: white; border: none; padding: 8px 16px; border-radius: 30px; cursor: pointer;">
                            <i class="fas fa-trash"></i> Удалить
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    
    <div style="margin-top: 30px;">
        {{ $reviews->links() }}
    </div>
</div>
@endsection