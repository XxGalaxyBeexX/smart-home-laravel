@extends('layouts.main')

@section('title', 'Редактор карточки')

@section('content')
<section class="admin-page">
  <div class="admin-head">
    <h2>Карточка товара (редактор)</h2>
    <a class="admin-btn" href="{{ route('admin.products.index') }}">← Назад</a>
  </div>

  <div class="admin-note">
    <b>Товар:</b> #{{ $product->id }} — {{ $product->name }}
  </div>

  <form class="admin-form" method="POST" action="{{ route('admin.products.card.update', $product) }}">
    @csrf
    @method('PUT')

    {{-- КАРТИНКИ --}}
    <h3 style="margin:10px 0 0;">Слайды (картинки)</h3>
    <div class="admin-note" style="margin-top:6px;">
      Впиши пути к изображениям (как ты делал раньше): <br>
      <code>images/assets/acsii/acsii1tovarAlice.png</code>
    </div>

    <div id="slidesWrap" style="display:grid; gap:8px;">
      @foreach(($card['images'] ?? []) as $img)
        <input class="admin-input" name="images[]" value="{{ $img }}" placeholder="Путь к картинке">
      @endforeach
      {{-- если пусто — покажем хотя бы 1 поле --}}
      @if(empty($card['images']))
        <input class="admin-input" name="images[]" value="" placeholder="Путь к картинке">
      @endif
    </div>

    <button class="admin-btn" type="button" onclick="addSlide()">+ Добавить слайд</button>

    {{-- ЦВЕТА --}}
    <h3 style="margin:12px 0 0;">Цвета</h3>
    <div class="admin-note" style="margin-top:6px;">
      Можно оставить пустым — тогда у пользователя не будет выбора цветов.
    </div>

    <div id="colorsWrap" style="display:grid; gap:8px;">
      @foreach(($card['colors'] ?? []) as $c)
        <div style="display:flex; gap:8px;">
          <input class="admin-input" name="colors_name[]" value="{{ $c['name'] ?? '' }}" placeholder="Название (например: Чёрный)">
          <input class="admin-input" name="colors_hex[]" value="{{ $c['hex'] ?? '' }}" placeholder="HEX (например: #111111)">
        </div>
      @endforeach
      @if(empty($card['colors']))
        <div style="display:flex; gap:8px;">
          <input class="admin-input" name="colors_name[]" value="" placeholder="Название (например: Чёрный)">
          <input class="admin-input" name="colors_hex[]" value="" placeholder="HEX (например: #111111)">
        </div>
      @endif
    </div>

    <button class="admin-btn" type="button" onclick="addColor()">+ Добавить цвет</button>

    {{-- ХАРАКТЕРИСТИКИ --}}
    <h3 style="margin:12px 0 0;">Характеристики</h3>
    <div class="admin-note" style="margin-top:6px;">
      Каждая строка — отдельная характеристика (как на макете справа).
    </div>

    <div id="specsWrap" style="display:grid; gap:8px;">
      @foreach(($card['specs'] ?? []) as $s)
        <input class="admin-input" name="specs[]" value="{{ $s }}" placeholder="Например: Wi-Fi, Bluetooth 5.0">
      @endforeach
      @if(empty($card['specs']))
        <input class="admin-input" name="specs[]" value="" placeholder="Например: Wi-Fi, Bluetooth 5.0">
      @endif
    </div>

    <button class="admin-btn" type="button" onclick="addSpec()">+ Добавить характеристику</button>

    @if($errors->any())
      <div class="admin-errors" style="margin-top:10px;">
        @foreach($errors->all() as $e)
          <div>{{ $e }}</div>
        @endforeach
      </div>
    @endif

    <div style="display:flex; gap:10px; margin-top:12px;">
      <button class="admin-btn" type="submit">Сохранить карточку</button>
      <a class="admin-btn" href="{{ route('product.show', $product) }}" target="_blank">Открыть как пользователь</a>
    </div>
  </form>
</section>

<script>
function addSlide(){
  const wrap = document.getElementById('slidesWrap');
  const input = document.createElement('input');
  input.className = 'admin-input';
  input.name = 'images[]';
  input.placeholder = 'Путь к картинке';
  wrap.appendChild(input);
}

function addSpec(){
  const wrap = document.getElementById('specsWrap');
  const input = document.createElement('input');
  input.className = 'admin-input';
  input.name = 'specs[]';
  input.placeholder = 'Характеристика';
  wrap.appendChild(input);
}

function addColor(){
  const wrap = document.getElementById('colorsWrap');
  const row = document.createElement('div');
  row.style.display = 'flex';
  row.style.gap = '8px';

  const name = document.createElement('input');
  name.className = 'admin-input';
  name.name = 'colors_name[]';
  name.placeholder = 'Название (например: Белый)';

  const hex = document.createElement('input');
  hex.className = 'admin-input';
  hex.name = 'colors_hex[]';
  hex.placeholder = 'HEX (например: #ffffff)';

  row.appendChild(name);
  row.appendChild(hex);
  wrap.appendChild(row);
}
</script>
@endsection
