<?php
  $user = [
    "email" => $_POST["email"] ?? "",
    "password" => $_POST["password"] ?? "",
    "remember" => isset($_POST["remember-me"])
  ];

  echo "Email: " . $user["email"] . "<br>";
  echo "Password: " . $user["password"] . "<br>";
  echo "Remember me: " . ($user["remember"] ? "Yes" : "No") . "<br>";
?>