<?php

require_once 'config.php';

$stmt = $pdo->query("SELECT * FROM repair_works ORDER BY created_at DESC");
$repairs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Учёт ремонтных работ</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h1 class="mt-5">Система учёта ремонтных работ</h1>
        <a href="add.php" class="btn btn-custom mb-3">Добавить новую работу</a>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Название</th>
                    <th>Описание</th>
                    <th>Объект</th>
                    <th>Стоимость</th>
                    <th>Статус</th>
                    <th>Дата создания</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($repairs as $repair): ?>
                <tr>
                    <td><?= htmlspecialchars($repair['id']) ?></td>
                    <td><?= htmlspecialchars($repair['title']) ?></td>
                    <td><?= htmlspecialchars($repair['description']) ?></td>
                    <td><?= htmlspecialchars($repair['object']) ?></td>
                    <td><?= htmlspecialchars($repair['cost']) ?></td>
                    <td><?= $repair['status'] === 'выполнена' ? 'Выполнена' : 'Не выполнена' ?></td>
                    <td><?= htmlspecialchars($repair['created_at']) ?></td>
                    <td>
                        <a href="edit.php?id=<?= $repair['id'] ?>" class="btn btn-sm btn-custom">Редактировать</a>
                        <a href="delete.php?id=<?= $repair['id'] ?>" class="btn btn-sm btn-danger-custom" onclick="return confirm('Вы уверены?')">Удалить</a>
                        <?php if ($repair['status'] !== 'выполнена'): ?>
                            <a href="update_status.php?id=<?= $repair['id'] ?>" class="btn btn-sm btn-success-custom">Отметить выполненной</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>