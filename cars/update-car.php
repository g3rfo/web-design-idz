<?php
  require_once __DIR__ . "/../apiServices/updateCarInCatalogueService.php";
  $carId = filter_input(INPUT_GET, 'car_id', FILTER_VALIDATE_INT);

  $car = [
    "car_name" => $_POST["car-name"] ?? "",
    "model_name" => $_POST["car-model"] ?? "",
    "release_year" => $_POST["car-year"] ?? "",
    "body_type" => $_POST["car-type"] ?? "",
    "seats" => $_POST["car-seats"] ?? "",
    "fuel" => $_POST["car-fuel"] ?? "",
    "engine_power" => $_POST["car-power"] ?? "",
    "acceleration" => $_POST["car-acceleration"] ?? "",
    "max_speed" => $_POST["car-max-speed"] ?? "",
    "price" => $_POST["car-price"] ?? 0,
    "colors" => $_POST["colors"] ?? [],
    "image_url" => $_POST["car-image"] ?? "",
  ];

  updateCarInCatalogue($carId, $car);
  header("Location: /web-design/idz/pages/admin-cars.php");
  exit();
?>