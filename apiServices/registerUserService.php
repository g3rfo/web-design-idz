<?php
  require_once __DIR__ . "/../config/db.php";

  function registerUser($first_name, $last_name, $email, $password) {
    global $pdo;

    $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = :email");
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
      return false;
    }

    $stmt = $pdo->prepare("
      INSERT INTO users (first_name, last_name, email, password_hash)
      VALUES (:first_name, :last_name, :email, :password_hash)
    ");
    $stmt->execute([
      'first_name' => $first_name,
      'last_name' => $last_name,
      'email' => $email,
      'password_hash' => $password
    ]);

    return true;
  }
?>
