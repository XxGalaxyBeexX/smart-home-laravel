(function () {
  function getSlides(slider) {
    return Array.from(slider.querySelectorAll('[data-slide]'));
  }

  function getIndex(slides) {
    const i = slides.findIndex(s => s.classList.contains('is-active'));
    return i >= 0 ? i : 0;
  }

  function setIndex(slider, slides, index) {
    const len = slides.length;
    const idx = ((index % len) + len) % len;

    slides.forEach((s, i) => s.classList.toggle('is-active', i === idx));
    slider.dataset.index = String(idx);

    const dots = Array.from(slider.querySelectorAll('[data-dot]'));
    dots.forEach((d, i) => d.classList.toggle('is-active', i === idx));
  }

  function ensureDots(slider, slides) {
    const wrap = slider.querySelector('[data-dots]');
    if (!wrap) return;

    // если точки уже созданы — не трогаем
    if (wrap.querySelectorAll('[data-dot]').length === slides.length) return;

    wrap.innerHTML = '';
    slides.forEach((_, i) => {
      const b = document.createElement('button');
      b.type = 'button';
      b.className = 'dot';
      b.dataset.dot = String(i);
      b.setAttribute('aria-label', `Слайд ${i + 1}`);
      wrap.appendChild(b);
    });
  }

  function initAll() {
    document.querySelectorAll('[data-slider]').forEach(slider => {
      const slides = getSlides(slider);
      if (!slides.length) return;

      ensureDots(slider, slides);

      const idx = slider.dataset.index ? Number(slider.dataset.index) : getIndex(slides);
      setIndex(slider, slides, idx);
    });
  }

  // Делегирование кликов: работает даже если кликаешь по <img> внутри кнопки
  document.addEventListener('click', (e) => {
    const control = e.target.closest('[data-prev],[data-next],[data-dot]');
    if (!control) return;

    const slider = control.closest('[data-slider]');
    if (!slider) return;

    const slides = getSlides(slider);
    if (!slides.length) return;

    const current = slider.dataset.index ? Number(slider.dataset.index) : getIndex(slides);

    if (control.hasAttribute('data-prev')) setIndex(slider, slides, current - 1);
    else if (control.hasAttribute('data-next')) setIndex(slider, slides, current + 1);
    else if (control.dataset.dot != null) setIndex(slider, slides, Number(control.dataset.dot));
  });

  // Инициализация (на всякий случай и сразу, и после DOM)
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAll);
  } else {
    initAll();
  }
})();
(function initProductPage() {
  const root = document.querySelector('[data-product-page]');
  if (!root) return;

  const mainImg = root.querySelector('[data-p-main]');
  const thumbs = [...root.querySelectorAll('[data-p-thumb]')];
  const dots = [...root.querySelectorAll('[data-p-dot]')];
  const btnPrev = root.querySelector('[data-p-prev]');
  const btnNext = root.querySelector('[data-p-next]');

  let index = 0;

  function setActive(i) {
    if (!thumbs.length || !mainImg) return;
    index = (i + thumbs.length) % thumbs.length;

    thumbs.forEach(t => t.classList.remove('is-active'));
    dots.forEach(d => d.classList.remove('is-active'));

    const t = thumbs[index];
    const d = dots[index];

    t.classList.add('is-active');
    if (d) d.classList.add('is-active');

    const img = t.querySelector('img');
    if (img && img.getAttribute('src')) {
      mainImg.setAttribute('src', img.getAttribute('src'));
    }
  }

  thumbs.forEach(t => {
    t.addEventListener('click', () => setActive(parseInt(t.dataset.index || '0', 10)));
  });
  dots.forEach(d => {
    d.addEventListener('click', () => setActive(parseInt(d.dataset.index || '0', 10)));
  });

  if (btnPrev) btnPrev.addEventListener('click', () => setActive(index - 1));
  if (btnNext) btnNext.addEventListener('click', () => setActive(index + 1));

  // Цвета: просто подсветка выбранного
  const colors = [...root.querySelectorAll('[data-color]')];
  colors.forEach(btn => {
    btn.addEventListener('click', () => {
      colors.forEach(x => x.classList.remove('is-active'));
      btn.classList.add('is-active');
      // позже сюда можно подвязать смену набора картинок под цвет
    });
  });

  setActive(0);
})();
