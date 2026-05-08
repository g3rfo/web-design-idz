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

  require_once __DIR__ ."/../apiServices/carCatalogueService.php";
  require_once __DIR__ ."/../config/constants.php";
  $cars = getCarCatalogue();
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
            <h1>Список автомобілів</h1>
          </div>
          <div style="display: flex; gap: 12px">
            <a href="../index.php" class="btn btn-outline">Повернутися до сайту</a>
          </div>
        </header>

        <!-- Cars table -->
        <section class="admin-card" id="inventory">
          <div class="admin-card-header">
            <h2>Всі автомобілі</h2>
          </div>
          <table class="admin-table">
            <thead>
              <tr>
                <th></th>
                <th>Назва</th>
                <th>Модель</th>
                <th>Кузов</th>
                <th>Колір</th>
                <th>Ціна</th>
                <th>Статус</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              <?php
                foreach ($cars as $car) {
                  echo '
                    <tr>
                      <td>
                        <div class="car-thumb" style="background-image: url(\'' . $car["image_url"] . '\')"></div>
                      </td>
                      <td><strong>' . $car["car_name"] . '</strong></td>
                      <td>' . $car["model_name"] . '</td>
                      <td>' . BODY_TYPES_TO_SHOW[array_search($car["body_type"], BODY_TYPES)] . '</td>
                      <td>' . implode(', ', $car["colors"]) . '</td>
                      <td>' . number_format($car["price"]) . ' грн</td>
                      <td><span class="tag tag-published">Опубліковано</span></td>
                      <td>
                        <div class="row-actions">
                          <a href="../pages/admin-update-car.php?car_id=' . (int)$car['car_id'] . '"">Редагувати</a>
                          <a href="../cars/delete-car.php?car_id=' . (int)$car['car_id'] . '" class="delete">Видалити</a>
                        </div>
                      </td>
                    </tr>
                  ';
                }
              ?>
            </tbody>
          </table>
        </section>
      </main>
    </div>
  </body>
</html>
