<?php
$title = "Мои бронирования";
$page_image = "images/my-bookings.jpg";
require_once 'db.php';
require_once 'auth.php';
require_login();

$user = $_SESSION['user'];

if (isset($_GET['cancel'])) {
  $id = (int)$_GET['cancel'];
  $stmt = $pdo->prepare("UPDATE bookings SET status='Отменено', updated_at=NOW()
                         WHERE id=? AND user_id=?");
  $stmt->execute([$id, $user['id']]);
  header("Location: my_bookings.php");
  exit;
}

$stmt = $pdo->prepare("
  SELECT b.*,
         r.id AS review_id
  FROM bookings b
  LEFT JOIN reviews r ON r.booking_id = b.id
  WHERE b.user_id=?
  ORDER BY b.booking_datetime DESC
");
$stmt->execute([$user['id']]);
$rows = $stmt->fetchAll();

require_once 'layout_top.php';

function status_badge($s) {
  if ($s === 'Новое') return "<span class='status s-new'>Новое</span>";
  if ($s === 'Посещение состоялось') return "<span class='status s-done'>Посещение состоялось</span>";
  return "<span class='status s-cancel'>Отменено</span>";
}
?>

<section class="page-hero">
  <img src="<?= htmlspecialchars($page_image) ?>" alt="Просмотр заявок" class="page-hero__img">
</section>

<div class="card">
  <h2>Мои бронирования</h2>
  <p class="muted">Здесь отображаются все ваши заявки на бронирование.</p>

  <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:10px;">
    <a class="btn btn-primary" href="create_booking.php">+ Новое бронирование</a>
  </div>

  <div style="height:14px"></div>

  <div class="table-wrap">
    <table>
      <tr>
        <th>ID</th>
        <th>Дата/время</th>
        <th>Гостей</th>
        <th>Телефон</th>
        <th>Статус</th>
        <th>Действия</th>
      </tr>

      <?php foreach ($rows as $r): ?>
        <tr>
          <td><?= (int)$r['id'] ?></td>
          <td><?= htmlspecialchars($r['booking_datetime']) ?></td>
          <td><?= (int)$r['guests'] ?></td>
          <td><?= htmlspecialchars($r['contact_phone']) ?></td>
          <td><?= status_badge($r['status']) ?></td>
          <td style="white-space:nowrap;">
            <?php if ($r['status'] !== 'Отменено'): ?>
              <a class="btn btn-danger" href="?cancel=<?= (int)$r['id'] ?>"
                 onclick="return confirm('Отменить бронирование?')">Отменить</a>
            <?php endif; ?>

            <?php if (empty($r['review_id'])): ?>
              <a class="btn" href="review_create.php?booking_id=<?= (int)$r['id'] ?>">Оставить отзыв</a>
            <?php else: ?>
              <span class="muted">Отзыв оставлен</span>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
</div>

<?php require_once 'layout_bottom.php'; ?>
