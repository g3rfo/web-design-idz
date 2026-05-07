<?php
  require_once __DIR__ ."/../apiServices/deleteCarFromCatalogueService.php";

  $carId = filter_input(INPUT_GET, 'car_id', FILTER_VALIDATE_INT);

  if ($carId === false) {
    header("Location: /web-design/idz/pages/admin-cars.php");
    exit();
  }

  deleteCarFromCatalogue($carId);
  header("Location: /web-design/idz/pages/admin-cars.php");
  exit();
?>