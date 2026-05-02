<?php
// === SHOW ERRORS FOR DEBUGGING ===
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// === DB CONNECTION ===
session_start();
include 'database.php'; // make sure 'database.php' is in the same folder or adjust path

// TEMP: Set default session user ID for testing
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1; // Change to match your database user ID
}
$userId = $_SESSION['user_id'];

// === HANDLE ADD ===
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $title = $_POST['title'] ?? '';
    $priority = $_POST['priority'] ?? 'Medium';
    $description = "0"; // task not done
    $stmt = $conn->prepare("INSERT INTO tasks_table (user_id, title, description, priority) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $userId, $title, $description, $priority);
    $stmt->execute();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// === HANDLE DELETE ===
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $taskId = $_POST['task_id'];
    $conn->query("DELETE FROM tasks_table WHERE task_id = $taskId");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// === HANDLE TOGGLE DONE ===
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle'])) {
    $taskId = $_POST['task_id'];
    $res = $conn->query("SELECT description FROM tasks_table WHERE task_id = $taskId");
    $row = $res->fetch_assoc();
    $newStatus = $row['description'] == "1" ? "0" : "1";
    $conn->query("UPDATE tasks_table SET description = '$newStatus' WHERE task_id = $taskId");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// === FETCH TASKS ===
$tasks = $conn->query("SELECT * FROM tasks_table WHERE user_id = $userId ORDER BY description ASC, priority DESC");

// === Function to return priority color
function getPriorityColor($priority) {
    return match($priority) {
        'High' => 'red',
        'Medium' => 'orange',
        'Low' => 'green',
        default => 'gray',
    };
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>To Do List</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            margin: 0;
            padding: 20px;
        }
        .main-container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }
        .top-part {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .to-do-list {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f9fafb;
            padding: 10px 15px;
            margin-bottom: 10px;
            border-radius: 6px;
            border-left: 6px solid gray;
        }
        .to-do-list.done {
            text-decoration: line-through;
            opacity: 0.6;
        }
        .checkbox {
            margin-right: 10px;
        }
        .priority-badge {
            padding: 2px 8px;
            border-radius: 4px;
            color: white;
            font-size: 12px;
        }
        .priority-High {
            background-color: red;
        }
        .priority-Medium {
            background-color: orange;
        }
        .priority-Low {
            background-color: green;
        }
        .new-to-do {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        .add-item {
            flex: 1;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        .priority-dropdown {
            padding: 10px;
            border-radius: 6px;
        }
        .add-new {
            background-color: #2563eb;
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 6px;
            cursor: pointer;
        }
        .delbutton {
            background: none;
            border: none;
            cursor: pointer;
        }
    </style>
</head>
<body>
<div class="main-container">
    <div class="top-part">Your To Do List</div>
    <div class="to-do-part">
        <?php while ($task = $tasks->fetch_assoc()): ?>
            <div class="to-do-list <?= $task['description'] == "1" ? 'done' : '' ?> priority-<?= $task['priority'] ?>">
                <!-- Toggle Completion -->
                <form method="POST" class="to-do-list" style="flex: 1;">
                    <input type="hidden" name="task_id" value="<?= $task['task_id'] ?>" />
                    <input type="hidden" name="toggle" value="1" />
                    <input
                        type="checkbox"
                        class="checkbox"
                        name="isChecked"
                        value="true"
                        id="item<?= $task['task_id'] ?>"
                        onchange="this.form.submit()"
                        <?= $task['description'] == "1" ? 'checked' : '' ?>
                    />
                    <label for="item<?= $task['task_id'] ?>">
                        <strong><?= htmlspecialchars($task['title']) ?></strong>
                        <span class="priority-badge priority-<?= $task['priority'] ?>">
                            <?= $task['priority'] ?>
                        </span>
                    </label>
                </form>

                <!-- Delete Task -->
                <form method="POST">
                    <input type="hidden" name="task_id" value="<?= $task['task_id'] ?>" />
                    <button name="delete" value="1" class="delbutton" title="Delete">
                        🗑️
                    </button>
                </form>
            </div>
        <?php endwhile; ?>

        <!-- Add New Task -->
        <form method="POST" class="new-to-do">
            <input
                type="text"
                name="title"
                class="add-item"
                placeholder="Enter New To-Do"
                required
                autofocus
                autocomplete="off"
            />
            <select name="priority" class="priority-dropdown">
                <option value="Low">Low</option>
                <option value="Medium" selected>Medium</option>
                <option value="High">High</option>
            </select>
            <button name="add" value="1" class="add-new">Add</button>
        </form>
    </div>
</div>
</body>
</html>
