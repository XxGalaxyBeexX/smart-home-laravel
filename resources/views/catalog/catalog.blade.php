@extends('layouts.main')

@section('content')
<section class="catalog-page">
  <h1 class="catalog-title">Каталог товаров</h1>

  <div class="catalog-wrap">
    {{-- ФИЛЬТРЫ --}}
    <aside class="catalog-filter">
      <div class="filter-title">Фильтр товаров</div>

      <form id="catalogFilterForm" method="GET" action="{{ route('catalog') }}">
        <div class="filter-block">
          <div class="filter-subtitle">По цене</div>
          <div class="filter-price">
            <input class="filter-input" type="number" name="price_from" placeholder="от"
                   value="{{ request('price_from') }}">
            <input class="filter-input" type="number" name="price_to" placeholder="до"
                   value="{{ request('price_to') }}">
          </div>
        </div>

        <div class="filter-block">
          <div class="filter-subtitle">По категориям</div>

          <div class="filter-list">
            @foreach($categories as $cat)
              <label class="filter-item">
                <input
                  type="checkbox"
                  name="categories[]"
                  value="{{ $cat->id }}"
                  {{ in_array($cat->id, $selected ?? []) ? 'checked' : '' }}
                >
                <span>{{ $cat->name }}</span>
              </label>
            @endforeach
          </div>
        </div>

        <button class="filter-btn" type="submit">Применить</button>
        <a class="filter-reset" href="{{ route('catalog') }}">Сбросить</a>
      </form>
    </aside>

    {{-- ТОВАРЫ --}}
    <div class="catalog-grid">
      @forelse($products as $p)
        <article class="p-card">
          <div class="p-top">
            @if(!empty($p->discount))
              <div class="p-discount">-{{ $p->discount }}%</div>
            @endif
            <button class="p-like" type="button" aria-label="like">♡</button>
          </div>

          <img class="p-img" src="{{ $p->image_path ? asset($p->image_path) : '' }}" alt="{{ $p->name }}">

          <div class="p-name">{{ $p->name }}</div>

          <div class="p-price">
            <span class="p-price__new">{{ number_format($p->price, 0, '', ' ') }} ₽</span>
            @if($p->old_price)
              <span class="p-price__old">{{ number_format($p->old_price, 0, '', ' ') }} ₽</span>
            @endif
          </div>

          <div class="p-stock">{{ $p->in_stock ? 'в наличии' : 'нет в наличии' }}</div>

          <form method="POST" action="{{ route('cart.add', $p->id) }}">
            @csrf
            <button class="p-btn" type="submit">В корзину</button>
          </form>
        </article>
      @empty
        <div class="catalog-empty">Товары не найдены по выбранным фильтрам.</div>
      @endforelse

      <div class="catalog-paginate">
        {{ $products->links() }}
      </div>
    </div>
  </div>
</section>


<script>
  (function(){
    const form = document.getElementById('catalogFilterForm');
    if(!form) return;

    const autos = form.querySelectorAll('input[type="checkbox"], input[name="price_from"], input[name="price_to"]');
    autos.forEach(el => {
      el.addEventListener('change', () => form.submit());
    });
  })();
</script>
@endsection
