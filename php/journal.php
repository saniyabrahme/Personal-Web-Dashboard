<?php
        session_start();

        include '../database.php';

        $user_id = $_SESSION['user_id'] ?? null;

        // Handle GET request to fetch journal entries for the user
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            if ($user_id === null) {
                echo json_encode(['error' => 'User not logged in']);
                exit;
            }
        
            // Query to fetch the journal entries
            $query = "SELECT title, content, entry_id, created_at FROM journals_table WHERE user_id = $user_id ORDER BY created_at DESC";
            $result = mysqli_query($conn, $query);
        
            if (!$result) {
                echo json_encode(['error' => 'Failed to fetch journal entries']);
                exit;
            }
        
            // Store the entries in an array
            $entries = [];
            while ($row = mysqli_fetch_assoc($result)) {
                $entries[] = $row;
            }
        
            // Output the entries as JSON
            header('Content-Type: application/json');
            echo json_encode($entries);
            exit;
}

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {

            if(!empty($_POST['journalTitle']) && $user_id !== null) {

                $title = $_POST["journalTitle"];
                $entry = $_POST["journalEntry"];
                $user_id = $_SESSION['user_id'];
                $entry_id = $_POST['entry_id'];

                echo $entry_id;


                $tryQuery = "SELECT * FROM journals_table WHERE entry_id = '$entry_id';";
                $result = mysqli_query($conn, $tryQuery);
                // if (isset($_POST['entryId'])) {
                //     $entry_id = $_POST['entryId'];
                // } else {
                //     // Handle the case when entryId is not set
                //     echo "entryId is not set.";
                //     exit;
                // }

                if(mysqli_num_rows($result) == 1) {
                    $updateQuery = "UPDATE journals_table SET title = '$title', content = '$entry' WHERE entry_id = $entry_id AND user_id = $user_id";
                    mysqli_query($conn, $updateQuery);
                }
                else {
                    $addJournalEntry = "INSERT INTO journals_table (user_id, title, content) VALUES ('$user_id', '$title', '$entry')";
                    mysqli_query($conn, $addJournalEntry);
                }

                header("Location: ../services/journal.html");
            }

        }
?>