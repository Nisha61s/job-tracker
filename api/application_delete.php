<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/auth.php';

header('Content-Type: application/json');

if (empty($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) {
    http_response_code(403);
    echo json_encode(['success' => false]);
    exit;
}

$id = (int) ($_POST['id'] ?? 0);

// "AND user_id" makes sure you can only delete your own rows
$stmt = $pdo->prepare('DELETE FROM applications WHERE id = ? AND user_id = ?');
$stmt->execute([$id, $_SESSION['user_id']]);

echo json_encode(['success' => $stmt->rowCount() > 0]);