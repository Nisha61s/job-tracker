<?php
require __DIR__ . '/config/db.php';
echo 'Connected! Tables: ';
echo implode(', ', $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN));