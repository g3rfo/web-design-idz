<?php
  session_start();
  $is_admin = isset($_SESSION["user"]) && $_SESSION["user"]["extended_access"] === true;
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Увійти — Porsche</title>
    <link rel="stylesheet" href="../styles.css" />
  </head>
  <body>
    <!-- Header -->
    <header class="site-header">
      <div class="header-inner">
        <a href="../index.php" class="logo">PORSCHE</a>
        <nav>
          <ul class="nav">
            <li><a href="../index.php">Головна</a></li>
            <li><a href="../pages/catalogue.php">Моделі</a></li>
            <li><a href="../index.php#about">Про нас</a></li>
            <?php if ($is_admin): ?>
              <li><a href="../pages/admin-cars.php">Адмінська панель</a></li>
            <?php endif; ?>
          </ul>
        </nav>
        <div class="header-actions">
          <a href="">Вхід</a>
          <a href="../pages/registration.php" class="btn btn-accent">Реєстрація</a>
        </div>
      </div>
    </header>

    <!-- Content -->
    <section class="auth-wrap">
      <div
        class="auth-visual"
        style="background-image: url('https://porsche.ua/storage/local/cms-blocks/promo-block/image/911promo3-1.jpg')"
      >
        <div class="auth-visual-content">
          <h2>Ласкаво просимо до Porsche.</h2>
          <p>
            Увійдіть, щоб керувати вашими бронюваннями, відстежувати вашу конфігурацію і конфігурувати нові
            транспортні засоби. Або створіть безкоштовний обліковий запис, щоб розпочати.
          </p>
        </div>
      </div>

      <div class="auth-form-side">
        <div class="auth-card">
          <div class="auth-tabs">
            <a href="" class="auth-tab tab-login">Вхід</a>
            <a href="../pages/registration.php" class="auth-tab tab-register">Реєстрація</a>
          </div>

          <div class="auth-form">
            <!-- Sing in -->
            <form id="form-login" action="../auth/login.php" method="POST">
              <h1>Увійдіть до облікового запису</h1>
              <p class="auth-description">
                Використовуйте свій обліковий запис для доступу до бронювань, конфігурацій та послуг.
              </p>

              <div class="field">
                <label for="login-email">Пошта</label>
                <input type="email" name="email" id="login-email" placeholder="you@example.com" autocomplete="email"/>
                <p class="field-error" id="login-email-error" hidden></p>
              </div>

              <div class="field">
                <label for="login-password">Пароль</label>
                <input type="password" name="password" id="login-password" placeholder="Введіть пароль" autocomplete="current-password"/>
                <p class="field-error" id="login-password-error" hidden></p>
              </div>

              <div class="auth-meta">
                <label class="checkbox-row">
                  <input type="checkbox" name="remember-me" id="login-remember-me" /> Запам'ятати мене
                </label>
                <a href="#">Забули пароль?</a>
              </div>

              <button type="submit" class="btn btn-full">Увійти</button>

              <div class="divider">Або увійти з</div>

              <div class="social-row">
                <button type="button" class="social-btn">Google</button>
                <button type="button" class="social-btn">Apple</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </section>

    <script src="../services/userForms.js"></script>
  </body>
</html>
