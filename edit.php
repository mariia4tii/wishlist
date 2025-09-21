<?php
require_once 'config.php';

$id = isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : 0;
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = $_POST['price'] !== '' ? trim($_POST['price']) : null;
    $link = trim($_POST['link'] ?? '');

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
        $sql = "UPDATE wishlist SET title = :title, description = :description, price = :price, link = :link WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':title' => $title,
            ':description' => $description ?: null,
            ':price' => $price !== null ? $price : null,
            ':link' => $link ?: null,
            ':id' => $id
        ]);

        header('Location: index.php?msg=' . urlencode('Обновлено'));
        exit;
    }
} else {
    // GET: загрузить данные
    $stmt = $pdo->prepare("SELECT * FROM wishlist WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $item = $stmt->fetch();
    if (!$item) {
        header('Location: index.php');
        exit;
    }
    $title = $item['title'];
    $description = $item['description'];
    $price = $item['price'];
    $link = $item['link'];
}
?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Редактировать</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="index.css">
</head>
<body>
<div class="container mt-4">
  <a href="index.php" class="btn2 btn2-secondary mb-3">← Назад</a>
  <h3>Редактировать</h3>

  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
      <ul><?php foreach ($errors as $er): ?><li><?= htmlspecialchars($er) ?></li><?php endforeach; ?></ul>
    </div>
  <?php endif; ?>

  <form method="post">
    <div class="mb-3">
      <label class="form-label">Название *</label>
      <input name="title" type="text" maxlength="255" required class="form-control" value="<?= htmlspecialchars($title) ?>">
    </div>

    <div class="mb-3">
      <label class="form-label">Описание</label>
      <textarea name="description" class="form-control"><?= htmlspecialchars($description) ?></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">Цена (byn)</label>
      <input name="price" type="number" step="0.01" min="0" class="form-control" value="<?= htmlspecialchars($price) ?>">
    </div>

    <div class="mb-3">
      <label class="form-label">Ссылка</label>
      <input name="link" type="url" class="form-control" value="<?= htmlspecialchars($link) ?>">
    </div>

    <button class="btn2 btn2-primary" type="submit">Сохранить</button>
  </form>
</div>
</body>
</html>
