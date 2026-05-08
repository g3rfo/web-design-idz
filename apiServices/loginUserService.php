<?php
  require_once(__DIR__ . ("/../config/db.php"));

  function loginUser($email, $password) {
    global $pdo;

    $stmt = $pdo->prepare("
      SELECT
        first_name,
        last_name,
        email,
        password_hash,
        extended_access
      FROM users
      WHERE email = :email"
    );
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
      if (password_verify($password, $user['password_hash'])) {
        return [
          "first_name" => $user["first_name"],
          "last_name" => $user["last_name"],
          "email" => $user["email"],
          "extended_access" => $user["extended_access"]
        ];
      }
    }

    return false;
  }
?>