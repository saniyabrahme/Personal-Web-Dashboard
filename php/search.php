<?php
include '../database.php';

session_start();
$user_id = $_SESSION['user_id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['query']) && $user_id !== null) {
    $searchTerm = mysqli_real_escape_string($conn, $_POST['query']);
    $query = "SELECT * FROM journals_table 
              WHERE user_id = '$user_id' 
              AND (title LIKE '%$searchTerm%' OR content LIKE '%$searchTerm%')";

    $result = mysqli_query($conn, $query);

    $entries = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $entries[] = $row;
    }

    header('Content-Type: application/json');
    echo json_encode($entries);
}
?>
