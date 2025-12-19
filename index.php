<?php
$title = "Главная";
$page_image = "images/home.jpg";
require_once 'layout_top.php';
?>

<section class="page-hero">
  <img src="<?= htmlspecialchars($page_image) ?>" alt="Главная" class="page-hero__img">
</section>
<!-- SLIDER -->
<section class="slider" aria-label="Слайдер">
  <div class="slider__viewport">
    <div class="slider__track" id="sliderTrack">
      <!-- Slide 1 -->
      <article class="slide is-active" data-index="0">
        <img class="slide__bg" src="images/slider-1.jpg" alt="Слайд 1">
        <div class="slide__overlay"></div>
        <div class="slide__content">
          <div class="slide__logo">🍽️</div>
          <h2 class="slide__title">Ябудукушац — бронирование за минуту</h2>
          <p class="slide__text">Выберите дату и время, укажите гостей — и заявка готова.</p>
          <div class="slide__actions">
            <a class="btn btn-primary" href="create_booking.php">Забронировать</a>
            <a class="btn" href="my_bookings.php">Мои брони</a>
          </div>
        </div>
      </article>

      <!-- Slide 2 -->
      <article class="slide" data-index="1">
        <img class="slide__bg" src="images/slider-2.jpg" alt="Слайд 2">
        <div class="slide__overlay"></div>
        <div class="slide__content">
          <div class="slide__logo">✅</div>
          <h2 class="slide__title">Статусы заявок и контроль</h2>
          <p class="slide__text">Следите за статусом: Новое / Посещение состоялось / Отменено.</p>
          <div class="slide__actions">
            <a class="btn btn-primary" href="my_bookings.php">Открыть заявки</a>
            <a class="btn" href="login.php">Войти</a>
          </div>
        </div>
      </article>

      <!-- Slide 3 -->
      <article class="slide" data-index="2">
        <img class="slide__bg" src="images/slider-3.jpg" alt="Слайд 3">
        <div class="slide__overlay"></div>
        <div class="slide__content">
          <div class="slide__logo">⭐</div>
          <h2 class="slide__title">Отзывы после посещения</h2>
          <p class="slide__text">Оставляйте оценку и комментарий — сервис становится лучше.</p>
          <div class="slide__actions">
            <a class="btn btn-primary" href="register.php">Регистрация</a>
            <a class="btn" href="index.php">На главную</a>
          </div>
        </div>
      </article>
    </div>

    <!-- Controls -->
    <button class="slider__btn slider__btn--prev" type="button" aria-label="Назад" id="sliderPrev">‹</button>
    <button class="slider__btn slider__btn--next" type="button" aria-label="Вперёд" id="sliderNext">›</button>

    <!-- Dots -->
    <div class="slider__dots" role="tablist" aria-label="Индикаторы слайдов" id="sliderDots">
      <button class="slider__dot is-active" type="button" aria-label="Слайд 1" data-go="0"></button>
      <button class="slider__dot" type="button" aria-label="Слайд 2" data-go="1"></button>
      <button class="slider__dot" type="button" aria-label="Слайд 3" data-go="2"></button>
    </div>
  </div>
</section>

<script>
(function(){
  const track = document.getElementById('sliderTrack');
  const prevBtn = document.getElementById('sliderPrev');
  const nextBtn = document.getElementById('sliderNext');
  const dotsWrap = document.getElementById('sliderDots');
  const dots = Array.from(dotsWrap.querySelectorAll('.slider__dot'));
  const slides = Array.from(track.querySelectorAll('.slide'));

  let index = 0;
  const total = slides.length;
  let timer = null;
  const INTERVAL = 3000; // 3 секунды

  function setActive(i){
    index = (i + total) % total;
    track.style.transform = `translateX(-${index * 100}%)`;
    slides.forEach((s, k) => s.classList.toggle('is-active', k === index));
    dots.forEach((d, k) => d.classList.toggle('is-active', k === index));
  }

  function next(){ setActive(index + 1); }
  function prev(){ setActive(index - 1); }

  function start(){
    stop();
    timer = setInterval(next, INTERVAL);
  }
  function stop(){
    if (timer) clearInterval(timer);
    timer = null;
  }

  prevBtn.addEventListener('click', () => { prev(); start(); });
  nextBtn.addEventListener('click', () => { next(); start(); });

  dotsWrap.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-go]');
    if(!btn) return;
    setActive(parseInt(btn.dataset.go, 10));
    start();
  });

  // пауза при наведении
  const viewport = track.parentElement;
  viewport.addEventListener('mouseenter', stop);
  viewport.addEventListener('mouseleave', start);

  // свайп (мобилки)
  let x0 = null;
  viewport.addEventListener('touchstart', (e)=>{ x0 = e.touches[0].clientX; }, {passive:true});
  viewport.addEventListener('touchend', (e)=>{
    if(x0 === null) return;
    const x1 = e.changedTouches[0].clientX;
    const dx = x1 - x0;
    x0 = null;
    if(Math.abs(dx) < 40) return;
    (dx < 0) ? next() : prev();
    start();
  }, {passive:true});

  // старт
  setActive(0);
  start();
})();
</script>

<div class="grid grid-2">
  <div class="card">
    <h2>Система бронирования ресторана «Ябудукушац»</h2>
    <p class="muted">Регистрация → бронь → админ меняет статус → отзыв.</p>

    <?php if (empty($_SESSION['user'])): ?>
      <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:12px;">
        <a class="btn btn-primary" href="register.php">Создать аккаунт</a>
        <a class="btn" href="login.php">Войти</a>
      </div>
    <?php else: ?>
      <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:12px;">
        <a class="btn btn-primary" href="create_booking.php">Создать бронирование</a>
        <a class="btn" href="my_bookings.php">Мои бронирования</a>
      </div>
    <?php endif; ?>
  </div>

  <div class="card">
    <h3>Возможности</h3>
    <ul class="muted" style="margin:0; padding-left:18px; line-height:1.7;">
      <li>Бронирование по дате/времени и числу гостей</li>
      <li>Статусы: Новое / Посещение состоялось / Отменено</li>
      <li>Отзыв привязан к конкретной брони</li>
    </ul>
  </div>
</div>

<?php require_once 'layout_bottom.php'; ?>
