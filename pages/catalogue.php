<?php
  require_once __DIR__ ."/../apiServices/carCatalogueService.php";
  $cars = getCarCatalogue();
  $models = ["911", "Taycan", "Panamera", "Macan", "Cayenne"];
  $types = ["coupe", "convertible", "sedan", "suv"];
  $typesToShow = ["Купе", "Кабріолет", "Седан", "SUV"];
  $seatsOptions = [2, 4];
  $fuelTypes = ["gasoline", "hybrid", "electric"];
  $fuelTypesToShow = ["Бензин", "Гібридний привід", "Електричний"];
  $colors = ["blue", "red", "white", "yellow", "silver", "green", "black"];
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Models — Porsche</title>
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
            <li><a href="../pages/catalogue.php" class="active">Моделі</a></li>
            <li><a href="../index.php#about">Про нас</a></li>
            <li><a href="../pages/admin-cars.php">Адмінська панель</a></li>
          </ul>
        </nav>
        <div class="header-actions">
          <a href="../pages/auth.php">Вхід</a>
          <a href="../pages/registration.php" class="btn btn-accent">Реєстрація</a>
        </div>
      </div>
    </header>

    <!-- Catalogue Hero -->
    <section class="catalogue-hero">
      <div class="catalogue-hero-inner">
        <h1>Модельний ряд Porsche.</h1>
        <p>
          Від культового 911 до повністю електричного Taycan — ознайомтеся з усіма сучасними моделями та конфігураціями. Знайдіть Porsche, створений саме для вас.
        </p>
      </div>
    </section>

    <div class="catalogue-layout">
      <!-- Filters -->
      <aside class="filters">
        <form id="filter-form">
          <div class="filter-group">
            <h3>Пошук</h3>
            <input
              id="search-input"
              type="search"
              class="filter-search search-input"
              placeholder="Carrera, Taycan тощо..."
            />
          </div>

          <div class="filter-group">
            <h3>Модель</h3>
            <ul class="filter-list">
              <?php
                foreach ($models as $model) {
                  echo '
                    <li>
                      <label>
                        <input type="checkbox" id="model-' . strtolower($model) . '" name="model[]" />
                        <span>' . $model . '</span>
                      </label>
                    </li>
                  ';
                }
              ?>
            </ul>
          </div>

          <div class="filter-group">
            <h3>Кузов</h3>
            <ul class="filter-list">
              <?php
                foreach ($types as $type) {
                  echo '
                    <li>
                      <label>
                        <input type="checkbox" id="type-' . strtolower($type) . '" name="type[]" />
                        <span>' . $typesToShow[array_search($type, $types)] . '</span>
                      </label>
                    </li>
                  ';
                }
              ?>
            </ul>
          </div>

          <div class="filter-group">
            <h3>Кількість місць</h3>
            <ul class="filter-list">
              <?php
                 foreach ($seatsOptions as $seats) {
                   echo '
                     <li>
                       <label>
                         <input type="checkbox" id="seat-' . $seats . '" name="seats[]" />
                         <span>' . $seats . '</span>
                       </label>
                     </li>
                   ';
                 }
              ?>
            </ul>
          </div>

          <div class="filter-group">
            <h3>Паливо</h3>
            <ul class="filter-list">
              <?php
                foreach ($fuelTypes as $fuel) {
                  echo '
                    <li>
                      <label>
                        <input type="checkbox" id="fuel-' . strtolower($fuel) . '" name="fuel[]" />
                        <span>' . $fuelTypesToShow[array_search($fuel, $fuelTypes)] . '</span>
                      </label>
                    </li>
                  ';
                }
              ?>
            </ul>
          </div>

          <div class="filter-group">
            <h3>Колір</h3>
            <div class="color-swatches">
              <?php
                foreach ($colors as $color) {
                  echo '
                    <label title="' . ucfirst($color) . '">
                      <input type="checkbox" id="color-' . $color . '" name="color[]" />
                      <span class="swatch swatch-' . $color . '"></span>
                    </label>
                  ';
                }
              ?>
            </div>
          </div>

          <div class="filter-group">
            <h3>Ціна</h3>
            <?php
              $minPrice = 0;
              $maxPrice = 0;
              foreach ($cars as $car) {
                if ($car["price"] > $maxPrice) {
                  $maxPrice = $car["price"];
                }
                if ($minPrice === 0 || $car["price"] < $minPrice) {
                  $minPrice = $car["price"];
                }
              }

              echo '
                <div class="price-range-value">
                  '. number_format($maxPrice) .'  грн
                </div>
                <input
                  id="price-range"
                  name="price"
                  type="range"
                  class="price-slider"
                  min="' . $minPrice . '"
                  max="' . $maxPrice . '"
                  step="5"
                  value="' . $maxPrice . '"
                />
                <div class="price-display">
                    <span>' . number_format($minPrice) . '</span>
                    <span>' . number_format($maxPrice) . '</span>
                </div>
              ';
            ?>
          </div>

          <button type="reset" class="filter-reset">Очистити всі фільтри</button>
        </form>
      </aside>

      <!-- Catalogue -->
      <main>
        <div class="cars-toolbar">
          <?php
            echo '<span class="cars-count">Автомобілів: ' . count($cars) . '</span>';
          ?>
          <select class="cars-sort" id="cars-sort">
            <option value="default">Рекомендовані</option>
            <option value="price-asc">Від дешевих до дорогих</option>
            <option value="price-desc">Від дорогих до дешевих</option>
            <option value="new">Нові першими</option>
          </select>
        </div>

        <div class="cars-grid">
          <?php
            foreach ($cars as $car) {
              echo '
                <a href="#"
                  id="car-' . $car["car_id"] . '"
                  class="car-card"
                  data-name="' . $car["car_name"] . '"
                  data-model="' . $car["model_name"] . '"
                  data-type="' . $car["body_type"] . '"
                  data-seats="' . $car["seats"] . '"
                  data-fuel="' . $car["fuel"] . '"
                  data-colors="' . implode(",", $car["colors"]) . '"  
                  data-price="' . $car["price"] . '"
                  data-new="' . ($car["release_year"] === date("Y") ? "true" : "false") . '"
                >
                  <div class="car-image" style="background-image: url(\'' . $car["image_url"] . '\')">
                    ' . ($car["release_year"] === date("Y") ? '<span class="car-badge">Новинка</span>' : '') . '
                    ' . ($car["fuel"] === "electric" ? '<span class="car-badge">Electric</span>' : '') . '
                  </div>
                  <div class="car-info">
                    <div class="car-type">' . ucfirst($car["body_type"]) . ' · ' . $car["model_name"] . '</div>
                    <h3 class="car-name">' . $car["car_name"] . '</h3>
                    <div class="car-extras">
                      <hr class="car-divider" />
                      <div class="car-extra">
                        <p class="car-extra-value">' . $car["engine_power"] . ' к.с.</p>
                        <p class="car-extra-label">Потужність</p>
                      </div>
                      <div class="car-extra">
                        <p class="car-extra-value">' . $car["acceleration"] . ' с</p>
                        <p class="car-extra-label">Прискорення 0-100 км/год</p>
                      </div>
                      <div class="car-extra">
                        <p class="car-extra-value">' . $car["max_speed"] . ' км/год</p>
                        <p class="car-extra-label">Максимальна швидкість</p>
                      </div>
                      <div class="car-extra">
                        <p class="car-extra-value">' . $car["seats"] . '</p>
                        <p class="car-extra-label">Кількість місць</p>
                      </div>
                      <div class="car-extra">
                        <p class="car-extra-value">' . $fuelTypesToShow[array_search($car["fuel"], $fuelTypes)] . '</p>
                        <p class="car-extra-label">Тип палива</p>
                      </div>
                      <hr class="car-divider" />
                    </div>
                    <div class="car-meta">
                      <div>
                        <span class="car-price-from">Від</span>
                        <span class="car-price">' . number_format($car["price"]) . ' грн</span>
                      </div>
                      <div class="car-color-dots">';
                        foreach ($car["colors"] as $color) {
                          echo '<span class="car-color-dot" style="background:' . $color . '"></span>';
                        }
                      echo '</div>
                    </div>
                  </div>
                </a>
              ';
            }
          ?>
        </div>
      </main>
    </div>

    <footer class="site-footer">
      <div class="footer-inner">
        <div class="footer-bottom">
          <span>© 2026 Dr. Ing. h.c. F. Porsche AG</span>
          <ul class="footer-bottom-links">
            <li><a href="../index.php">Головна</a></li>
            <li><a href="../pages/auth.php">Увійти</a></li>
            <li><a href="../pages/admin-cars.php">Адмін</a></li>
          </ul>
        </div>
      </div>
    </footer>

    <script src="../services/filter.js"></script>
  </body>
</html>
