/* document.documentElement.dataset.appJs = '1';
console.log('APP.JS START');

/*import './bootstrap'; */
/*
  Demo JS:
  - promo slider (prev/next + dots)
  - horizontal scroll helpers for deals row
  - "like" toggles
*/
// ===== PROMO SLIDER =====
// Делегирование кликов: работает даже если HTML появляется позже
/*document.addEventListener('click', (e) => {
  const btn = e.target.closest('[data-prev],[data-next],[data-dot]');
  if (!btn) return;

  const slider = btn.closest('[data-slider]');
  if (!slider) return;

  const slides = Array.from(slider.querySelectorAll('[data-slide]'));
  if (!slides.length) return;

  let index = slides.findIndex(s => s.classList.contains('is-active'));
  if (index < 0) index = 0;

  if (btn.hasAttribute('data-prev')) index--;
  if (btn.hasAttribute('data-next')) index++;
  if (btn.hasAttribute('data-dot')) index = Number(btn.dataset.dot);

  index = (index + slides.length) % slides.length;

  slides.forEach((s, i) => s.classList.toggle('is-active', i === index));

  const dots = Array.from(slider.querySelectorAll('[data-dot]'));
  dots.forEach((d, i) => d.classList.toggle('is-active', i === index));
});

// Создание точек + стартовое состояние
function bootPromoSliders() {
  document.querySelectorAll('[data-slider]').forEach((slider) => {
    const slides = Array.from(slider.querySelectorAll('[data-slide]'));
    const dotsWrap = slider.querySelector('[data-dots]');
    if (!slides.length || !dotsWrap) return;

    // если точки уже есть — не создаём заново
    if (dotsWrap.querySelectorAll('[data-dot]').length === slides.length) return;

    dotsWrap.innerHTML = '';
    slides.forEach((_, i) => {
      const b = document.createElement('button');
      b.type = 'button';
      b.className = 'dot';
      b.dataset.dot = String(i);
      b.setAttribute('aria-label', `Слайд ${i + 1}`);
      dotsWrap.appendChild(b);
    });

    // синхронизируем активную точку с активным слайдом
    let index = slides.findIndex(s => s.classList.contains('is-active'));
    if (index < 0) index = 0;

    const dots = Array.from(dotsWrap.querySelectorAll('[data-dot]'));
    dots.forEach((d, k) => d.classList.toggle('is-active', k === index));
  });
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', bootPromoSliders, { once: true });
} else {
  bootPromoSliders();
} */
document.addEventListener('click', async (e) => {
  const btn = e.target.closest('.dealcard__like');
  if (!btn) return;

  const id = btn.dataset.productId;
  if (!id) return;

  // CSRF токен берем из meta (см. пункт 4 ниже)
  const token = document.querySelector('meta[name="csrf-token"]')?.content;

  try {
    const res = await fetch(`/favorites/toggle/${id}`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': token,
        'Accept': 'application/json'
      }
    });

    if (res.status === 401) {
      // если не залогинен — кинем на логин
      window.location.href = '/login';
      return;
    }

    const data = await res.json();

    if (data.is_favorite) {
      btn.classList.add('is-active');
      btn.textContent = '♥';
    } else {
      btn.classList.remove('is-active');
      btn.textContent = '♡';
    }
  } catch (err) {
    console.error(err);
  }
});
