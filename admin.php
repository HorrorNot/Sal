<?php
$title = "Панель администратора";
$page_image = "images/admin.jpg";

require_once 'db.php';
require_once 'auth.php';
require_admin();

/* Обработка смены статуса */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_id'], $_POST['status'])) {
  $id = (int)$_POST['booking_id'];
  $status = $_POST['status'];

  $allowed = ['Новое','Посещение состоялось','Отменено'];
  if (in_array($status, $allowed, true)) {
    $stmt = $pdo->prepare("UPDATE bookings SET status=?, updated_at=NOW() WHERE id=?");
    $stmt->execute([$status, $id]);
  }
  header("Location: admin.php");
  exit;
}

/* Данные для таблиц */
$bookings = $pdo->query("
  SELECT b.*, u.login
  FROM bookings b
  JOIN users u ON u.id = b.user_id
  ORDER BY b.booking_datetime DESC
")->fetchAll();

$reviews = $pdo->query("
  SELECT r.*, u.login, b.booking_datetime
  FROM reviews r
  JOIN users u ON u.id = r.user_id
  JOIN bookings b ON b.id = r.booking_id
  ORDER BY r.created_at DESC
")->fetchAll();

require_once 'layout_top.php';
?>

<section class="page-hero">
  <img class="page-hero__img" src="<?= htmlspecialchars($page_image) ?>" alt="Панель администратора">
</section>

<div class="card">
  <h2>Панель администратора</h2>
  <p class="muted">Изменяй статус бронирований и просматривай отзывы.</p>

  <div style="height:14px"></div>

  <h3>Бронирования</h3>
  <div class="table-wrap">
    <table>
      <tr>
        <th>ID</th>
        <th>Пользователь</th>
        <th>Дата/время</th>
        <th>Гостей</th>
        <th>Телефон</th>
        <th>Статус</th>
        <th>Изменить</th>
      </tr>

      <?php foreach ($bookings as $b): ?>
      <tr>
        <td><?= (int)$b['id'] ?></td>
        <td><?= htmlspecialchars($b['login']) ?></td>
        <td><?= htmlspecialchars($b['booking_datetime']) ?></td>
        <td><?= (int)$b['guests'] ?></td>
        <td><?= htmlspecialchars($b['contact_phone']) ?></td>
        <td><?= htmlspecialchars($b['status']) ?></td>
        <td>
          <form method="post" style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
            <input type="hidden" name="booking_id" value="<?= (int)$b['id'] ?>">
            <select class="input" name="status" style="max-width:240px;">
              <?php foreach (['Новое','Посещение состоялось','Отменено'] as $st): ?>
                <option value="<?= $st ?>" <?= ($b['status']===$st?'selected':'') ?>><?= $st ?></option>
              <?php endforeach; ?>
            </select>
            <button class="btn btn-success" type="submit">Сохранить</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </table>
  </div>

  <div style="height:18px"></div>

  <h3>Отзывы</h3>
  <div class="table-wrap">
    <table>
      <tr>
        <th>ID</th>
        <th>Пользователь</th>
        <th>Бронь (дата/время)</th>
        <th>Рейтинг</th>
        <th>Комментарий</th>
        <th>Создан</th>
      </tr>

      <?php foreach ($reviews as $r): ?>
      <tr>
        <td><?= (int)$r['id'] ?></td>
        <td><?= htmlspecialchars($r['login']) ?></td>
        <td><?= htmlspecialchars($r['booking_datetime']) ?></td>
        <td><?= (int)$r['rating'] ?></td>
        <td><?= nl2br(htmlspecialchars($r['comment'])) ?></td>
        <td><?= htmlspecialchars($r['created_at']) ?></td>
      </tr>
      <?php endforeach; ?>
    </table>
  </div>
</div>

<?php require_once 'layout_bottom.php'; ?>
