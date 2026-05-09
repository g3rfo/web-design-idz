<?php
  session_start();
  require_once __DIR__ . "/../apiServices/registerUserService.php";
  require_once __DIR__ . "/../apiServices/loginUserService.php";
  require_once __DIR__ . "/../apiServices/sessionService.php";
  
  $user = [
    "firstName" => $_POST["first-name"] ?? "",
    "lastName" => $_POST["last-name"] ?? "",
    "email" => $_POST["email"] ?? "",
    "password" => $_POST["password"] ?? "",
  ];
  
  $hashed_password = password_hash($user["password"], PASSWORD_DEFAULT);
  
  $registrationSuccess = registerUser(
    $user["firstName"],
    $user["lastName"],
    $user["email"],
    $hashed_password
  );

  if ($registrationSuccess) {
    $authenticatedUser = loginUser($user['email'], $user['password']);
  
    if (!$authenticatedUser) {
      header("Location: ../pages/auth.php");
      exit();
    }
  
    $_SESSION["user"] = $authenticatedUser;
  
    setToken($user["email"]);
  }

  header("Location: ../index.php");
  exit();
?>