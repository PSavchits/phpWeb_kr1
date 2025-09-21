<?php

require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $object = trim($_POST['object'] ?? '');
    $cost = trim($_POST['cost'] ?? '');
    $status = 'не выполнена';

    if (empty($title) || empty($object) || !is_numeric($cost)) {
        $error = "Пожалуйста, заполните все обязательные поля корректно.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO repair_works (title, description, object, cost, status, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->execute([$title, $description, $object, $cost, $status]);
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Добавить ремонтную работу</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h1 class="mt-5">Добавить новую ремонтную работу</h1>
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label for="title">Название</label>
                <input type="text" class="form-control" id="title" name="title" required>
            </div>
            <div class="form-group">
                <label for="description">Описание</label>
                <textarea class="form-control" id="description" name="description"></textarea>
            </div>
            <div class="form-group">
                <label for="object">Объект</label>
                <input type="text" class="form-control" id="object" name="object" required>
            </div>
            <div class="form-group">
                <label for="cost">Стоимость</label>
                <input type="number" step="0.01" class="form-control" id="cost" name="cost" required>
            </div>
            <button type="submit" class="btn btn-custom">Добавить</button>
            <a href="index.php" class="btn btn-custom">Отмена</a>
        </form>
    </div>
</body>
</html>