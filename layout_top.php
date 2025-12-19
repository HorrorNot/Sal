<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$user = $_SESSION['user'] ?? null;
?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title ?? 'Ябудукушац') ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="nav">
    <div class="container nav-inner">
      <div class="brand">
        <div class="logo">🍽️</div>
        <div>
          <div>Ябудукушац</div>
          <div class="sub">Система бронирования</div>
        </div>
      </div>

      <div class="nav-links">
        <a class="btn" href="index.php">Главная</a>

        <?php if (!$user): ?>
          <a class="btn" href="login.php">Войти</a>
          <a class="btn btn-primary" href="register.php">Регистрация</a>
        <?php else: ?>
          <a class="btn" href="create_booking.php">Бронь</a>
          <a class="btn" href="my_bookings.php">Мои брони</a>
          <?php if (($user['role'] ?? 'user') === 'admin'): ?>
            <a class="btn btn-success" href="admin.php">Админ</a>
          <?php endif; ?>
          <a class="btn" href="logout.php">Выйти</a>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="container">
