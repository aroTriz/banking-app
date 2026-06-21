<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
require_login();

$method = $_SERVER['REQUEST_METHOD'];
$user_id = $_SESSION['user_id'];

if ($method === 'GET') {
    $month = $_GET['month'] ?? date('m');
    $year = $_GET['year'] ?? date('Y');

    $stmt = $pdo->prepare("
        SELECT b.*, c.name as category_name, c.icon as category_icon,
            COALESCE(SUM(CASE WHEN t.type = 'expense' THEN t.amount ELSE 0 END), 0) as spent
        FROM budgets b
        JOIN categories c ON b.category_id = c.id
        LEFT JOIN transactions t ON t.category_id = b.category_id 
            AND t.user_id = b.user_id
            AND MONTH(t.transaction_date) = ? AND YEAR(t.transaction_date) = ?
        WHERE b.user_id = ? AND b.month = ? AND b.year = ?
        GROUP BY b.id, c.name, c.icon
        ORDER BY c.name
    ");
    $stmt->execute([$month, $year, $user_id, $month, $year]);
    echo json_encode($stmt->fetchAll());

} elseif ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!is_numeric($data['amount'] ?? '') || $data['amount'] <= 0) {
        http_response_code(422);
        echo json_encode(['error' => 'Invalid amount']);
        exit;
    }

    $stmt = $pdo->prepare("
        INSERT INTO budgets (user_id, category_id, amount, month, year)
        VALUES (?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE amount = VALUES(amount)
    ");
    $stmt->execute([
        $user_id,
        $data['category_id'],
        $data['amount'],
        $data['month'] ?? date('m'),
        $data['year'] ?? date('Y')
    ]);

    echo json_encode(['success' => true]);

} elseif ($method === 'DELETE') {
    $id = $_GET['id'] ?? null;
    if (!$id) {
        http_response_code(400);
        echo json_encode(['error' => 'ID required']);
        exit;
    }

    $stmt = $pdo->prepare("DELETE FROM budgets WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $user_id]);
    echo json_encode(['success' => true]);

} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}
