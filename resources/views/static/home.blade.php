@extends('layouts.main'){{-- шаблон мейна  --}}

@section('title', 'Главная')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
@endpush

@section('content')

<section class="hero" aria-label="Промо-блок">
  <div class="hero__inner">

    <div class="hero__left">
      <div class="hero__badge">
        <span class="hero__tag">SPRING</span>
        <span class="hero__tagtext">SMART HOME</span>
      </div>

      <h1 class="hero__title">Умные</h1>
      <p class="hero__subtitle"><b>устройства для дома</b> </p>

      <p class="hero__desc">
        Подберите колонки, лампы, камеры и датчики — чтобы дом сам заботился о комфорте.
      </p>

      <div class="hero__actions">
        <a class="btn btn--dark" href="{{ route('catalog') }}?cats[]=speakers">смотреть</a>
        <a class="btn btn--light" href="#deals">акции</a>
      </div>
    </div>

    <div class="hero__right">
      <div class="hero__rightText">
        <h2 class="hero__rightTitle">Лайт 2</h2>
        <p class="hero__rightDesc">
          Яндекс Лайт 2 — умная колонка с Алисой: музыка, ответы на вопросы и управление домом одним голосом.
          Компактная, стильная и удобная для каждого дня.
        </p>
        <p class="hero__rightNote">Голосовой помощник, который делает дом умнее и удобнее.</p>
      </div>

      <div class="hero__visual" aria-hidden="true">
        <img class="hero__border" src="{{ asset('images/assets/icons/alicaBorder.png') }}" alt="">
        <img class="hero__blue" src="{{ asset('images/assets/icons/alicablue.png') }}" alt="">
        <img class="hero__pink" src="{{ asset('images/assets/icons/alicapink.png') }}" alt="">
      </div>
    </div>

  </div>
</section>

  <section class="promo" aria-label="Слайдер">
   <div class="promo__card" data-slider>
    <button class="navbtn navbtn--left" type="button" aria-label="Предыдущий слайд" data-prev>
      <img class="icon" src="{{ asset('images/assets/icons/chevron-left.svg') }}" alt="" aria-hidden="true" />
    </button>
   <div class="promo__slides" data-track>
      <article class="promo__slide is-active" data-slide>
        <div class="promo__text" style="margin: 0 30px 0">
          <h2>Умная колонка</h2>
          <p class="promo__accent">СКИДКА 30%</p>
          <p class="promo__small">при покупке второго товара</p>
        </div>
        <img class="promo__img" src="{{ asset('images/assets/products/speaker.svg') }}" alt="Умная колонка" />
      </article>
       <article class="promo__slide" data-slide>
        <div class="promo__text" style="margin: 0 30px 0">
          <h2>Умный свет</h2>
          <p class="promo__accent">-20% на лампы</p>
          <p class="promo__small">и розетки в комплекте</p>
        </div>
        <img class="promo__img" src="{{ asset('images/assets/products/bulb.svg') }}" alt="Умная лампа" />
      </article>
       <article class="promo__slide" data-slide>
        <div class="promo__text" style="margin: 0 30px 0">
          <h2>Безопасность</h2>
          <p class="promo__accent">до -15% на камеры</p>
          <p class="promo__small">доставка за 1 день</p>
        </div>
        <img class="promo__img" src="{{ asset('images/assets/products/camera.svg') }}" alt="Умная камера" />
      </article>
    </div>
       <button class="navbtn navbtn--right" type="button" aria-label="Следующий слайд" data-next>
      <img class="icon" src="{{ asset('images/assets/icons/chevron-right.svg') }}" alt="" aria-hidden="true" />
    </button>
      <div class="dots" aria-label="Индикаторы" data-dots></div>
        </div>
   </section>
   <section class="catalog" aria-label="Каталог">
  <div class="catalog__head">
    <h2 class="catalog__title">Каталог</h2>
  </div>

  <div class="catalog__grid">
    <a class="catcard" href="{{ route('catalog') }}?cats[]=cameras">
      <span class="catcard__icon">
        <img src="{{ asset('images/assets/catalog/camera.png') }}" alt="" aria-hidden="true">
      </span>
      <span class="catcard__label">Безопасность</span>
    </a>

    <a class="catcard" href="{{ route('catalog') }}?cats[]=speakers">
      <span class="catcard__icon">
        <img src="{{ asset('images/assets/catalog/kolonka.png') }}" alt="" aria-hidden="true">
      </span>
      <span class="catcard__label">Колонки</span>
    </a>

    <a class="catcard" href="{{ route('catalog') }}?cats[]=sensors">
      <span class="catcard__icon">
        <img src="{{ asset('images/assets/catalog/datchiki.png') }}" alt="" aria-hidden="true">
      </span>
      <span class="catcard__label">Датчики</span>
    </a>

    <a class="catcard" href="{{ route('catalog') }}?cats[]=routers">
      <span class="catcard__icon">
        <img src="{{ asset('images/assets/catalog/router.png') }}" alt="" aria-hidden="true">
      </span>
      <span class="catcard__label">Роутеры</span>
    </a>

    <a class="catcard" href="{{ route('catalog') }}?cats[]=other">
      <span class="catcard__icon">
        <img src="{{ asset('images/assets/catalog/procheee.png') }}" alt="" aria-hidden="true">
      </span>
      <span class="catcard__label">Прочее</span>
    </a>
  </div>

  <section class="deals" aria-label="Акции">
  <div class="deals__head">
    <h2 class="deals__title">Акции</h2>

    <div class="deals__nav" aria-hidden="false">
      <button class="deals__navBtn" type="button" data-deals-prev aria-label="Назад">‹</button>
      <button class="deals__navBtn" type="button" data-deals-next aria-label="Вперёд">›</button>
    </div>
  </div>

  <div class="deals__track" data-deals-track>
    <!-- 1 -->
    <article class="dealcard">
      <div class="dealcard__top">
        <span class="dealcard__badge">-10%</span>

      </div>

      <div class="dealcard__img">
        <img src="{{ asset('images/assets/acsii/acsii1tovarAlice.png') }}" alt="Яндекс Станция Лайт 2">
      </div>

      <h3 class="dealcard__name">Яндекс Станция Лайт 2</h3>

      <div class="dealcard__price">
        <span class="dealcard__priceNow">4 990 ₽</span>
        <span class="dealcard__priceOld">5 590 ₽</span>
      </div>

      

      
    </article>

    <!-- 2 -->
    <article class="dealcard">
      <div class="dealcard__top">
        <span class="dealcard__badge">-15%</span>

      </div>

      <div class="dealcard__img">
        <img src="{{ asset('images/assets/acsii/acsii2tovarTermostat.png') }}" alt="Термостат HomeTemp Pro">
      </div>

      <h3 class="dealcard__name">Термостат HomeTemp Pro</h3>

      <div class="dealcard__price">
        <span class="dealcard__priceNow">7 665 ₽</span>
        <span class="dealcard__priceOld">9 019 ₽</span>
      </div>

      

      
    </article>

    <!-- 3 -->
    <article class="dealcard">
      <div class="dealcard__top">
        <span class="dealcard__badge">-4%</span>

      </div>

      <div class="dealcard__img">
        <img src="{{ asset('images/assets/acsii/acsii3tovarCaMera.png') }}" alt="Камера SecureCam 2K">
      </div>

      <h3 class="dealcard__name">Камера SecureCam 2K</h3>

      <div class="dealcard__price">
        <span class="dealcard__priceNow">3 990 ₽</span>
        <span class="dealcard__priceOld">4 160 ₽</span>
      </div>

      

      
    </article>

    <!-- 4 -->
    <article class="dealcard">
      <div class="dealcard__top">
        <span class="dealcard__badge">-5%</span>

      </div>

      <div class="dealcard__img">
        <img src="{{ asset('images/assets/acsii/acsii4tovarRazetka.png') }}" alt="Умная розетка Яндекс">
      </div>

      <h3 class="dealcard__name">Умная розетка Яндекс</h3>

      <div class="dealcard__price">
        <span class="dealcard__priceNow">1 199 ₽</span>
        <span class="dealcard__priceOld">1 262 ₽</span>
      </div>

      

      
    </article>
  </div>
</section>
</section>

@endsection
