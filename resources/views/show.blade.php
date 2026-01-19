@extends('layouts.main')

@section('title', $product->name . ' • SmartHoouse')

@section('content')
<section class="p-page" data-product-page>
  <div class="container">

    <h1 class="p-title">{{ $product->name }}</h1>

    <div class="p-grid">


      <div class="p-left">
        <div class="p-hero">
          <button class="p-arrow p-arrow--left" type="button" data-p-prev aria-label="prev">‹</button>

          <img class="p-hero__img"
               src="{{ asset($images[0] ?? 'images/assets/acsii/acsii1tovarAlice.png') }}"
               alt="{{ $product->name }}"
               data-p-main>

          <button class="p-arrow p-arrow--right" type="button" data-p-next aria-label="next">›</button>
        </div>

        <div class="p-thumbs" data-p-thumbs>
          @foreach($images as $i => $src)
            <button class="p-thumb {{ $i === 0 ? 'is-active' : '' }}"
                    type="button"
                    data-p-thumb
                    data-index="{{ $i }}">
              <img src="{{ asset($src) }}" alt="">
            </button>
          @endforeach
        </div>

        <div class="p-dots" data-p-dots>
          @foreach($images as $i => $src)
            <button class="p-dot {{ $i === 0 ? 'is-active' : '' }}"
                    type="button"
                    data-p-dot
                    data-index="{{ $i }}"
                    aria-label="dot {{ $i + 1 }}"></button>
          @endforeach
        </div>
      </div>

 
      <div class="p-right">

        <div class="p-info">
          <div class="p-colors">
            @foreach($colors as $c)
              <button
                class="p-color {{ $loop->first ? 'is-active' : '' }}"
                type="button"
                data-color="{{ $c['key'] }}"
                aria-label="{{ $c['label'] }}"
                title="{{ $c['label'] }}">
              </button>
            @endforeach
          </div>

          <ul class="p-specs">
            @foreach($specs as $s)
              <li>{{ $s }}</li>
            @endforeach
          </ul>

          <div class="p-pricebox">
            <div class="p-pricebox__price">
              {{ number_format((int)$product->price, 0, '', ' ') }} ₽
            </div>
            <div class="p-pricebox__stock">
              {{ $product->in_stock ? 'Товар в наличии' : 'Нет в наличии' }}
            </div>
          </div>
        </div>

        <form method="POST" action="{{ route('cart.add', $product->id) }}" class="p-buy">
          @csrf
          <button class="p-buy__btn" type="submit" {{ $product->in_stock ? '' : 'disabled' }}>
            Добавить в корзину
          </button>
        </form>

      </div>

    </div>

    {{-- РЕКОМЕНДУЕМ --}}
    <div class="p-reco">
      <div class="p-reco__pill">Рекомендуем</div>

      <div class="reco-row">
        @foreach($recommended as $p)
          <article class="p-card p-card--mini">
            <div class="p-top">
              @if(!empty($p['discount']))
                <div class="p-discount">-{{ $p['discount'] }}%</div>
              @endif
              <button class="p-like" type="button" aria-label="like">♡</button>
            </div>

            <img class="p-img" src="{{ asset($p['img']) }}" alt="{{ $p['name'] }}">

            <div class="p-name">{{ $p['name'] }}</div>

            <div class="p-price">
              <span class="p-price__new">{{ number_format($p['price'], 0, '', ' ') }} ₽</span>
              @if(!empty($p['old_price']))
                <span class="p-price__old">{{ number_format($p['old_price'], 0, '', ' ') }} ₽</span>
              @endif
            </div>

            <div class="p-stock">{{ $p['in_stock'] ? 'в наличии' : 'нет' }}</div>

            <form method="POST" action="{{ route('cart.add', $p['id']) }}">
              @csrf
              <button class="p-btn" type="submit">В корзину</button>
            </form>
          </article>
        @endforeach
      </div>
    </div>

  </div>
</section>
@endsection
