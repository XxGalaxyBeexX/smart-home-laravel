@extends('layouts.main')

@section('title', 'Контакты')

@section('content')
<section class="contact-page">
  <div class="contact-hero">
    <h1 class="contact-title">Контактная информация</h1>
    <div class="contact-sub">Свяжитесь с нами!<br>Мы открыты для любых вопросов</div>
  </div>

  <div class="contact-grid">
    <div class="contact-card">
      <h3 class="contact-card__title">Адрес:</h3>
      <div class="contact-lines">
        <div><b>Юр. адрес:</b> г. Москва, ул. Примерная, д. 10</div>
        <div><b>Факт. адрес:</b> г. Москва, ул. Примерная, д. 10</div>
        <div><b>Индекс:</b> 123456</div>
        <div><b>Офис:</b> 25</div>
        <div><b>Страна:</b> Россия</div>
      </div>
    </div>

    <div class="contact-mapCard">
      <div class="contact-mapTitle">Мы на карте</div>
      <div id="olMap" class="contact-map"></div>
    </div>

    <div class="contact-card">
      <h3 class="contact-card__title">Контакты:</h3>
      <div class="contact-lines">
        <div><b>Телефон:</b> +7 (495) 123-45-67</div>
        <div><b>Email:</b> info@smarthouse.ru</div>
        <div><b>Сайт:</b> www.smarthouse.ru</div>
        <div><b>Время работы:</b> Пн–Пт 9:00–18:00</div>
        <div><b>Поддержка:</b> support@smarthouse.ru</div>
      </div>
    </div>
  </div>
</section>

{{-- OpenLayers (без ключей) --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/ol@latest/ol.css">
<script src="https://cdn.jsdelivr.net/npm/ol@latest/dist/ol.js"></script>

<script>
  // координаты (Москва). Можно поменять на свои.
  const lon = 37.6173;
  const lat = 55.7558;

  const center = ol.proj.fromLonLat([lon, lat]);

  const map = new ol.Map({
    target: 'olMap',
    layers: [
      new ol.layer.Tile({
        source: new ol.source.OSM()
      })
    ],
    view: new ol.View({
      center: center,
      zoom: 12
    })
  });

  // Маркер
  const marker = new ol.Feature(new ol.geom.Point(center));
  marker.setStyle(new ol.style.Style({
    image: new ol.style.Circle({
      radius: 7,
      fill: new ol.style.Fill({ color: '#6b5bff' }),
      stroke: new ol.style.Stroke({ color: '#ffffff', width: 2 })
    })
  }));

  const vectorLayer = new ol.layer.Vector({
    source: new ol.source.Vector({ features: [marker] })
  });

  map.addLayer(vectorLayer);
</script>
@endsection
