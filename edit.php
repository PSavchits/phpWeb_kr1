<?php

require_once 'config.php';

$id = $_GET['id'] ?? 0;
if (!$id) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM repair_works WHERE id = ?");
$stmt->execute([$id]);
$repair = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$repair) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $object = trim($_POST['object'] ?? '');
    $cost = trim($_POST['cost'] ?? '');

    if (empty($title) || empty($object) || !is_numeric($cost)) {
        $error = "Пожалуйста, заполните все обязательные поля корректно.";
    } else {
        $stmt = $pdo->prepare("UPDATE repair_works SET title = ?, description = ?, object = ?, cost = ? WHERE id = ?");
        $stmt->execute([$title, $description, $object, $cost, $id]);
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактировать ремонтную работу</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h1 class="mt-5">Редактировать ремонтную работу</h1>
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label for="title">Название</label>
                <input type="text" class="form-control" id="title" name="title" value="<?= htmlspecialchars($repair['title']) ?>" required>
            </div>
            <div class="form-group">
                <label for="description">Описание</label>
                <textarea class="form-control" id="description" name="description"><?= htmlspecialchars($repair['description']) ?></textarea>
            </div>
            <div class="form-group">
                <label for="object">Объект</label>
                <input type="text" class="form-control" id="object" name="object" value="<?= htmlspecialchars($repair['object']) ?>" required>
            </div>
            <div class="form-group">
                <label for="cost">Стоимость</label>
                <input type="number" step="0.01" class="form-control" id="cost" name="cost" value="<?= htmlspecialchars($repair['cost']) ?>" required>
            </div>
            <button type="submit" class="btn btn-custom">Сохранить</button>
            <a href="index.php" class="btn btn-custom">Отмена</a>
        </form>
    </div>
</body>
</html>