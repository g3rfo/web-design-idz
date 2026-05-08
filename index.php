<?php
  session_start();
  $timeout = 300;

  if (
    isset($_SESSION['last_activity']) &&
    (time() - $_SESSION['last_activity']) > $timeout
  ) {
    session_unset();
    session_destroy();

    header("Location: index.php");
    exit;
  }
  
  $_SESSION['last_activity'] = time();
  $is_loged_in = isset($_SESSION["user"]);
  $is_admin = $is_loged_in && $_SESSION["user"]["extended_access"] === true;
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Porsche</title>
    <link rel="stylesheet" href="styles.css" />
  </head>
  <body>
    <!-- Header -->
    <header class="site-header">
      <div class="header-inner">
        <a href="index.php" class="logo">PORSCHE</a>
        <nav>
          <ul class="nav">
            <li><a href="index.php" class="active">Головна</a></li>
            <li><a href="pages/catalogue.php">Моделі</a></li>
            <li><a href="index.php#about">Про нас</a></li>
            <?php if ($is_admin): ?>
              <li><a href="pages/admin-cars.php">Адмінська панель</a></li>
            <?php endif; ?>
          </ul>
        </nav>
        <div class="header-actions">
          <?php if ($is_loged_in): ?>
            <a href="pages/logout.php" class="btn btn-accent">Вийти</a>
          <?php else: ?>
            <a href="pages/auth.php">Вхід</a>
            <a href="pages/registration.php" class="btn btn-accent">Реєстрація</a>
          <?php endif; ?>
        </div>
      </div>
    </header>

    <!-- Carousel -->
    <section class="carousel" id="carousel">
      <div class="carousel-track">
        <div class="carousel-slides">
          <?php
            $slidesData = json_decode(file_get_contents("mock/carsCarousel.json"), true);
            foreach ($slidesData as $slide) {
              echo '
                <article
                  id="slide-' . $slide["id"] . '"
                  class="slide"
                  style="background-image: url(\'' . $slide["image"] . '\')"
                >
                  <div class="slide-content">
                    <p class="slide-pretitle">' . $slide["pretitle"] . '</p>
                    <h1 class="slide-title">' . $slide["title"] . '</h1>
                    <p class="slide-description">' . $slide["description"] . '</p>
                    <div class="slide-actions">
                      <a href="pages/catalogue.php" class="btn">' . $slide["action"] . '</a>
                    </div>
                  </div>
                </article>
              ';
            }
          ?>
        </div>
      </div>

      <!-- Carousel arrows -->
      <div class="carousel-arrows">
        <a class="prev" onclick="prevSlide()" >
          <svg width="100%" height="100%" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M19 12H5M5 12L12 19M5 12L12 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </a>
        <a class="next" onclick="nextSlide()">
          <svg width="100%" height="100%" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M5 12H19M19 12L12 5M19 12L12 19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </a>
      </div>

      <!-- Carousel nav -->
      <nav class="carousel-nav">
        <?php
          for ($i = 0; $i < count($slidesData); $i++) {
            echo '<a onclick="indexSlide(' . $i . ')"><span></span></a>';
          }
        ?>
      </nav>
    </section>

    <!-- About -->
    <section class="section section-narrow" id="about">
      <p class="section-pretitle">Про компанію</p>
      <h2 class="section-title">Немає жодного короткого шляху до створення спортивного автомобіля.</h2>
      <p class="section-text">
        Заснована в Штутгарті в 1931 році, компанія Porsche майже століття перетворює інженерні принципи на емоційні переживання. Від першого 356-го в 1948 році до сьогоднішнього електрифікованого Taycan, кожен Porsche побудований навколо одного переконання: водій понад усе. Ми створюємо автомобілі, які здаються неминучими — ніби вони не могли бути чимось іншим.
      </p>
      <p class="section-text">
        Наша штаб-квартира в Цуффенхаузені досі виробляє кожен 911 вручну. Наші перемоги в Ле-Мані - 19, більше, ніж будь-якого іншого виробника — досі впливають на автомобілі, які ми продаємо в дилерських центрах. А наші найновіші моделі доводять, що продуктивність та сталий розвиток — це не протилежності. Вони — партнери.
      </p>

      <div class="stats">
        <div>
          <div class="stat-num">1931</div>
          <div class="stat-label">Засновано</div>
        </div>
        <div>
          <div class="stat-num">19×</div>
          <div class="stat-label">Перемоги в Le-Mans</div>
        </div>
        <div>
          <div class="stat-num">320т+</div>
          <div class="stat-label">Вироблено автомобілів щорічно</div>
        </div>
        <div>
          <div class="stat-num">39т</div>
          <div class="stat-label">Людей по всьому світу</div>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="site-footer">
      <div class="footer-inner">
        <div class="footer-grid">
          <div class="footer-brand">
            <a href="index.php" class="logo">PORSCHE</a>
            <p>
              Немає короткого шляху до спортивного автомобіля. Розробляється у Штутгарті з 1931 року.
            </p>
          </div>
          <div class="footer-col">
            <h4>Моделі</h4>
            <ul>
              <li><a href="pages/catalogue.php">911</a></li>
              <li><a href="pages/catalogue.php">Taycan</a></li>
              <li><a href="pages/catalogue.php">Cayenne</a></li>
              <li><a href="pages/catalogue.php">Macan</a></li>
              <li><a href="pages/catalogue.php">718</a></li>
            </ul>
          </div>
          <div class="footer-col">
            <h4>Власникам</h4>
            <ul>
              <li><a href="#">Сервіс</a></li>
              <li><a href="#">Підключити додаток</a></li>
              <li><a href="#">Досвід від водіння</a></li>
              <li><a href="#">Допомога в дорозі</a></li>
            </ul>
          </div>
          <div class="footer-col">
            <h4>Компанія</h4>
            <ul>
              <li><a href="#about">Про нас</a></li>
              <li><a href="#">Новини</a></li>
              <li><a href="#">Розвиток</a></li>
              <li><a href="#">Кар'єра</a></li>
            </ul>
          </div>
          <div class="footer-col">
            <h4>Акаунт</h4>
            <ul>
              <li><a href="pages/auth.php">Увійти</a></li>
              <li><a href="pages/registration.php">Зареєструватися</a></li>
              <li><a href="pages/admin-cars.php">Адміністрування</a></li>
              <li><a href="#">Контакти</a></li>
            </ul>
          </div>
        </div>
        <div class="footer-bottom">
          <span>© 2026 Dr. Ing. h.c. F. Porsche AG</span>
          <ul class="footer-bottom-links">
            <li><a href="#">Legal</a></li>
            <li><a href="#">Privacy</a></li>
            <li><a href="#">Cookies</a></li>
          </ul>
        </div>
      </div>
    </footer>

    <script src="services/carousel.js"></script>
    <script src="services/userForms.js"></script>
  </body>
</html>
