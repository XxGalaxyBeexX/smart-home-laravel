@extends('layouts.main')

@section('content')
<section class="admin-page">
  <h2>Редактировать товар #{{ $product->id }}</h2>

  <form class="admin-form" method="POST" action="{{ route('admin.products.update', $product) }}">
    @csrf
    @method('PUT')

    <input class="admin-input" name="name" placeholder="Название"
           value="{{ old('name', $product->name) }}" required>

    <input class="admin-input" name="price" type="number" placeholder="Цена"
           value="{{ old('price', $product->price) }}" required>

    <input class="admin-input" name="old_price" type="number" placeholder="Старая цена (необязательно)"
           value="{{ old('old_price', $product->old_price) }}">

    <input class="admin-input" name="discount" type="number" placeholder="Скидка % (необязательно)"
           value="{{ old('discount', $product->discount) }}">

    <select class="admin-input" name="category_id" required>
      <option value="">Категория</option>
      @foreach($categories as $c)
        <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option>
      @endforeach
    </select>

    <input class="admin-input" name="image_path"
           placeholder="Путь к картинке (пример: images/assets/acsii/acsii1tovarAlice.png)"
           value="{{ old('image_path', $product->image_path) }}">

    <label class="admin-check">
      <input type="checkbox" name="in_stock" {{ old('in_stock', $product->in_stock) ? 'checked' : '' }}>
      <span>В наличии</span>
    </label>

    @if($errors->any())
      <div class="admin-errors">
        @foreach($errors->all() as $e)
          <div>{{ $e }}</div>
        @endforeach
      </div>
    @endif

    <button class="admin-btn" type="submit">Сохранить изменения</button>
    <a class="admin-btn" href="{{ route('admin.products.index') }}">Назад</a>
  </form>
</section>
@endsection
