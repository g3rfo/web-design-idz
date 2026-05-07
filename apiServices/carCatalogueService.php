<?php
  require_once __DIR__ . '/../config/db.php';
  function getCarCatalogue() {
    global $pdo;
    $car_catalogue = [];

    $stmt = $pdo->query("
      SELECT
        car_id,
        model_name,
        car_name,
        release_year,
        body_type,
        seats,
        fuel,
        engine_power,
        acceleration,
        max_speed,
        price,
        image_url
      FROM car_catalogue
      NATURAL JOIN car_models;
    ");

    $car_catalogue = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($car_catalogue as $car) {
      $stmt = $pdo->query("
        SELECT color_name
        FROM car_colors_options
        NATURAL JOIN car_colors
        WHERE car_id = '" . $car["car_id"] . "'
      ");
      $car_catalogue[array_search($car, $car_catalogue)]["colors"] = $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
    
    return $car_catalogue;
  }
?>