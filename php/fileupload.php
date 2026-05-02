<?php
        session_start();

        include '../database.php';

        $user_id = $_SESSION['user_id'] ?? null;

// Add this right after your database connection
$uploadDir = '../uploads/';
if (!file_exists($uploadDir)) {
    // Try to create the directory
    if (!mkdir($uploadDir, 0777, true)) {
        die("Failed to create uploads directory. Check server permissions.");
    } else {
        echo "Created uploads directory successfully.<br>";
    }
} else {
    // Check if directory is writable
    if (!is_writable($uploadDir)) {
        die("Uploads directory exists but is not writable. Change permissions to 777.");
    }
}

// Create connection
// $conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
// if ($conn->connect_error) {
//     die("Connection failed: " . $conn->connect_error);
// }

// Set default user_id (you might want to get this from a session)
// $user_id = 1; 

// Handle file upload
if (isset($_POST['upload']) && isset($_FILES['file'])) {
    $file = $_FILES['file'];
    
    // Extract file information
    $fileName = $file['name'];
    $fileTmpName = $file['tmp_name'];
    $fileSize = $file['size'];
    $fileType = $file['type'];
    $fileError = $file['error'];
    
    // Optional note for the file
    $note = isset($_POST['note']) ? $_POST['note'] : '';
    
    // Process only if there are no errors
    if ($fileError === 0) {
        // Create uploads directory if it doesn't exist
        $uploadDir = 'uploads/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        // Generate unique filename to prevent overwriting
        $fileNameNew = uniqid('', true) . '_' . $fileName;
        $filePath = $uploadDir . $fileNameNew;
        
        // Move the file to our uploads directory
        if (move_uploaded_file($fileTmpName, $filePath)) {
            // Save file information to database
            $sql = "INSERT INTO files_table (user_id, file_name, file_type, file_path, file_size, uploaded_at, is_deleted) 
                    VALUES ('$user_id', '$fileName', '$fileType', '$filePath', '$fileSize', NOW(), 0)";
                    
            // $stmt = $conn->prepare($sql);
            // $associated_note_id = !empty($note) ? $note : NULL;
            // $stmt->bind_param("issssi", $user_id, $fileName, $fileType, $filePath, $fileSize);
            
            // if ($stmt->execute()) {
            //     $message = "File uploaded successfully!";
            // } else {
            //     $message = "Error: " . $stmt->error;
            // }
            // $stmt->close();
            mysqli_query($conn, $sql);
        } else {
            $message = "Failed to move uploaded file!";
        }
    } else {
        $message = "Error uploading file. Error code: " . $fileError;
    }
}

// Handle file deletion (soft delete)
if (isset($_GET['delete'])) {
    $file_id = $_GET['delete'];
    
    // First get the file path to potentially delete the file
    $sql = "SELECT file_path FROM files_table WHERE file_id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $file_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        // Soft delete in database
        $sql = "UPDATE files_table SET is_deleted = 1 WHERE file_id = ? AND user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $file_id, $user_id);
        
        if ($stmt->execute()) {
            $message = "File deleted successfully!";
            
            // Optionally, delete the actual file
            // uncomment if you want to physically delete files
            // if (file_exists($row['file_path'])) {
            //     unlink($row['file_path']);
            // }
        } else {
            $message = "Error: " . $stmt->error;
        }
    } else {
        $message = "File not found or you don't have permission to delete it.";
    }
    $stmt->close();
}

// Hard delete (actually remove the file from storage and database)
if (isset($_GET['hard_delete'])) {
    $file_id = $_GET['hard_delete'];
    
    // First get the file path to delete the physical file
    $sql = "SELECT file_path FROM files_table WHERE file_id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $file_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        // Delete the physical file
        if (file_exists($row['file_path'])) {
            unlink($row['file_path']);
        }
        
        // Delete from database
        $sql = "DELETE FROM files_table WHERE file_id = ? AND user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $file_id, $user_id);
        
        if ($stmt->execute()) {
            $message = "File permanently deleted!";
        } else {
            $message = "Error: " . $stmt->error;
        }
    } else {
        $message = "File not found or you don't have permission to delete it.";
    }
    $stmt->close();
}

// Fetch files for the current user (non-deleted files)
$sql = "SELECT * FROM files_table WHERE user_id = ? AND is_deleted = 0 ORDER BY uploaded_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$files = $stmt->get_result();

// Fetch deleted files (optional, for a trash view)
$sql = "SELECT * FROM files_table WHERE user_id = ? AND is_deleted = 1 ORDER BY uploaded_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$deletedFiles = $stmt->get_result();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Management System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1, h2 {
            color: #333;
        }
        .message {
            padding: 10px;
            margin-bottom: 20px;
            background-color: #e9f7ef;
            border-left: 5px solid #2ecc71;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        .upload-form {
            margin-bottom: 30px;
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 5px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="file"],
        input[type="text"],
        textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .btn {
            display: inline-block;
            padding: 8px 16px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
        }
        .btn:hover {
            background-color: #45a049;
        }
        .btn-delete {
            background-color: #f44336;
        }
        .btn-delete:hover {
            background-color: #d32f2f;
        }
        .btn-restore {
            background-color: #2196F3;
        }
        .btn-restore:hover {
            background-color: #0b7dda;
        }
        .tabs {
            overflow: hidden;
            border: 1px solid #ccc;
            background-color: #f1f1f1;
            margin-bottom: 20px;
        }
        .tab-btn {
            background-color: inherit;
            float: left;
            border: none;
            outline: none;
            cursor: pointer;
            padding: 14px 16px;
            transition: 0.3s;
            font-size: 16px;
        }
        .tab-btn:hover {
            background-color: #ddd;
        }
        .tab-btn.active {
            background-color: #ccc;
        }
        .tab-content {
            display: none;
            padding: 6px 12px;
            border: 1px solid #ccc;
            border-top: none;
        }
        .show {
            display: block;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>File Management System</h1>
        
        <?php if (isset($message)): ?>
            <div class="message">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <div class="upload-form">
            <h2>Upload New File</h2>
            <form action="" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="file">Select File:</label>
                    <input type="file" name="file" id="file" required>
                </div>
                <div class="form-group">
                    <label for="note">Note (Optional):</label>
                    <textarea name="note" id="note" rows="3"></textarea>
                </div>
                <button type="submit" name="upload" class="btn">Upload File</button>
            </form>
        </div>
        
        <div class="tabs">
            <button class="tab-btn active" onclick="openTab(event, 'files')">My Files</button>
            <button class="tab-btn" onclick="openTab(event, 'trash')">Trash</button>
        </div>
        
        <div id="files" class="tab-content show">
            <h2>My Files</h2>
            <?php if ($files->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>File Name</th>
                            <th>Type</th>
                            <th>Size</th>
                            <th>Uploaded</th>
                            <th>Note ID</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $files->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['file_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['file_type']); ?></td>
                                <td><?php echo formatBytes($row['file_size']); ?></td>
                                <td><?php echo date('M d, Y H:i', strtotime($row['uploaded_at'])); ?></td>
                                <!-- <td><?php echo $row['associated_note_id'] ? htmlspecialchars($row['associated_note_id']) : 'None'; ?></td> -->
                                <td>
                                    <a href="<?php echo htmlspecialchars($row['file_path']); ?>" class="btn" download>Download</a>
                                    <a href="?delete=<?php echo $row['file_id']; ?>" class="btn btn-delete" onclick="return confirm('Move to trash?')">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No files found.</p>
            <?php endif; ?>
        </div>
        
        <div id="trash" class="tab-content">
            <h2>Deleted Files</h2>
            <?php if ($deletedFiles->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>File Name</th>
                            <th>Type</th>
                            <th>Size</th>
                            <th>Uploaded</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $deletedFiles->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['file_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['file_type']); ?></td>
                                <td><?php echo formatBytes($row['file_size']); ?></td>
                                <td><?php echo date('M d, Y H:i', strtotime($row['uploaded_at'])); ?></td>
                                <td>
                                    <a href="?restore=<?php echo $row['file_id']; ?>" class="btn btn-restore">Restore</a>
                                    <a href="?hard_delete=<?php echo $row['file_id']; ?>" class="btn btn-delete" onclick="return confirm('Permanently delete this file? This action cannot be undone.')">Delete Permanently</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No deleted files found.</p>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function openTab(evt, tabName) {
            var i, tabContent, tabButtons;
            
            // Hide all tab content
            tabContent = document.getElementsByClassName("tab-content");
            for (i = 0; i < tabContent.length; i++) {
                tabContent[i].style.display = "none";
            }
            
            // Remove "active" class from all tab buttons
            tabButtons = document.getElementsByClassName("tab-btn");
            for (i = 0; i < tabButtons.length; i++) {
                tabButtons[i].className = tabButtons[i].className.replace(" active", "");
            }
            
            // Show the current tab and add "active" class to the button
            document.getElementById(tabName).style.display = "block";
            evt.currentTarget.className += " active";
        }
    </script>

<?php
// Function to format file size
function formatBytes($bytes, $precision = 2) {
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];
    
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    
    $bytes /= (1 << (10 * $pow));
    
    return round($bytes, $precision) . ' ' . $units[$pow];
}

// Handle file restoration
if (isset($_GET['restore'])) {
    $file_id = $_GET['restore'];
    
    $sql = "UPDATE files_table SET is_deleted = 0 WHERE file_id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $file_id, $user_id);
    
    if ($stmt->execute()) {
        echo "<script>
                alert('File restored successfully!');
                window.location.href = window.location.pathname;
              </script>";
    } else {
        echo "<script>
                alert('Error restoring file: " . $stmt->error . "');
                window.location.href = window.location.pathname;
              </script>";
    }
    $stmt->close();
}

// Close the database connection
$conn->close();
?>
</body>
</html>
