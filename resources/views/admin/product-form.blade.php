@extends('layouts.app')

@section('content')
<div class="container" style="padding: 100px 0;">
    <h1 style="font-size: 2rem; margin-bottom: 30px;">{{ isset($product) ? 'Редактировать товар' : 'Добавить товар' }}</h1>
    
    <form action="{{ isset($product) ? route('admin.products.update', $product->id) : route('admin.products.store') }}" method="POST" style="max-width: 600px;">
        @csrf
        @if(isset($product)) @method('PUT') @endif
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px;">Название *</label>
            <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px;">Slug (URL)</label>
            <input type="text" name="slug" value="{{ old('slug', $product->slug ?? '') }}" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
            <small style="color: #666;">Пример: cappuccino, latte, cheesecake</small>
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px;">Категория *</label>
            <select name="category_id" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ (isset($product) && $product->category_id == $category->id) ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px;">Описание</label>
            <textarea name="description" rows="5" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">{{ old('description', $product->description ?? '') }}</textarea>
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px;">Цена *</label>
            <input type="number" name="price" step="0.01" value="{{ old('price', $product->price ?? '') }}" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px;">Ссылка на картинку</label>
            <input type="text" name="image" id="image_url" value="{{ old('image', $product->image ?? '') }}" placeholder="/images/название.jpg" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
            <small style="color: #666;">Картинки хранятся в папке public/images/</small>
            
            
            <div id="image_preview" style="margin-top: 15px; {{ isset($product) && $product->image ? '' : 'display: none;' }}">
                <p style="margin-bottom: 5px;">Предпросмотр:</p>
                <img id="preview_img" src="{{ isset($product) && $product->image ? $product->image : '' }}" style="max-width: 200px; border-radius: 8px; border: 1px solid #ddd;">
            </div>
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: flex; align-items: center; gap: 10px;">
                <input type="checkbox" name="is_new" value="1" {{ (isset($product) && $product->is_new) ? 'checked' : '' }}>
                <span>Новинка</span>
            </label>
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: flex; align-items: center; gap: 10px;">
                <input type="checkbox" name="is_active" value="1" {{ (isset($product) && $product->is_active) ? 'checked' : 'checked' }}>
                <span>Активен</span>
            </label>
        </div>
        
        
        
        <button type="submit" style="background: #111; color: white; padding: 12px 24px; border: none; border-radius: 40px; cursor: pointer;">Сохранить</button>
        <a href="/admin/products" style="margin-left: 10px; padding: 12px 24px; border: 1px solid #ddd; border-radius: 40px; text-decoration: none; color: #666;">Отмена</a>
    </form>
</div>

<script>
    const imageInput = document.getElementById('image_url');
    const previewDiv = document.getElementById('image_preview');
    const previewImg = document.getElementById('preview_img');
    
    imageInput.addEventListener('input', function() {
        const url = this.value.trim();
        if (url) {
            previewImg.src = url;
            previewDiv.style.display = 'block';
        } else {
            previewDiv.style.display = 'none';
        }
    });
</script>
@endsection