<?php
  session_start();
  $timeout = 300;

  if (
    isset($_SESSION['last_activity']) &&
    (time() - $_SESSION['last_activity']) > $timeout
  ) {
    session_unset();
    session_destroy();

    header("Location: auth.php");
    exit;
  }
  
  $_SESSION['last_activity'] = time();
  
  if (!isset($_SESSION["user"]) || $_SESSION["user"]["extended_access"] !== true) {
    header("Location: auth.php");
    exit();
  }
    
  require_once __DIR__ ."/../config/constants.php";
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Адмінська панель — Porsche</title>
    <link rel="stylesheet" href="../styles.css" />
  </head>
  <body>
    <div class="admin-wrap">
      <!-- Sidebar -->
      <aside class="admin-sidebar">
        <div class="admin-brand">
          <a href="../index.php" class="logo">PORSCHE</a>
          <small>Адмінська панель</small>
        </div>
        <ul class="admin-nav">
          <li><a href="../pages/admin-cars.php">Список автомобілів</a></li>
          <li><a href="../pages/admin-add-car.php" class="active">Додати автомобіль</a></li>
          <li><a href="../index.php">← Повернутися до сайту</a></li>
        </ul>
      </aside>

      <!-- Main -->
      <main class="admin-main">
        <header class="admin-header">
          <div>
            <h1>Додати автомобіль</h1>
          </div>
          <div style="display: flex; gap: 12px">
            <a href="../index.php" class="btn btn-outline">Повернутися до сайту</a>
          </div>
        </header>

        <!-- Add new car form -->
        <section class="admin-card" id="cars">
          <div class="admin-card-header">
            <h2>Додати новий автомобіль</h2>
          </div>
          <div class="admin-card-body">
            <form class="admin-form" id="admin-form" action="../cars/add-car.php" method="POST">
              <div class="field">
                <label for="car-name">Назва</label>
                <input type="text" id="car-name" name="car-name" placeholder="911 Carrera GTS тощо..." />
                <p class="field-error" id="car-name-error" hidden></p>
              </div>
              <div class="field">
                <label for="car-model">Модель</label>
                <select id="car-model" name="car-model">
                  <?php 
                    foreach (MODELS as $model) {
                      echo '<option>' . $model . '</option>';
                    }
                  ?>
                </select>
              </div>
              <div class="field">
                <label for="car-year">Рік моделі</label>
                <input type="number" id="car-year" name="car-year" value="2026" />
                <p class="field-error" id="car-year-error" hidden></p>
              </div>
              <div class="field">
                <label for="car-type">Кузов</label>
                <select id="car-type" name="car-type">
                  <?php 
                    foreach (BODY_TYPES as $index => $bodyType) {
                      echo '<option value="' . $bodyType . '">' . BODY_TYPES_TO_SHOW[$index] . '</option>';
                    }
                  ?>
                </select>
              </div>
              <div class="field">
                <label for="car-seats">Кількість місць</label>
                <select id="car-seats" name="car-seats">
                  <?php 
                    foreach (SEATS_OPTIONS as $seats) {
                      echo '<option>' . $seats . '</option>';
                    }
                  ?>
                </select>
              </div>
              <div class="field">
                <label for="car-fuel">Паливо</label>
                <select id="car-fuel" name="car-fuel">
                  <?php 
                    foreach (FUEL_TYPES as $index => $fuel) {
                      echo '<option value="' . $fuel . '">' . FUEL_TYPES_TO_SHOW[$index] . '</option>';
                    }
                  ?>
                </select>
              </div>
              <div class="field">
                <label for="car-power">Потужність (к.с.)</label>
                <input type="number" id="car-power" name="car-power" placeholder="0" />
                <p class="field-error" id="car-power-error" hidden></p>
              </div>
              <div class="field">
                <label for="car-acceleration">Прискорення (0-100 км/ч)</label>
                <input type="number" id="car-acceleration" name="car-acceleration" placeholder="0" step="0.1"/>
                <p class="field-error" id="car-acceleration-error" hidden></p>
              </div>
              <div class="field">
                <label for="car-max-speed">Максимальна швидкість</label>
                <input type="number" id="car-max-speed" name="car-max-speed" placeholder="0" />
                <p class="field-error" id="car-max-speed-error" hidden></p>
              </div>
              <div class="field">
                <label for="car-price">Ціна (грн)</label>
                <input type="number" id="car-price" name="car-price" placeholder="0" />
                <p class="field-error" id="car-price-error" hidden></p>
              </div>
              <div class="field field-full">
                <legend>Кольори</legend>
                <div class="color-swatches">
                  <?php
                    foreach (COLORS as $color) {
                      echo '
                        <label title="' . ucfirst($color) . '">
                          <input type="checkbox" id="car-color-' . $color . '" name="colors[]" value="' . $color . '"/>
                          <span class="swatch swatch-' . $color . '"></span>
                        </label>
                      ';
                    }
                  ?>
                </div>
                <p class="field-error" id="car-color-error" hidden></p>
              </div>
              <div class="field field-full">
                <label for="car-image">Зображення</label>
                <input type="url" id="car-image" name="car-image" placeholder="https://…" />
                <p class="field-error" id="car-image-error" hidden></p>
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

    <script src="../services/addCarForm.js"></script>
  </body>
</html>
