<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/auth.php';

header('Content-Type: application/json');

if (empty($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Not logged in']);
    exit;
}

$stmt = $pdo->prepare(
    'SELECT id, company, job_title, location, job_url, status, applied_on, notes
     FROM applications
     WHERE user_id = ?
     ORDER BY applied_on DESC'
);
$stmt->execute([$_SESSION['user_id']]);

echo json_encode(['data' => $stmt->fetchAll()]);