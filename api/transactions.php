<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
require_login();

$method = $_SERVER['REQUEST_METHOD'];
$user_id = $_SESSION['user_id'];

if ($method === 'GET') {
    $stmt = $pdo->prepare("
        SELECT t.*, c.name as category_name, c.icon as category_icon
        FROM transactions t
        LEFT JOIN categories c ON t.category_id = c.id
        WHERE t.user_id = ?
        ORDER BY t.transaction_date DESC, t.created_at DESC
        LIMIT 100
    ");
    $stmt->execute([$user_id]);
    echo json_encode($stmt->fetchAll());

} elseif ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    $errors = [];
    if (!in_array($data['type'] ?? '', ['income', 'expense'])) $errors[] = 'Invalid type';
    if (!is_numeric($data['amount'] ?? '') || $data['amount'] <= 0) $errors[] = 'Invalid amount';
    if (empty($data['transaction_date'])) $errors[] = 'Date required';

    if ($errors) {
        http_response_code(422);
        echo json_encode(['error' => implode(', ', $errors)]);
        exit;
    }

    $stmt = $pdo->prepare("
        INSERT INTO transactions (user_id, type, amount, category_id, description, transaction_date)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $user_id,
        $data['type'],
        $data['amount'],
        $data['category_id'] ?: null,
        $data['description'] ?? '',
        $data['transaction_date']
    ]);

    echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);

} elseif ($method === 'DELETE') {
    $id = $_GET['id'] ?? null;
    if (!$id) {
        http_response_code(400);
        echo json_encode(['error' => 'ID required']);
        exit;
    }

    $stmt = $pdo->prepare("DELETE FROM transactions WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $user_id]);
    echo json_encode(['success' => true]);

} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}
