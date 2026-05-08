<?php
  session_start();
  require_once __DIR__ . ("/../apiServices/loginUserService.php");
  require_once __DIR__ . ("/../apiServices/sessionService.php");

  $user = [
    "email" => $_POST["email"] ?? "",
    "password" => $_POST["password"] ?? "",
    "remember" => isset($_POST["remember-me"])
  ];

  $authenticatedUser = loginUser($user['email'], $user['password']);
  
  if (!$authenticatedUser) {
    header("Location: ../pages/auth.php");
    exit();
  }

  $_SESSION["user"] = $authenticatedUser;
  
  if ($user["remember"]) {
    setToken($user["email"]);
  }

  header("Location: ../index.php");
  exit();
?>