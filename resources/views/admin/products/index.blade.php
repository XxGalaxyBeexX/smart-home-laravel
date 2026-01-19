@extends('layouts.main')

@section('title', 'Админка: товары')

@section('content')
<section class="admin-page">
  <div class="admin-head">
    <h2>Админка: товары</h2>
    <a class="admin-btn" href="{{ route('admin.products.create') }}">+ Добавить товар</a>
  </div>

  @if(session('ok'))
    <div class="admin-note">{{ session('ok') }}</div>
  @endif

  <div class="admin-table">
    <div class="admin-row admin-row--head">
      <div>ID</div>
      <div>Название</div>
      <div>Категория</div>
      <div>Цена</div>
      <div>Склад</div>
      <div>Действия</div>
    </div>

    @foreach($products as $p)
      <div class="admin-row">
        <div>{{ $p->id }}</div>
        <div class="admin-name">{{ $p->name }}</div>
        <div>{{ $p->category?->name }}</div>
        <div>{{ number_format($p->price, 0, '', ' ') }} ₽</div>
        <div>{{ $p->in_stock ? 'в наличии' : 'нет' }}</div>
<div class="admin-actions">
  {{-- КНОПКА "КАРТОЧКА" (открывает страницу товара на сайте) --}}
  <a class="admin-btn" href="{{ route('product.show', $p->id) }}" target="_blank">
    Карточка
  </a>

  <a class="admin-btn" href="{{ route('admin.products.edit', $p) }}">
    Редактировать
  </a>

  <form method="POST" action="{{ route('admin.products.destroy', $p) }}" style="display:inline;">
    @csrf
    @method('DELETE')
    <button class="admin-btn" type="submit" onclick="return confirm('Удалить товар?')">
      Удалить
    </button>
  </form>
</div>
    @endforeach
  </div>

  <div class="admin-paginate">
    {{ $products->links() }}
  </div>
</section>
@endsection
