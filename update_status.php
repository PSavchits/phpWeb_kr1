<?php

require_once 'config.php';

$id = $_GET['id'] ?? 0;
if ($id) {
    $stmt = $pdo->prepare("UPDATE repair_works SET status = 'выполнена' WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: index.php");
exit;
?>