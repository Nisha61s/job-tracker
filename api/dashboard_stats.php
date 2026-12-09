<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/auth.php';

header('Content-Type: application/json');

if (empty($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Not logged in']);
    exit;
}

$userId = $_SESSION['user_id'];

// Count applications by status
$stmt = $pdo->prepare(
    'SELECT status, COUNT(*) AS total FROM applications WHERE user_id = ? GROUP BY status'
);
$stmt->execute([$userId]);

$counts = ['applied' => 0, 'interview' => 0, 'offer' => 0, 'rejected' => 0];
foreach ($stmt->fetchAll() as $row) {
    $counts[$row['status']] = (int) $row['total'];
}

$total = array_sum($counts);
$responded = $total - $counts['applied'];
$responseRate = $total > 0 ? round($responded / $total * 100) : 0;

// Applications per week (week starts Monday), last 8 weeks
$stmt = $pdo->prepare(
    'SELECT DATE_SUB(applied_on, INTERVAL WEEKDAY(applied_on) DAY) AS week_start,
            COUNT(*) AS total
     FROM applications
     WHERE user_id = ? AND applied_on >= DATE_SUB(CURDATE(), INTERVAL 8 WEEK)
     GROUP BY week_start
     ORDER BY week_start'
);
$stmt->execute([$userId]);

echo json_encode([
    'total'         => $total,
    'status'        => $counts,
    'response_rate' => $responseRate,
    'weekly'        => $stmt->fetchAll(),
]);