<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/auth.php';

header('Content-Type: application/json');

if (empty($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['errors' => ['Not logged in.']]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['errors' => ['Method not allowed.']]);
    exit;
}
if (!csrf_valid()) {
    http_response_code(403);
    echo json_encode(['errors' => ['Security check failed. Refresh the page and try again.']]);
    exit;
}

$company   = trim($_POST['company'] ?? '');
$jobTitle  = trim($_POST['job_title'] ?? '');
$location  = trim($_POST['location'] ?? '');
$jobUrl    = trim($_POST['job_url'] ?? '');
$status    = $_POST['status'] ?? 'applied';
$appliedOn = $_POST['applied_on'] ?? '';
$notes     = trim($_POST['notes'] ?? '');

$errors = [];

if ($company === '') {
    $errors[] = 'Company is required.';
}
if ($jobTitle === '') {
    $errors[] = 'Job title is required.';
}
if (!in_array($status, ['applied', 'interview', 'offer', 'rejected'], true)) {
    $errors[] = 'Invalid status.';
}

$date = DateTime::createFromFormat('Y-m-d', $appliedOn);
if (!$date || $date->format('Y-m-d') !== $appliedOn) {
    $errors[] = 'Enter a valid applied date.';
}

if ($jobUrl !== '' && (!filter_var($jobUrl, FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $jobUrl))) {
    $errors[] = 'Job URL must start with http:// or https://';
}

if ($errors) {
    http_response_code(422);
    echo json_encode(['errors' => $errors]);
    exit;
}
$id = (int) ($_POST['id'] ?? 0);

if ($id > 0) {
    // Make sure this row belongs to the logged-in user
    $check = $pdo->prepare('SELECT id FROM applications WHERE id = ? AND user_id = ?');
    $check->execute([$id, $_SESSION['user_id']]);

    if (!$check->fetch()) {
        http_response_code(404);
        echo json_encode(['errors' => ['Application not found.']]);
        exit;
    }

    $stmt = $pdo->prepare(
        'UPDATE applications
         SET company = ?, job_title = ?, location = ?, job_url = ?, status = ?, applied_on = ?, notes = ?
         WHERE id = ? AND user_id = ?'
    );
    $stmt->execute([
        $company,
        $jobTitle,
        $location ?: null,
        $jobUrl ?: null,
        $status,
        $appliedOn,
        $notes ?: null,
        $id,
        $_SESSION['user_id'],
    ]);

    echo json_encode(['success' => true, 'id' => $id]);
    exit;
} 
$stmt = $pdo->prepare(
    'INSERT INTO applications (user_id, company, job_title, location, job_url, status, applied_on, notes)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
);
$stmt->execute([
    $_SESSION['user_id'],
    $company,
    $jobTitle,
    $location ?: null,
    $jobUrl ?: null,
    $status,
    $appliedOn,
    $notes ?: null,
]);

echo json_encode(['success' => true, 'id' => (int) $pdo->lastInsertId()]);