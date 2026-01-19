<a class="skip" href="#content">Перейти к содержимому</a>

<header class="topbar" role="banner">
  <div class="container topbar__inner">
    <a class="brand" href="{{ url('/') }}" aria-label="GLANCE — на главную">
      <img class="brand__logo" src="{{ asset('images/assets/logo/logotipchik.png') }}" alt="SmartHoouse" />
      <span class="brand__mark">Smarthoouse</span>
    </a>

    <form class="search" role="search" aria-label="Поиск по каталогу">
      <img class="icon" src="{{ asset('images/assets/icons/search.svg') }}" alt="" aria-hidden="true" />
      <input class="search__input" type="search" placeholder="Поиск" />
    </form>

    <nav class="actions" aria-label="Действия">
      <a class="action" href="{{ route('catalog') }}" title="Каталог">
        <img class="icon" src="{{ asset('images/assets/icons/menu.svg') }}" alt="" aria-hidden="true" />
        <span>Каталог</span>
      </a>
      <a class="action" href="{{ route('cart') }}" title="Корзина">
        <img class="icon" src="{{ asset('images/assets/icons/cart.svg') }}" alt="" aria-hidden="true" />
        <span>Корзина</span>
      </a>
      <a class="action" href="{{ route('profile') }}" title="Профиль">
        <img class="icon" src="{{ asset('images/assets/icons/user.svg') }}" alt="" aria-hidden="true" />
        <span>Профиль</span>
      </a>
    </nav>
  </div>
</header>

<main id="content" class="page" role="main">
  <div class="container">

    {{-- сюда будет подставляться контент конкретной страницы --}}
    {{ $slot }}

    <footer class="footer">
      <div class="footer__grid">
        <div>
          <img class="footer_brand_logo" src="{{ asset('images/assets/logo/logotipchik.png') }}" alt="SmartHoouse" />
          <div class="footer_brand_name">Smarthoouse</div>
          <p class="muted">#smarthoouse.</p>
        </div>
        <div>
          <div class="footer__title">Навигация</div>
          <a href="{{ route('catalog') }}">Каталог</a>
          <a href="{{ route('contact') }}">Контакты</a>
        </div>
        <div>
          <div class="footer__title">Контакты</div>
          <a href="#">smarthoouseadd@mail.ru</a>
          <a href="#">+7 (999) 000-00-00</a>
        </div>
      </div>
      <div class="footer__bottom">Copyright © Владелец сайта ООО "АЭРО-Крутой" (ОГРН 141414141414), 2011-2026.
ИНН: 343
Юр. адрес: 191111111, Какой-то, ул. ну какая та крутая, д.228, лит. П, пом. 228-Н
Все права защищены, копирование любых материалов запрещено. При использовании материалов сайта ссылка на smarthoouse обязательна.</div>
    </footer>

  </div>
</main>
