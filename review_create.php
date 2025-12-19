<?php
require_once 'db.php';
require_once 'auth.php';
require_login();

$user = $_SESSION['user'];
$booking_id = (int)($_GET['booking_id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM bookings WHERE id=? AND user_id=? LIMIT 1");
$stmt->execute([$booking_id, $user['id']]);
$booking = $stmt->fetch();
if (!$booking) exit("Бронирование не найдено");

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $rating  = (int)($_POST['rating'] ?? 0);
  $comment = trim($_POST['comment'] ?? '');

  if ($rating < 1 || $rating > 5 || $comment === '') {
    $err = "Рейтинг 1-5 и комментарий обязателен";
  } else {
    try {
      $stmt = $pdo->prepare("INSERT INTO reviews (booking_id, user_id, rating, comment)
                             VALUES (?, ?, ?, ?)");
      $stmt->execute([$booking_id, $user['id'], $rating, $comment]);
      header("Location: my_bookings.php");
      exit;
    } catch (PDOException $e) {
      $err = "Отзыв уже существует для этого бронирования";
    }
  }
}
?>
<!doctype html><meta charset="utf-8">
<h2>Оставить отзыв</h2>
<?php if ($err) echo "<p style='color:red'>$err</p>"; ?>
<form method="post">
  <label>Рейтинг (1-5):</label><br>
  <input type="number" name="rating" min="1" max="5" required><br>
  <label>Комментарий:</label><br>
  <textarea name="comment" required></textarea><br><br>
  <button type="submit">Отправить</button>
</form>
<p><a href="my_bookings.php">Назад</a></p>
