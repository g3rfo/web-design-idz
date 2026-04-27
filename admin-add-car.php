<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Адмінська панель — Porsche</title>
    <link rel="stylesheet" href="styles.css" />
  </head>
  <body>
    <div class="admin-wrap">
      <!-- Sidebar -->
      <aside class="admin-sidebar">
        <div class="admin-brand">
          <a href="index.php" class="logo">PORSCHE</a>
          <small>Адмінська панель</small>
        </div>
        <ul class="admin-nav">
          <li><a href="admin-cars.php">Список автомобілів</a></li>
          <li><a href="admin-add-car.php" class="active">Додати автомобіль</a></li>
          <li><a href="index.php">← Повернутися до сайту</a></li>
        </ul>
      </aside>

      <!-- Main -->
      <main class="admin-main">
        <header class="admin-header">
          <div>
            <h1>Додати автомобіль</h1>
          </div>
          <div style="display: flex; gap: 12px">
            <a href="index.php" class="btn btn-outline">Повернутися до сайту</a>
          </div>
        </header>

        <!-- Add new car form -->
        <section class="admin-card" id="cars">
          <div class="admin-card-header">
            <h2>Додати новий автомобіль</h2>
          </div>
          <div class="admin-card-body">
            <form class="admin-form">
              <div class="field">
                <label for="car-name">Назва</label>
                <input type="text" id="car-name" placeholder="911 Carrera GTS тощо..." />
              </div>
              <div class="field">
                <label for="car-model">Модель</label>
                <select id="car-model">
                  <option>911</option>
                  <option>Taycan</option>
                  <option>Panamera</option>
                  <option>Macan</option>
                  <option>Cayenne</option>
                </select>
              </div>
              <div class="field">
                <label for="car-year">Рік моделі</label>
                <input type="number" id="car-year" value="2026" />
              </div>
              <div class="field">
                <label for="car-type">Кузов</label>
                <select id="car-type">
                  <option>Coupe</option>
                  <option>Convertible</option>
                  <option>Sedan</option>
                  <option>SUV</option>
                  <option>Electric</option>
                </select>
              </div>
              <div class="field">
                <label for="car-seats">Кількість місць</label>
                <select id="car-seats">
                  <option>2</option>
                  <option>4</option>
                </select>
              </div>
              <div class="field">
                <label for="car-fuel">Паливо</label>
                <select id="car-fuel">
                  <option>Gasoline</option>
                  <option>Electric</option>
                  <option>Hybrid</option>
                </select>
              </div>
              <div class="field">
                <label for="car-power">Потужність (к.с.)</label>
                <input type="number" id="car-power" placeholder="0" />
              </div>
              <div class="field">
                <label for="car-acceleration">Прискорення (0-100 км/ч)</label>
                <input type="number" id="car-acceleration" placeholder="0" />
              </div>
              <div class="field">
                <label for="car-max-speed">Максимальна швидкість (км/ч)</label>
                <input type="number" id="car-max-speed" placeholder="0" />
              </div>
              <div class="field">
                <label for="car-price">Ціна (грн)</label>
                <input type="number" id="car-price" placeholder="0" />
              </div>
              <div class="field">
                <label for="car-color">Колір</label>
                <select id="car-color">
                  <option>Black</option>
                  <option>White</option>
                  <option>Silver</option>
                  <option>Red</option>
                  <option>Blue</option>
                  <option>Yellow</option>
                  <option>Green</option>
                </select>
              </div>
              <div class="field field-full">
                <label for="car-image">Зображення</label>
                <input type="url" id="car-image" placeholder="https://…" />
              </div>
              <div class="admin-form-actions">
                <button type="reset" class="btn btn-outline">Скинути</button>
                <button type="submit" class="btn btn-accent">Додати автомобіль</button>
              </div>
            </form>
          </div>
        </section>        
      </main>
    </div>
  </body>
</html>
