<?php
        session_start();

        include '../database.php';

        $user_id = $_SESSION['user_id'] ?? null;

        // Handle GET request to fetch journal entries for the user
//         if ($_SERVER['REQUEST_METHOD'] === 'GET') {
//             if ($user_id === null) {
//                 echo json_encode(['error' => 'User not logged in']);
//                 exit;
//             }
        
//             // Query to fetch the journal entries
//             $query = "SELECT title, content, entry_id, created_at FROM journals_table WHERE user_id = $user_id ORDER BY created_at DESC";
//             $result = mysqli_query($conn, $query);
        
//             if (!$result) {
//                 echo json_encode(['error' => 'Failed to fetch journal entries']);
//                 exit;
//             }
        
//             // Store the entries in an array
//             $entries = [];
//             while ($row = mysqli_fetch_assoc($result)) {
//                 $entries[] = $row;
//             }
        
//             // Output the entries as JSON
//             header('Content-Type: application/json');
//             echo json_encode($entries);
//             exit;
// }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submitBudget'])) {

            if(!empty($_POST['budget']) && $user_id !== null) {

                $ogBudget = $_POST["budget"];

                $sql = "INSERT INTO budget(user_id, total_budget, remaining_balance) VALUES('$user_id', '$ogBudget', '$ogBudget');";

                mysqli_query($conn, $sql);

                $sqlRetrieve = "SELECT id FROM budget WHERE user_id = '$user_id' ORDER BY id DESC";
                $result = mysqli_query($conn, $sqlRetrieve);
                
                if ($result && mysqli_num_rows($result) > 0) {
                    $row = mysqli_fetch_assoc($result);
                    $_SESSION['latest_budget_id'] = $row['id'];
                } else {
                    echo "No budget records found for this user.";
                }

                header("Location: ../services/budget.html");

            }

        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['addExpense'])) {

            $budget_id = $_SESSION['latest_budget_id'] ?? null;

            if(!empty($_POST['expenseDesc']) && !empty($_POST['expenseAmount']) && $user_id !== null && $budget_id !== null) {

                $expenseDesc = $_POST["expenseDesc"];
                $expenseAmount = $_POST["expenseAmount"];

                $sql = "INSERT INTO expenses(budget_id, user_id, expense_description, expense_amount) VALUES('$budget_id', '$user_id', '$expenseDesc', '$expenseAmount');";

                mysqli_query($conn, $sql);

                $sqlExpenses = "SELECT total_expenses FROM budget WHERE id = '$budget_id'";
                $result = mysqli_query($conn, $sqlExpenses);

                if ($result && mysqli_num_rows($result) > 0) {
                    $row = mysqli_fetch_assoc($result);
                    $totalExpenses = $row['total_expenses']; // 👈 This is the value you want
                } else {
                    echo "No matching record found.";
                }

                $totalExpenses += $expenseAmount;

                $sqlUpdateExpenses = "UPDATE budget SET total_expenses = '$totalExpenses' WHERE id = '$budget_id'";
                
                mysqli_query($conn, $sqlUpdateExpenses);


                $sqlRemaining = "SELECT remaining_balance FROM budget WHERE id = '$budget_id'";
                $result = mysqli_query($conn, $sqlRemaining);

                if ($result && mysqli_num_rows($result) > 0) {
                    $row = mysqli_fetch_assoc($result);
                    $balanceRem = $row['remaining_balance']; // 👈 This is the value you want
                } else {
                    echo "No matching record found.";
                }

                $balanceRem = $balanceRem - $expenseAmount;

                $sqlUpdateExpenses = "UPDATE budget SET remaining_balance = '$balanceRem' WHERE id = '$budget_id'";
                
                mysqli_query($conn, $sqlUpdateExpenses);
                header("Location: ../services/budget.html");

            }

        }
?>