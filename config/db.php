<?php
  $pdo = new PDO(
    "pgsql:host=localhost;dbname=web_idz",
    "postgres",
    "password123"
  );

  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>