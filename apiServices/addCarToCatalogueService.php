<?php
  require_once __DIR__ . '/../config/db.php';
  function addCarToCatalogue($carData) {
    global $pdo;
    $stmt = $pdo->prepare("
      INSERT INTO car_catalogue (
        model_id, car_name, release_year,
        body_type, seats, fuel,
        engine_power, acceleration, max_speed,
        price, image_url
      )
      VALUES (
        (SELECT model_id FROM car_models WHERE model_name = :model_name),
        :car_name, :release_year,
        :body_type, :seats, :fuel,
        :engine_power, :acceleration, :max_speed,
        :price, :image_url
      )
      RETURNING car_id
    ");
    $stmt->execute([
      ':model_name' => $carData['model_name'],
      ':car_name' => $carData['car_name'],
      ':release_year' => $carData['release_year'],
      ':body_type' => $carData['body_type'],
      ':seats' => $carData['seats'],
      ':fuel' => $carData['fuel'],
      ':engine_power' => $carData['engine_power'],
      ':acceleration' => $carData['acceleration'],
      ':max_speed' => $carData['max_speed'],
      ':price' => $carData['price'],
      ':image_url' => $carData['image_url']
    ]);

    $stmt = $carId = $stmt->fetchColumn();
  
    $stmt = $pdo->prepare('
      INSERT INTO car_colors_options (car_id, color_id)
      VALUES (
        :car_id,
        (SELECT color_id FROM car_colors WHERE color_name = :color_name)
      )
    ');

    foreach ($carData['colors'] as $color) {
      $stmt->execute([
        'car_id' => $carId,
        'color_name' => $color
      ]);
    }
  }
?>