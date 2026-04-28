<?php
  $car = [
    "name" => $_POST["car-name"] ?? "",
    "model" => $_POST["car-model"] ?? "",
    "year" => $_POST["car-year"] ?? "",
    "type" => $_POST["car-type"] ?? "",
    "seats" => $_POST["car-seats"] ?? "",
    "fuel" => $_POST["car-fuel"] ?? "",
    "power" => $_POST["car-power"] ?? "",
    "acceleration" => $_POST["car-acceleration"] ?? "",
    "maxSpeed" => $_POST["car-max-speed"] ?? "",
    "price" => $_POST["car-price"] ?? 0,
    "colors" => $_POST["colors"] ?? [],
    "image" => $_POST["car-image"] ?? "",
    "isNew" => ($_POST["car-year"] == 2026 ? "Yes" : "No"),
    "isElectric" => ($_POST["car-fuel"] == "Electric" ? "Yes" : "No")
  ];

  echo "Car Name: " . $car["name"] . "<br>";
  echo "Car Model: " . $car["model"] . "<br>";
  echo "Car Year: " . $car["year"] . "<br>";
  echo "Car Type: " . $car["type"] . "<br>";
  echo "Car Seats: " . $car["seats"] . "<br>";
  echo "Car Fuel: " . $car["fuel"] . "<br>";
  echo "Car Power: " . $car["power"] . "<br>";
  echo "Car Acceleration: " . $car["acceleration"] . "<br>";
  echo "Car Max Speed: " . $car["maxSpeed"] . "<br>";
  echo "Car Price: " . $car["price"] . "<br>";
  echo "Car Colors: " . implode(", ", $car["colors"]) . "<br>";
  echo "Car Image: " . $car["image"] . "<br>";
  echo "Is New: " . $car["isNew"] . "<br>";
  echo "Is Electric: " . $car["isElectric"] . "<br>";
?>