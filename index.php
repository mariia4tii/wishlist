<?php
require_once 'config.php';

// Получаем все элементы
$stmt = $pdo->query("SELECT * FROM wishlist ORDER BY created_at DESC");
$items = $stmt->fetchAll();
?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Wishlist — Список желаний</title>
  <!-- Bootstrap CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="index.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="index.php">Wishlist</a>
    <div>
      <a class="btn btn-light" href="add.php">Добавить желание</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
  <?php if (!empty($_GET['msg'])): ?>
    <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
  <?php endif; ?>

  <h3>Список желаний</h3>
  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead>
        <tr>
          <th>Название</th>
          <th>Описание</th>
          <th>Цена</th>
          <th>Ссылка</th>
          <th>Статус</th>
          <th>Добавлено</th>
          <th>Действия</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($items) === 0): ?>
          <tr><td colspan="7" class="text-center">Записей нет. Добавьте первую!</td></tr>
        <?php else: ?>
          <?php foreach ($items as $it): ?>
            <tr>
              <td><?= htmlspecialchars($it['title']) ?></td>
              <td><?= nl2br(htmlspecialchars($it['description'])) ?></td>
              <td>
                <?= $it['price'] !== null ? number_format($it['price'], 2, ',', ' ') . " Byn" : '-' ?>
              </td>
              <td>
                <?php if (!empty($it['link'])): ?>
                  <a class="wishlist-link" href="<?= htmlspecialchars($it['link']) ?>" target="_blank" rel="noopener">Открыть</a>
                <?php else: ?> - <?php endif; ?>
              </td>
              <td>
                <?php if ($it['status'] === 'куплено'): ?>
                  <span class="badge bg-success">куплено</span>
                <?php else: ?>
                  <span class="badge bg-secondary">в планах</span>
                <?php endif; ?>
              </td>
              <td class="date-cell"><?= htmlspecialchars($it['created_at']) ?></td>
              <td>
                <!-- Edit (GET) -->
                <a class="btn1 btn1-outline-primary" href="edit.php?id=<?= $it['id'] ?>">Редактировать</a>

                <!-- Toggle status (POST) -->
                <form action="update_status.php" method="post" style="display:inline-block;">
                  <input type="hidden" name="id" value="<?= $it['id'] ?>">
                  <input type="hidden" name="status" value="<?= $it['status'] === 'в планах' ? 'куплено' : 'в планах' ?>">
                  <button type="submit" class="btn1 btn1-outline-success">
                    <?= $it['status'] === 'в планах' ? 'Отметить купленным' : 'Вернуть в планы' ?>
                  </button>
                </form>

                <!-- Delete (POST) -->
                <form action="delete.php" method="post" style="display:inline-block;" onsubmit="return confirm('Удалить эту запись?');">
                  <input type="hidden" name="id" value="<?= $it['id'] ?>">
                  <button type="submit" class="btn1 btn1-outline-danger">Удалить</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Bootstrap JS (опционально для некоторых компонентов) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
