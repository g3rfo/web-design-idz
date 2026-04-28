<?php
  $user = [
    "firstName" => $_POST["first-name"] ?? "",
    "lastName" => $_POST["last-name"] ?? "",
    "email" => $_POST["email"] ?? "",
    "password" => $_POST["password"] ?? "",
  ];

  echo "First Name: " . $user["firstName"] . "<br>";
  echo "Last Name: " . $user["lastName"] . "<br>";
  echo "Email: " . $user["email"] . "<br>";
  echo "Password: " . $user["password"] . "<br>";
?>