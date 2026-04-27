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
          <a href="auth.php">Вхід</a>
          <a href="auth.php#register" class="btn btn-accent">Реєстрація</a>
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
            <a href="#login" class="auth-tab tab-login">Вхід</a>
            <a href="#register" class="auth-tab tab-register">Реєстрація</a>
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
                <input type="email" id="login-email" placeholder="you@example.com" required />
              </div>

              <div class="field">
                <label for="login-password">Пароль</label>
                <input type="password" id="login-password" placeholder="" required />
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
            <form id="form-register">
              <h1>Створіть обліковий запис</h1>
              <p class="auth-description">
                Отримуйте персоналізовані пропозиції, зберігайте конфігурації та бронюйте тест-драйви.
              </p>

              <div class="field-row">
                <div class="field">
                  <label for="reg-first">Ім'я</label>
                  <input type="text" id="reg-first" placeholder="Ім'я" required />
                </div>
                <div class="field">
                  <label for="reg-last">Прізвище</label>
                  <input type="text" id="reg-last" placeholder="Прізвище" required />
                </div>
              </div>

              <div class="field">
                <label for="reg-email">Пошта</label>
                <input type="email" id="reg-email" placeholder="you@example.com" required />
              </div>

              <div class="field">
                <label for="reg-password">Пароль</label>
                <input
                  type="password"
                  id="reg-password"
                  placeholder=""
                  required
                  minlength="8"
                />
              </div>

              <div class="field">
                <label for="reg-confirm">Підтвердіть пароль</label>
                <input
                  type="password"
                  id="reg-confirm"
                  placeholder=""
                  required
                  minlength="8"
                />
              </div>

              <div class="auth-meta">
                <label class="checkbox-row">
                  <input type="checkbox" required />
                  Я погоджуюсь з <a href="#">Умовами</a> та <a href="#">Політикою конфіденційності</a>
                </label>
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
  </body>
</html>
