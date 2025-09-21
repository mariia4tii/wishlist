<?php
require_once 'config.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = $_POST['price'] !== '' ? trim($_POST['price']) : null;
    $link = trim($_POST['link'] ?? '');
    $status = 'в планах';

    // Валидация
    if ($title === '') {
        $errors[] = 'Название обязательно.';
    } elseif (mb_strlen($title) > 255) {
        $errors[] = 'Название не должно превышать 255 символов.';
    }

    if ($price !== null && !is_numeric($price)) {
        $errors[] = 'Цена должна быть числом.';
    }

    if ($link !== '' && !filter_var($link, FILTER_VALIDATE_URL)) {
        $errors[] = 'Ссылка имеет неверный формат.';
    }

    if (empty($errors)) {
        $sql = "INSERT INTO wishlist (title, description, price, link, status) 
                VALUES (:title, :description, :price, :link, :status)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':title' => $title,
            ':description' => $description ?: null,
            ':price' => $price !== null ? $price : null,
            ':link' => $link ?: null,
            ':status' => $status
        ]);

        header('Location: index.php?msg=' . urlencode('Добавлено'));
        exit;
    }
}
?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Добавить желание</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="index.css">
</head>
<body>
<div class="container mt-4">
  <a href="index.php" class="btn2 btn2-secondary mb-3">← Назад</a>
  <h3>Добавить новое желание</h3>

  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
      <ul>
        <?php foreach ($errors as $er): ?>
          <li><?= htmlspecialchars($er) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form method="post" novalidate>
    <div class="mb-3">
      <label class="form-label">Название *</label>
      <input name="title" type="text" maxlength="255" required class="form-control" value="<?= isset($title) ? htmlspecialchars($title) : '' ?>">
    </div>

    <div class="mb-3">
      <label class="form-label">Описание</label>
      <textarea name="description" class="form-control"><?= isset($description) ? htmlspecialchars($description) : '' ?></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">Цена (byn)</label>
      <input name="price" type="number" step="0.01" min="0" class="form-control" value="<?= isset($price) ? htmlspecialchars($price) : '' ?>">
    </div>

    <div class="mb-3">
      <label class="form-label">Ссылка</label>
      <input name="link" type="url" class="form-control" value="<?= isset($link) ? htmlspecialchars($link) : '' ?>">
    </div>

    <button class="btn2 btn2-primary" type="submit">Сохранить</button>
  </form>
</div>
</body>
</html>
