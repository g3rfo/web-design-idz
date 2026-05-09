<?php
  $timeout = 30 * 24 * 60 * 60; // 30 days
  require_once __DIR__ . "/../config/db.php";

  function checkUserAuth($pathToRedirect = "index.php") {
    global $pdo;
    session_start();

    if (isset($_SESSION['user'])) {
      return [
        'is_logged_in' => true,
        'is_admin' => $_SESSION["user"]["extended_access"] === true
      ];
    }

    if (isset($_COOKIE['auth_token'])) {   
      $token = $_COOKIE['auth_token'];
      $stmt = $pdo->prepare("
        SELECT first_name, last_name, email, extended_access
        FROM users
        WHERE auth_token = :token
      ");

      $stmt->execute(['token' => $token]);
      $user = $stmt->fetch(PDO::FETCH_ASSOC);

      if ($user) {
        $_SESSION['user'] = $user;
        setToken($user['email']);
        return [
          'is_logged_in' => true,
          'is_admin' => $user["extended_access"] === true
        ];
      }
    }

    session_unset();
    session_destroy();
    
    if ($pathToRedirect !== "index.php") {
      header("Location: $pathToRedirect");
      exit();
    }
  }

  function setToken($email) {
    global $pdo;
    global $timeout;
    $token = bin2hex(random_bytes(16));
    
    $stmt = $pdo->prepare("UPDATE users SET auth_token = :token WHERE email = :email");
    $stmt->execute(['token' => $token, 'email' => $email]);
    
    setcookie("auth_token", $token, [
        "expires" => time() + $timeout,
        "path" => "/",
        "httponly" => true,
        "secure" => isset($_SERVER['HTTPS']),
        "samesite" => "Strict"
    ]);
  }
?>