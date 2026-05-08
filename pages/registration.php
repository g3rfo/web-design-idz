<?php
  session_start();
  $is_admin = isset($_SESSION["user"]) && $_SESSION["user"]["extended_access"] === true;
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Реєстрація — Porsche</title>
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
          <a href="../pages/auth.php">Вхід</a>
          <a href="" class="btn btn-accent">Реєстрація</a>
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
            <a href="../pages/auth.php" class="auth-tab tab-login">Вхід</a>
            <a href="" class="auth-tab tab-register">Реєстрація</a>
          </div>

          <div class="auth-form">
            <!-- Register -->
            <form id="form-register" action="../auth/register.php" method="POST">
              <h1>Створіть обліковий запис</h1>
              <p class="auth-description">
                Отримуйте персоналізовані пропозиції, зберігайте конфігурації та бронюйте тест-драйви.
              </p>

              <div class="field-row">
                <div class="field">
                  <label for="reg-first-name">Ім'я</label>
                  <input type="text" name="first-name" id="reg-first-name" placeholder="Ім'я" autocomplete="name"/>
                  <p class="field-error" id="reg-first-name-error" hidden></p>
                </div>
                <div class="field">
                  <label for="reg-last-name">Прізвище</label>
                  <input type="text" name="last-name" id="reg-last-name" placeholder="Прізвище" autocomplete="family-name"/>
                  <p class="field-error" id="reg-last-name-error" hidden></p>
                </div>
              </div>

              <div class="field">
                <label for="reg-email">Пошта</label>
                <input type="email" name="email" id="reg-email" placeholder="you@example.com" autocomplete="email"/>
                <p class="field-error" id="reg-email-error" hidden></p>
              </div>

              <div class="field">
                <label for="reg-password">Пароль</label>
                <input
                  type="password"
                  name="password"
                  id="reg-password"
                  placeholder="Введіть пароль"
                  autocomplete="current-password"
                />
                <p class="field-error" id="reg-password-error" hidden></p>
              </div>

              <div class="field">
                <label for="reg-password-confirm">Підтвердіть пароль</label>
                <input
                  type="password"
                  name="password-confirm"
                  id="reg-password-confirm"
                  placeholder="Підтвердіть пароль"
                />
                <p class="field-error" id="reg-password-confirm-error" hidden></p>
              </div>

              <div class="auth-meta">
                <label class="checkbox-row">
                  <input type="checkbox" id="reg-policy" />
                  Я погоджуюсь з <a href="#">Умовами</a> та <a href="#">Політикою конфіденційності</a>
                </label>
                <p class="field-error" id="reg-policy-error" hidden></p>
              </div>

              <button type="submit" class="btn btn-accent btn-full">Створити обліковий запис</button>

              <div class="divider register-divider">Або зареєструватися з</div>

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
