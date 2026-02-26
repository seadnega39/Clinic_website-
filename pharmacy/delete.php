<?php
require_once 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $stmt = $pdo->prepare("DELETE FROM medicines WHERE id = :id");
    $stmt->execute(['id' => $id]);
}

header('Location: index.php?deleted=1');
exit;
