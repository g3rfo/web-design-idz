<?php
  require_once __DIR__ . "/../config/db.php";
  global $pdo;
  session_start();

  if (isset($_SESSION['user'])) {
    $email = $_SESSION['user']['email'];

    $stmt = $pdo->prepare("
      UPDATE users
      SET auth_token = NULL
      WHERE email = :email
    ");
    $stmt->execute(['email' => $email]);
  }

  session_unset();
  session_destroy();

  setcookie("auth_token", "", time() - 3600, "/");
  
  header("Location: ../index.php");
  exit();
?>