<?php
session_start();
include '../database.php';

$user_id = $_SESSION['user_id'] ?? null;
$budget_id = $_SESSION['latest_budget_id'] ?? null;

if (!$user_id || !$budget_id) {
    echo json_encode(['error' => 'Not logged in or no budget found']);
    exit;
}

// Query to get all expenses for the specific budget
$query = "SELECT expense_description, expense_amount FROM expenses WHERE budget_id = '$budget_id' AND user_id = '$user_id'";
$result = mysqli_query($conn, $query);

$expenses = [];
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $expenses[] = [
            'description' => $row['expense_description'],
            'amount' => $row['expense_amount']
        ];
    }
    echo json_encode($expenses);
} else {
    echo json_encode(['error' => 'No expenses found']);
}
?>
