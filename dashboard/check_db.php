<?php
require_once dirname(__DIR__) . '/includes/db.php';
$stmt = $pdo->query("DESCRIBE messages");
$columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($columns);
