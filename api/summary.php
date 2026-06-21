<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
require_login();

$user_id = $_SESSION['user_id'];

$finances = get_balance($pdo, $user_id);

// Monthly stats
$month = $_GET['month'] ?? date('m');
$year = $_GET['year'] ?? date('Y');

$stmt = $pdo->prepare("
    SELECT 
        COALESCE(SUM(CASE WHEN type='income' THEN amount ELSE 0 END), 0) as income,
        COALESCE(SUM(CASE WHEN type='expense' THEN amount ELSE 0 END), 0) as expense,
        COUNT(*) as count
    FROM transactions 
    WHERE user_id = ? AND MONTH(transaction_date) = ? AND YEAR(transaction_date) = ?
");
$stmt->execute([$user_id, $month, $year]);
$monthly = $stmt->fetch();

// Top expenses this month
$stmt = $pdo->prepare("
    SELECT c.name, c.icon, SUM(t.amount) as total
    FROM transactions t
    JOIN categories c ON t.category_id = c.id
    WHERE t.user_id = ? AND t.type = 'expense' 
        AND MONTH(t.transaction_date) = ? AND YEAR(t.transaction_date) = ?
    GROUP BY c.id, c.name, c.icon
    ORDER BY total DESC
    LIMIT 5
");
$stmt->execute([$user_id, $month, $year]);
$top_expenses = $stmt->fetchAll();

// Recent transactions
$stmt = $pdo->prepare("
    SELECT t.*, c.name as category_name, c.icon as category_icon
    FROM transactions t
    LEFT JOIN categories c ON t.category_id = c.id
    WHERE t.user_id = ?
    ORDER BY t.transaction_date DESC, t.created_at DESC
    LIMIT 5
");
$stmt->execute([$user_id]);

echo json_encode([
    'overall' => $finances,
    'monthly' => $monthly,
    'top_expenses' => $top_expenses,
    'recent' => $stmt->fetchAll()
]);
