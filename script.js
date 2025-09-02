document.addEventListener('DOMContentLoaded', function () {
  const car = document.getElementById('carrossel');
  if (!car) return;

  const slidesContainer = car.querySelector('.slides');
  const slides = Array.from(car.querySelectorAll('.slide'));
  const prevBtn = car.querySelector('.prev');
  const nextBtn = car.querySelector('.next');
  const indicatorsContainer = car.querySelector('.indicators');

  let current = 0;
  let autoplayInterval = 3000; // tempo em ms
  let timer = null;

  // cria indicadores dinamicamente
  slides.forEach((_, i) => {
    const dot = document.createElement('div');
    dot.classList.add('indicator');
    if (i === 0) dot.classList.add('active');
    dot.dataset.index = i;
    indicatorsContainer.appendChild(dot);
    dot.addEventListener('click', () => goTo(i));
  });

  const indicators = Array.from(indicatorsContainer.children);

  function updateIndicators() {
    indicators.forEach((d, i) => d.classList.toggle('active', i === current));
  }

  function goTo(index) {
    if (slides.length <= 1) return;
    current = (index + slides.length) % slides.length;
    slidesContainer.style.transform = `translateX(-${current * 100}%)`;
    updateIndicators();
  }

  function next() { goTo(current + 1); }
  function prev() { goTo(current - 1); }

  // botões
  nextBtn.addEventListener('click', () => { next(); resetAuto(); });
  prevBtn.addEventListener('click', () => { prev(); resetAuto(); });

  // autoplay
  function startAuto() {
    if (slides.length <= 1) return;
    timer = setInterval(next, autoplayInterval);
  }
  function stopAuto() { if (timer) { clearInterval(timer); timer = null; } }
  function resetAuto() { stopAuto(); startAuto(); }

  car.addEventListener('mouseenter', stopAuto);
  car.addEventListener('mouseleave', startAuto);

  // touch / swipe para mobile
  let startX = 0;
  slidesContainer.addEventListener('touchstart', (e) => {
    stopAuto();
    startX = e.touches[0].clientX;
  }, {passive: true});

  slidesContainer.addEventListener('touchend', (e) => {
    const endX = e.changedTouches[0].clientX;
    const diff = endX - startX;
    if (diff > 40) prev();
    else if (diff < -40) next();
    resetAuto();
  });

  // teclado (opcional)
  document.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowLeft') { prev(); resetAuto(); }
    if (e.key === 'ArrowRight') { next(); resetAuto(); }
  });

  // quando houver só 1 slide, esconder controles
  if (slides.length <= 1) {
    prevBtn.style.display = 'none';
    nextBtn.style.display = 'none';
    indicatorsContainer.style.display = 'none';
  }

  // inicializa
  goTo(0);
  startAuto();
});

