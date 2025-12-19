<?php
$title = "Бронирование";
$page_image = "images/create-booking.jpg";
require_once 'db.php';
require_once 'auth.php';
require_login();

$err = '';
$user = $_SESSION['user'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $dt     = $_POST['booking_datetime'] ?? '';
  $guests = (int)($_POST['guests'] ?? 0);
  $phone  = trim($_POST['contact_phone'] ?? '');

  if ($dt === '' || $guests <= 0 || $phone === '') {
    $err = "Заполни корректно все поля";
  } else {
    $stmt = $pdo->prepare("INSERT INTO bookings (user_id, booking_datetime, guests, contact_phone, status)
                           VALUES (?, ?, ?, ?, 'Новое')");
    $stmt->execute([$user['id'], $dt, $guests, $phone]);
    header("Location: my_bookings.php");
    exit;
  }
}

require_once 'layout_top.php';
?>

<section class="page-hero">
  <img src="<?= htmlspecialchars($page_image) ?>" alt="Формирование заявки" class="page-hero__img">
</section>

<div class="grid grid-2">
  <div class="card">
    <h2>Новое бронирование</h2>
    <p class="muted">Укажи дату/время, количество гостей и контактный телефон.</p>
  </div>

  <div class="card">
    <?php if ($err) echo "<div class='alert alert-error'>$err</div>"; ?>

    <form class="form" method="post">
      <div>
        <div class="label">Дата и время</div>
        <input class="input" type="datetime-local" name="booking_datetime" required>
      </div>

      <div>
        <div class="label">Количество гостей</div>
        <input class="input" type="number" name="guests" min="1" required>
      </div>

      <div>
        <div class="label">Контактный телефон</div>
        <input class="input" name="contact_phone" required>
      </div>

      <button class="btn btn-primary" type="submit">Создать бронирование</button>
      <a class="btn" href="my_bookings.php">К моим бронированиям</a>
    </form>
  </div>
</div>

<?php require_once 'layout_bottom.php'; ?>
