@extends('layouts.main')

@section('content')
<section class="cart-page">
  <div class="cart-top">
    <div class="cart-title">
      <span>Ваша корзина</span>
      <span class="cart-badge">{{ $count }}</span>
    </div>

    <div class="cart-actions">
      <form method="POST" action="{{ route('cart.checkout') }}">
        @csrf
        <button class="cart-checkout" type="submit">Оформить все</button>
      </form>
      <div class="cart-sum">{{ number_format($total, 0, '', ' ') }} ₽</div>
    </div>
  </div>

  @if(session('ok'))
    <div class="cart-note">{{ session('ok') }}</div>
  @endif

  @if($count === 0)
    {{-- Пустая --}}
    <div class="cart-empty">
      <div class="cart-empty__title">Ваша корзина пуста :(</div>
      <div class="cart-empty__sub">За покупками!</div>
    </div>

    <div class="cart-reco">
      <div class="cart-reco__head">
        <div class="cart-reco__pill">Рекомендуем</div>
      </div>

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

            <div class="p-stock">{{ !empty($p['in_stock']) ? 'в наличии' : 'нет в наличии' }}</div>

            <form method="POST" action="{{ route('cart.add', $p['id']) }}">
              @csrf
              <button class="p-btn" type="submit">В корзину</button>
            </form>
          </article>
        @endforeach
      </div>
    </div>
  @else
    {{-- Полная --}}
    <div class="cart-grid">
      @foreach($cart as $p)
        <article class="p-card">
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

          <div class="p-stock">{{ !empty($p['in_stock']) ? 'в наличии' : 'нет в наличии' }}</div>

          <div class="p-bottom">
            <div class="p-qty">x{{ $p['qty'] }}</div>

            <form method="POST" action="{{ route('cart.remove', $p['id']) }}">
              @csrf
              <button class="p-btn p-btn--light" type="submit">Убрать</button>
            </form>
          </div>
        </article>
      @endforeach
    </div>

    <form method="POST" action="{{ route('cart.clear') }}" class="cart-clear">
      @csrf
      <button type="submit" class="cart-clear__btn">Очистить корзину</button>
    </form>
  @endif
</section>
@endsection
