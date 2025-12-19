<?php
$title = "Вход";
$page_image = "images/login.jpg";
require_once 'db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $login = trim($_POST['login'] ?? '');
  $pass  = $_POST['password'] ?? '';

  $stmt = $pdo->prepare("SELECT * FROM users WHERE login = ? LIMIT 1");
  $stmt->execute([$login]);
  $user = $stmt->fetch();

  if (!$user || !password_verify($pass, $user['password_hash'])) {
    $err = "Неверный логин или пароль";
  } else {
    unset($user['password_hash']);
    $_SESSION['user'] = $user;
    header("Location: index.php");
    exit;
  }
}

require_once 'layout_top.php';
?>

<section class="page-hero">
  <img src="<?= htmlspecialchars($page_image) ?>" alt="Авторизация" class="page-hero__img">
</section>

<div class="grid grid-2">
  <div class="card">
    <h2>Вход</h2>
    <p class="muted">Введи логин и пароль, чтобы перейти к бронированиям.</p>
  </div>

  <div class="card">
    <?php if ($err) echo "<div class='alert alert-error'>$err</div>"; ?>

    <form class="form" method="post">
      <div>
        <div class="label">Логин</div>
        <input class="input" name="login" placeholder="login" required>
      </div>

      <div>
        <div class="label">Пароль</div>
        <input class="input" type="password" name="password" placeholder="password" required>
      </div>

      <button class="btn btn-primary" type="submit">Войти</button>
      <a class="btn" href="register.php">Регистрация</a>
    </form>
  </div>
</div>

<?php require_once 'layout_bottom.php'; ?>
