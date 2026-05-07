<?php
  require_once __DIR__ . '/../config/db.php';
  function deleteCarFromCatalogue($carId) {
    global $pdo;
    $stmt = $pdo->prepare('DELETE FROM car_colors_options WHERE car_id = :car_id');
    $stmt->execute([':car_id' => $carId]);

    $stmt = $pdo->prepare('DELETE FROM car_catalogue WHERE car_id = :car_id');
    $stmt->execute([':car_id' => $carId]);
  }
?>