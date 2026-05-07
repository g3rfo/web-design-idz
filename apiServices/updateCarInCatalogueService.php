<?php 
  require_once __DIR__ . "/../config/db.php";

  function updateCarInCatalogue($carId, $carData) {
    global $pdo;

    $stmt = $pdo->prepare("
      UPDATE car_catalogue
      SET
        car_name = :car_name,
        model_id = (SELECT model_id FROM car_models WHERE model_name = :model_name),
        release_year = :release_year,
        body_type = :body_type,
        seats = :seats,
        fuel = :fuel,
        engine_power = :engine_power,
        acceleration = :acceleration,
        max_speed = :max_speed,
        price = :price,
        image_url = :image_url
      WHERE car_id = :car_id
    ");
    $stmt->execute([
      ':car_name' => $carData['car_name'],
      ':model_name' => $carData['model_name'],
      ':release_year' => $carData['release_year'],
      ':body_type' => $carData['body_type'],
      ':seats' => $carData['seats'],
      ':fuel' => $carData['fuel'],
      ':engine_power' => $carData['engine_power'],
      ':acceleration' => $carData['acceleration'],
      ':max_speed' => $carData['max_speed'],
      ':price' => $carData['price'],
      ':image_url' => $carData['image_url'],
      ':car_id' => $carId,
    ]);

    $stmt = $pdo->prepare("DELETE FROM car_colors_options WHERE car_id = :car_id");
    $stmt->execute([':car_id' => $carId]);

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