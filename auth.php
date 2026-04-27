<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Увійти — Porsche</title>
    <link rel="stylesheet" href="styles.css" />
  </head>
  <body>
    <!-- Header -->
    <header class="site-header">
      <div class="header-inner">
        <a href="index.php" class="logo">PORSCHE</a>
        <nav>
          <ul class="nav">
            <li><a href="index.php">Головна</a></li>
            <li><a href="catalogue.php">Моделі</a></li>
            <li><a href="index.php#about">Про нас</a></li>
            <li><a href="admin-cars.php">Адмінська панель</a></li>
          </ul>
        </nav>
        <div class="header-actions">
          <a onclick="showLogin()">Вхід</a>
          <a onclick="showRegister()" class="btn btn-accent">Реєстрація</a>
        </div>
      </div>
    </header>

    <section class="auth-wrap">
      <div
        class="auth-visual"
        style="background-image: url('https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1600&q=80')"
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
          <span id="login"></span>
          <span id="register"></span>

          <div class="auth-tabs">
            <a class="auth-tab tab-login" onclick="showLogin()">Вхід</a>
            <a class="auth-tab tab-register" onclick="showRegister()">Реєстрація</a>
          </div>

          <div class="auth-form">
            <!-- Sing in -->
            <form id="form-login">
              <h1>Увійдіть до облікового запису</h1>
              <p class="auth-description">
                Використовуйте свій обліковий запис для доступу до бронювань, конфігурацій та послуг.
              </p>

              <div class="field">
                <label for="login-email">Пошта</label>
                <input type="email" id="login-email" placeholder="you@example.com" />
                <p class="field-error" id="login-email-error" hidden></p>
              </div>

              <div class="field">
                <label for="login-password">Пароль</label>
                <input type="password" id="login-password" placeholder="Введіть пароль" />
                <p class="field-error" id="login-password-error" hidden></p>
              </div>

              <div class="auth-meta">
                <label class="checkbox-row">
                  <input type="checkbox" /> Запам'ятати мене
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

            <!-- Register -->
            <form id="form-register" hidden>
              <h1>Створіть обліковий запис</h1>
              <p class="auth-description">
                Отримуйте персоналізовані пропозиції, зберігайте конфігурації та бронюйте тест-драйви.
              </p>

              <div class="field-row">
                <div class="field">
                  <label for="reg-first-name">Ім'я</label>
                  <input type="text" id="reg-first-name" placeholder="Ім'я" />
                  <p class="field-error" id="reg-first-name-error" hidden></p>
                </div>
                <div class="field">
                  <label for="reg-last-name">Прізвище</label>
                  <input type="text" id="reg-last-name" placeholder="Прізвище" />
                  <p class="field-error" id="reg-last-name-error" hidden></p>
                </div>
              </div>

              <div class="field">
                <label for="reg-email">Пошта</label>
                <input type="email" id="reg-email" placeholder="you@example.com" />
                <p class="field-error" id="reg-email-error" hidden></p>
              </div>

              <div class="field">
                <label for="reg-password">Пароль</label>
                <input
                  type="password"
                  id="reg-password"
                  placeholder="Введіть пароль"
                />
                <p class="field-error" id="reg-password-error" hidden></p>
              </div>

              <div class="field">
                <label for="reg-password-confirm">Підтвердіть пароль</label>
                <input
                  type="password"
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

    <script src="services/userForms.js"></script>
    <script src="services/userFormsVisibility.js"></script>
  </body>
</html>
