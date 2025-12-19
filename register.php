<?php
$title = "Регистрация";
$page_image = "images/register.jpg";
require_once 'db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $login = trim($_POST['login'] ?? '');
  $pass  = $_POST['password'] ?? '';
  $pass2 = $_POST['password2'] ?? '';
  $first = trim($_POST['first_name'] ?? '');
  $last  = trim($_POST['last_name'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $email = trim($_POST['email'] ?? '');

  if ($login === '' || $pass === '' || $first === '' || $last === '' || $phone === '' || $email === '') {
    $err = "Заполни все поля";
  } elseif ($pass !== $pass2) {
    $err = "Пароли не совпадают";
  } else {
    $hash = password_hash($pass, PASSWORD_BCRYPT);
    try {
      $stmt = $pdo->prepare("INSERT INTO users (login, password_hash, first_name, last_name, phone, email, role)
                             VALUES (?, ?, ?, ?, ?, ?, 'user')");
      $stmt->execute([$login, $hash, $first, $last, $phone, $email]);

      header("Location: login.php");
      exit;
    } catch (PDOException $e) {
      $err = "Ошибка регистрации (возможно логин уже занят)";
    }
  }
}

require_once 'layout_top.php';
?>

<section class="page-hero">
  <img src="<?= htmlspecialchars($page_image) ?>" alt="Регистрация" class="page-hero__img">
</section>

<div class="grid grid-2">
  <div class="card">
    <h2>Регистрация</h2>
    <p class="muted">Создай аккаунт, чтобы бронировать столик и оставлять отзывы.</p>
  </div>

  <div class="card">
    <?php if ($err) echo "<div class='alert alert-error'>$err</div>"; ?>

    <form class="form" method="post">
      <div><div class="label">Логин</div>
        <input class="input" name="login" required>
      </div>

      <div><div class="label">Пароль</div>
        <input class="input" type="password" name="password" required>
      </div>

      <div><div class="label">Повтор пароля</div>
        <input class="input" type="password" name="password2" required>
      </div>

      <div><div class="label">Имя</div>
        <input class="input" name="first_name" required>
      </div>

      <div><div class="label">Фамилия</div>
        <input class="input" name="last_name" required>
      </div>

      <div><div class="label">Телефон</div>
        <input class="input" name="phone" required>
      </div>

      <div><div class="label">Email</div>
        <input class="input" name="email" required>
      </div>

      <button class="btn btn-primary" type="submit">Зарегистрироваться</button>
      <a class="btn" href="login.php">Уже есть аккаунт</a>
    </form>
  </div>
</div>

<?php require_once 'layout_bottom.php'; ?>
