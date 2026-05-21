@extends('layouts.app')

@section('content')

<section style="background: #fdfbf7; padding: 50px 0; border-bottom: 1px solid #f2ede7; text-align: center;">
    <div class="container">
        <h1 style="font-family: 'Segoe UI', sans-serif; font-weight: 700; color: #4b3832;">Оформление заказа</h1>
        <p style="color: #b99778; font-weight: 500; text-transform: uppercase; letter-spacing: 1px; font-size: 0.9rem;">Финальный шаг к вашему вкусному кофе</p>
    </div>
</section>

<section style="padding: 60px 0; background: white;">
    <div class="container">
        <form action="{{ route('order.store') }}" method="POST" style="display: flex; gap: 50px; flex-wrap: wrap; align-items: flex-start;">
            @csrf
            
            <div style="flex: 2; min-width: 350px;">
                <h2 style="font-family: 'Segoe UI', sans-serif; font-weight: 600; color: #4b3832; margin-bottom: 20px;">Данные получателя</h2>
                
                @if(session('error'))
                    <div style="background: #fde8e8; color: #e53e3e; padding: 15px; border-radius: 12px; margin-bottom: 20px;">
                        {{ session('error') }}
                    </div>
                @endif

                <div style="margin-bottom: 30px;">
                    <label style="display: block; margin-bottom: 10px; color: #6d635b; font-weight: 600;">Способ получения</label>
                    <div style="display: flex; gap: 20px;">
                        <label style="flex: 1; padding: 15px; border: 2px solid #b99778; border-radius: 12px; display: flex; align-items: center; gap: 10px; cursor: pointer; background: #faf8f6;">
                            <input type="radio" name="delivery_type" value="pickup" checked id="type-pickup" style="accent-color: #4b3832;">
                            <div>
                                <strong style="display: block; color: #4b3832;">Самовывоз</strong>
                                <small style="color: #888;">Пушкинская, 202 (Бесплатно)</small>
                            </div>
                        </label>
                        <label style="flex: 1; padding: 15px; border: 1px solid #eaddcf; border-radius: 12px; display: flex; align-items: center; gap: 10px; cursor: pointer;">
                            <input type="radio" name="delivery_type" value="delivery" id="type-delivery" style="accent-color: #4b3832;">
                            <div>
                                <strong style="display: block; color: #4b3832;">Доставка</strong>
                                <small style="color: #888;">Курьером по городу</small>
                            </div>
                        </label>
                    </div>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; color: #6d635b; font-weight: 500;">Контактный телефон *</label>
                    <input type="text" name="phone" value="{{ $user->phone ?? '' }}" placeholder="+7 (___) ___-__-__" required style="width: 100%; padding: 12px; border: 1px solid #eaddcf; border-radius: 10px;">
                </div>

                <div id="address-block" style="margin-bottom: 20px; display: none;">
                    <label style="display: block; margin-bottom: 8px; color: #6d635b; font-weight: 500;">Адрес доставки *</label>
                    <textarea name="address" placeholder="Улица, дом, квартира..." rows="3" style="width: 100%; padding: 12px; border: 1px solid #eaddcf; border-radius: 10px; resize: none;">{{ $user->address ?? '' }}</textarea>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; color: #6d635b; font-weight: 500;">Комментарий к заказу</label>
                    <textarea name="comment" placeholder="Например: кофе погорячее / код домофона..." rows="3" style="width: 100%; padding: 12px; border: 1px solid #eaddcf; border-radius: 10px; resize: none;"></textarea>
                </div>
            </div>

            <div style="flex: 1; min-width: 300px; background: #faf8f6; padding: 30px; border-radius: 24px; border: 1px solid #eaddcf;">
                <h3 style="font-family: 'Segoe UI', sans-serif; font-weight: 600; color: #4b3832; margin-bottom: 20px; border-bottom: 1px solid #eaddcf; padding-bottom: 10px;">Ваш заказ</h3>
                
                <div style="display: flex; flex-direction: column; gap: 15px; margin-bottom: 20px; max-height: 240px; overflow-y: auto; padding-right: 5px;">
                    @foreach($cartItems as $item)
                    <div style="display: flex; justify-content: space-between; align-items: center; font-size: 0.95rem;">
                        <span style="color: #4b3832; font-weight: 500;">{{ $item->name }} <span style="color: #b99778; font-weight: 400;">x{{ $item->quantity }}</span></span>
                        <span style="color: #4b3832; font-weight: 600;">{{ number_format($item->price * $item->quantity) }} ₽</span>
                    </div>
                    @endforeach
                </div>

                <div style="border-top: 1px dashed #eaddcf; padding-top: 15px; margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-size: 1.1rem; font-weight: 600; color: #6d635b;">Итого к оплате:</span>
                    <span style="font-size: 1.5rem; font-weight: 700; color: #4b3832;">{{ number_format($totalAmount) }} ₽</span>
                </div>

                <button type="submit" class="btn btn-dark" style="width: 100%; padding: 14px; border-radius: 12px; font-weight: 600; font-size: 1rem; border: none; cursor: pointer;">
                    Подтвердить заказ
                </button>
            </div>
        </form>
    </div>
</section>

<script>
    const pickupRadio = document.getElementById('type-pickup');
    const deliveryRadio = document.getElementById('type-delivery');
    const addressBlock = document.getElementById('address-block');

    function toggleAddress() {
        if (deliveryRadio.checked) {
            addressBlock.style.display = 'block';
            addressBlock.querySelector('textarea').setAttribute('required', 'required');
            deliveryRadio.parentElement.style.border = '2px solid #b99778';
            deliveryRadio.parentElement.style.background = '#faf8f6';
            pickupRadio.parentElement.style.border = '1px solid #eaddcf';
            pickupRadio.parentElement.style.background = 'transparent';
        } else {
            addressBlock.style.display = 'none';
            addressBlock.querySelector('textarea').removeAttribute('required');
            pickupRadio.parentElement.style.border = '2px solid #b99778';
            pickupRadio.parentElement.style.background = '#faf8f6';
            deliveryRadio.parentElement.style.border = '1px solid #eaddcf';
            deliveryRadio.parentElement.style.background = 'transparent';
        }
    }

    pickupRadio.addEventListener('change', toggleAddress);
    deliveryRadio.addEventListener('change', toggleAddress);
</script>

@endsection