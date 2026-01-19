@extends('layouts.main')

@section('title', $product->name)

@section('content')
@php
  
  $imageUrls = collect($images ?? [])
    ->filter()
    ->map(fn($p) => asset($p))
    ->values()
    ->all();

  
  if (empty($imageUrls) && !empty($product->image_path)) {
    $imageUrls = [asset($product->image_path)];
  }
@endphp

<main class="pdp">
  <h1 class="pdp__title">{{ $product->name }}</h1>

  <div class="pdp__grid">
    {{-- ГАЛЕРЕЯ --}}
    <section class="pdp-gallery">
      <div class="pdp-main">
        <button class="pdp-nav prev" type="button" aria-label="Предыдущее фото" id="pdpPrev">‹</button>

        <img
          id="pdpMainImg"
          src="{{ $imageUrls[0] ?? asset('images/assets/catalog/prochee.png') }}"
          alt="{{ $product->name }}"
        />

        <button class="pdp-nav next" type="button" aria-label="Следующее фото" id="pdpNext">›</button>
      </div>

      <div class="pdp-thumbs" id="pdpThumbs">
        @foreach($imageUrls as $i => $url)
          <button class="pdp-thumb {{ $i === 0 ? 'is-active' : '' }}" type="button" data-idx="{{ $i }}">
            <img src="{{ $url }}" alt="Фото {{ $i+1 }}">
          </button>
        @endforeach
      </div>

      <div class="pdp-dots" id="pdpDots">
        @foreach($imageUrls as $i => $url)
          <button class="pdp-dot {{ $i === 0 ? 'is-active' : '' }}" type="button" data-idx="{{ $i }}" aria-label="Слайд {{ $i+1 }}"></button>
        @endforeach
      </div>
    </section>


    <aside class="pdp-info">
      @if(!empty($colors))
        <div class="pdp-colors">
          <div class="pdp-colors__row" id="pdpColors">
            @foreach($colors as $i => $c)
              @php
                $hex = $c['hex'] ?? '#ddd';
                $name = $c['name'] ?? '';
              @endphp
              <button
                class="color-dot {{ $i === 0 ? 'is-active' : '' }}"
                type="button"
                style="background: {{ $hex }}"
                data-name="{{ $name }}"
                aria-label="{{ $name !== '' ? $name : 'цвет' }}"
              ></button>
            @endforeach
          </div>

          <div class="pdp-colorname" id="pdpColorName"></div>
        </div>
      @endif

      <div class="pdp-specs">
        @if(!empty($specs))
          @foreach($specs as $s)
            @if(!empty(trim($s)))
              <div class="pdp-spec">{{ $s }}</div>
            @endif
          @endforeach
        @else
          <div class="pdp-spec pdp-spec--muted">Характеристики пока не заполнены</div>
        @endif
      </div>

      <div class="pdp-price">
        <div class="pdp-price__value">{{ number_format($product->price, 0, '', ' ') }} ₽</div>

        <div class="pdp-price__meta">
          <span class="pdp-stock {{ $product->in_stock ? '' : 'is-off' }}">
            {{ $product->in_stock ? 'Товар в наличии' : 'Нет в наличии' }}
          </span>

          @if(!empty($product->old_price))
            <span class="pdp-old">{{ number_format($product->old_price, 0, '', ' ') }} ₽</span>
          @endif

          @if(!empty($product->discount))
            <span class="pdp-disc">-{{ (int)$product->discount }}%</span>
          @endif
        </div>
      </div>

      <form method="POST" action="{{ route('cart.add', $product->id) }}">
        @csrf
        <button class="pdp-buy" type="submit" {{ $product->in_stock ? '' : 'disabled' }}>
          Добавить в корзину
        </button>
      </form>
    </aside>
  </div>

  {{-- РЕКОМЕНДУЕМ --}}
  @if(!empty($recommended))
    <section class="pdp-reco">
      <div class="pdp-reco__pill">Рекомендуем</div>

      <div class="reco-row">
        @foreach($recommended as $p)
          @php
            $isArr = is_array($p);
            $name = $isArr ? ($p['name'] ?? '') : ($p->name ?? '');
            $price = $isArr ? ($p['price'] ?? 0) : ($p->price ?? 0);
            $old = $isArr ? ($p['old_price'] ?? 0) : ($p->old_price ?? 0);
            $disc = $isArr ? ($p['discount'] ?? 0) : ($p->discount ?? 0);
            $img = $isArr ? ($p['img'] ?? '') : ($p->image_path ?? '');
          @endphp

          <article class="p-card p-card--mini">
            <div class="p-top">
              @if(!empty($disc))
                <div class="p-discount">-{{ (int)$disc }}%</div>
              @endif
              <button class="p-like" type="button" aria-label="like">♡</button>
            </div>

            <img class="p-img" src="{{ asset($img) }}" alt="{{ $name }}">

            <div class="p-name">{{ $name }}</div>

            <div class="p-price">
              <span class="p-price__new">{{ number_format($price, 0, '', ' ') }} ₽</span>
              @if(!empty($old))
                <span class="p-price__old">{{ number_format($old, 0, '', ' ') }} ₽</span>
              @endif
            </div>

            <div class="p-stock">в наличии</div>

            <button class="p-buy" type="button">В корзину</button>
          </article>
        @endforeach
      </div>
    </section>
  @endif
</main>
@endsection

@push('scripts')
<script>
(() => {
  const imgs = @json($imageUrls ?? []);
  const main = document.getElementById('pdpMainImg');
  const prev = document.getElementById('pdpPrev');
  const next = document.getElementById('pdpNext');

  const thumbs = Array.from(document.querySelectorAll('.pdp-thumb[data-idx]'));
  const dots = Array.from(document.querySelectorAll('.pdp-dot[data-idx]'));

  if (!main || imgs.length === 0) return;

  let idx = 0;

  function setActive(i) {
    idx = (i + imgs.length) % imgs.length;
    main.src = imgs[idx];

    thumbs.forEach(b => b.classList.toggle('is-active', Number(b.dataset.idx) === idx));
    dots.forEach(b => b.classList.toggle('is-active', Number(b.dataset.idx) === idx));
  }

  thumbs.forEach(b => b.addEventListener('click', () => setActive(Number(b.dataset.idx))));
  dots.forEach(b => b.addEventListener('click', () => setActive(Number(b.dataset.idx))));

  prev?.addEventListener('click', () => setActive(idx - 1));
  next?.addEventListener('click', () => setActive(idx + 1));

  // Цвета
  const colorName = document.getElementById('pdpColorName');
  const colorBtns = Array.from(document.querySelectorAll('.color-dot[data-name]'));

  if (colorBtns.length) {
    function pick(btn) {
      colorBtns.forEach(x => x.classList.remove('is-active'));
      btn.classList.add('is-active');
      if (colorName) colorName.textContent = btn.dataset.name || '';
    }
    pick(colorBtns[0]);
    colorBtns.forEach(btn => btn.addEventListener('click', () => pick(btn)));
  }
})();
</script>
@endpush
