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
  require_once __DIR__ ."/../apiServices/carCatalogueService.php";

  $carId = filter_input(INPUT_GET, 'car_id', FILTER_VALIDATE_INT);
  $car = getCarById($carId);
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
          <li><a href="../pages/admin-cars.php" class="active">Список автомобілів</a></li>
          <li><a href="../pages/admin-add-car.php">Додати автомобіль</a></li>
          <li><a href="../index.php">← Повернутися до сайту</a></li>
        </ul>
      </aside>

      <!-- Main -->
      <main class="admin-main">
        <header class="admin-header">
          <div>
            <h1>Оновити автомобіль</h1>
          </div>
          <div style="display: flex; gap: 12px">
            <a href="../index.php" class="btn btn-outline">Повернутися до сайту</a>
          </div>
        </header>

        <!-- Update car form -->
        <section class="admin-card" id="cars">
          <div class="admin-card-header">
            <h2>Оновити автомобіль</h2>
          </div>
          <div class="admin-card-body">
            <form class="admin-form" id="admin-form" action="../cars/update-car.php?car_id=<?= $car['car_id'] ?>" method="POST">
              <div class="field">
                <label for="car-name">Назва</label>
                <input type="text" id="car-name" name="car-name" placeholder="911 Carrera GTS тощо..." value="<?= $car['car_name'] ?>" />
                <p class="field-error" id="car-name-error" hidden></p>
              </div>
              <div class="field">
                <label for="car-model">Модель</label>
                <select id="car-model" name="car-model">
                  <?php 
                    foreach (MODELS as $model) {
                      $selected = ($model === $car['model_name']) ? 'selected' : '';
                      echo '<option ' . $selected . '>' . $model . '</option>';
                    }
                  ?>
                </select>
              </div>
              <div class="field">
                <label for="car-year">Рік моделі</label>
                <input type="number" id="car-year" name="car-year" value="<?= $car['release_year'] ?>" />
                <p class="field-error" id="car-year-error" hidden></p>
              </div>
              <div class="field">
                <label for="car-type">Кузов</label>
                <select id="car-type" name="car-type">
                  <?php 
                    foreach (BODY_TYPES as $index => $bodyType) {
                      $selected = ($bodyType === $car['body_type']) ? 'selected' : '';
                      echo '<option ' . $selected . ' value="' . $bodyType . '">' . BODY_TYPES_TO_SHOW[$index] . '</option>';
                    }
                  ?>
                </select>
              </div>
              <div class="field">
                <label for="car-seats">Кількість місць</label>
                <select id="car-seats" name="car-seats">
                  <?php 
                    foreach (SEATS_OPTIONS as $seats) {
                      $selected = ($seats === $car['seats']) ? 'selected' : '';
                      echo '<option ' . $selected . '>' . $seats . '</option>';
                    }
                  ?>
                </select>
              </div>
              <div class="field">
                <label for="car-fuel">Паливо</label>
                <select id="car-fuel" name="car-fuel">
                  <?php 
                    foreach (FUEL_TYPES as $index => $fuel) {
                      $selected = ($fuel === $car['fuel']) ? 'selected' : '';
                      echo '<option ' . $selected . ' value="' . $fuel . '">' . FUEL_TYPES_TO_SHOW[$index] . '</option>';
                    }
                  ?>
                </select>
              </div>
              <div class="field">
                <label for="car-power">Потужність (к.с.)</label>
                <input type="number" id="car-power" name="car-power" placeholder="0" value="<?= $car['engine_power'] ?>" />
                <p class="field-error" id="car-power-error" hidden></p>
              </div>
              <div class="field">
                <label for="car-acceleration">Прискорення (0-100 км/ч)</label>
                <input type="number" id="car-acceleration" name="car-acceleration" placeholder="0" step="0.1" value="<?= $car['acceleration'] ?>" />
                <p class="field-error" id="car-acceleration-error" hidden></p>
              </div>
              <div class="field">
                <label for="car-max-speed">Максимальна швидкість</label>
                <input type="number" id="car-max-speed" name="car-max-speed" placeholder="0" value="<?= $car['max_speed'] ?>" />
                <p class="field-error" id="car-max-speed-error" hidden></p>
              </div>
              <div class="field">
                <label for="car-price">Ціна (грн)</label>
                <input type="number" id="car-price" name="car-price" placeholder="0" value="<?= $car['price'] ?>" />
                <p class="field-error" id="car-price-error" hidden></p>
              </div>
              <div class="field field-full">
                <legend>Кольори</legend>
                <div class="color-swatches">
                  <?php
                    foreach (COLORS as $color) {
                      $checked = in_array($color, $car['colors']) ? 'checked' : '';
                      echo '
                        <label title="' . ucfirst($color) . '">
                          <input type="checkbox" id="car-color-' . $color . '" name="colors[]" value="' . $color . '" ' . $checked . '/>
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
                <input type="url" id="car-image" name="car-image" placeholder="https://…" value="<?= $car['image_url'] ?>" />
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
