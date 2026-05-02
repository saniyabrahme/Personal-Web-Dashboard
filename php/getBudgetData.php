<?php
session_start();
include '../database.php';

$user_id = $_SESSION['user_id'] ?? null;
$budget_id = $_SESSION['latest_budget_id'] ?? null;

if (!$user_id || !$budget_id) {
    echo json_encode(['error' => 'Not logged in or no budget found']);
    exit;
}

$query = "SELECT total_budget, total_expenses, remaining_balance FROM budget WHERE id = '$budget_id' AND user_id = '$user_id'";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    echo json_encode([
        'total_budget' => $row['total_budget'],
        'total_expenses' => $row['total_expenses'],
        'remaining_balance' => $row['remaining_balance']
    ]);
} else {
    echo json_encode(['error' => 'No data found']);
}



