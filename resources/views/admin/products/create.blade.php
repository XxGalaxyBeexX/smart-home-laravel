@extends('layouts.main')

@section('content')
<section class="admin-page">
  <h2>Добавить товар</h2>

  <form class="admin-form" method="POST" action="{{ route('admin.products.store') }}">
    @csrf

    <input class="admin-input" name="name" placeholder="Название" value="{{ old('name') }}" required>

    <input class="admin-input" name="price" type="number" placeholder="Цена" value="{{ old('price') }}" required>

    <input class="admin-input" name="old_price" type="number" placeholder="Старая цена (необязательно)" value="{{ old('old_price') }}">

    <input class="admin-input" name="discount" type="number" placeholder="Скидка % (необязательно)" value="{{ old('discount') }}">

    <select class="admin-input" name="category_id" required>
      <option value="">Категория</option>
      @foreach($categories as $c)
        <option value="{{ $c->id }}" @selected(old('category_id') == $c->id)>{{ $c->name }}</option>
      @endforeach
    </select>

    <input class="admin-input" name="image_path"
           placeholder="Путь к картинке (пример: images/assets/products/acsii1tovarAlice.png)"
           value="{{ old('image_path') }}">

    <label class="admin-check">
      <input type="checkbox" name="in_stock" {{ old('in_stock', true) ? 'checked' : '' }}>
      <span>В наличии</span>
    </label>

    @if($errors->any())
      <div class="admin-errors">
        @foreach($errors->all() as $e)
          <div>{{ $e }}</div>
        @endforeach
      </div>
    @endif

    <button class="admin-btn" type="submit">Сохранить</button>
  </form>
</section>
@endsection
