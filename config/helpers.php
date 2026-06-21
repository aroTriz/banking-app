<?php
session_start();

function require_login() {
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }
}

function get_balance($pdo, $user_id) {
    $stmt = $pdo->prepare("
        SELECT 
            COALESCE(SUM(CASE WHEN type='income' THEN amount ELSE 0 END), 0) as total_income,
            COALESCE(SUM(CASE WHEN type='expense' THEN amount ELSE 0 END), 0) as total_expense
        FROM transactions WHERE user_id = ?
    ");
    $stmt->execute([$user_id]);
    $row = $stmt->fetch();
    return [
        'balance' => $row['total_income'] - $row['total_expense'],
        'income' => $row['total_income'],
        'expense' => $row['total_expense']
    ];
}
