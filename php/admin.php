<?php
// Connect to your database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "Reflexion";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Fetch admin name
$sql = "SELECT firstName FROM admin_table LIMIT 1";
$result = $conn->query($sql);

$adminName = "Admin";
if ($result->num_rows > 0) {
  $row = $result->fetch_assoc();
  $adminName = $row['firstName'];
}

// Fetch total number of users from login_info
$userCount = 0;
$userSql = "SELECT COUNT(*) AS total FROM login_info";
$userResult = $conn->query($userSql);

if ($userResult->num_rows > 0) {
  $row = $userResult->fetch_assoc();
  $userCount = $row['total'];
}

// Search functionality
$searchResults = [];

if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
  $searchTerm = $conn->real_escape_string($_GET['search']);
  $searchSql = "SELECT * FROM login_info WHERE username LIKE '%$searchTerm%' OR name LIKE '%$searchTerm%'";
  $searchQuery = $conn->query($searchSql);

  if ($searchQuery->num_rows > 0) {
    while ($row = $searchQuery->fetch_assoc()) {
      $searchResults[] = $row;
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="../css/admin.css" />
  <style>
    .tick-overlay {
      display: none;
      position: fixed;
      top: 0; left: 0;
      width: 100vw; height: 100vh;
      background: rgba(0, 0, 0, 0.6);
      z-index: 9999;
      justify-content: center;
      align-items: center;
      flex-direction: column;
    }

    .tick-overlay svg {
      width: 150px;
      height: 150px;
    }

    .tick-overlay .success {
      color: #73AF55;
      font-size: 2rem;
      margin-top: 1rem;
      font-weight: bold;
    }

    .search-results {
      background: #fff;
      padding: 1rem;
      margin-top: 1rem;
      border: 1px solid #ddd;
      border-radius: 8px;
    }

    .search-results ul {
      list-style-type: none;
      padding-left: 0;
    }

    .search-results li {
      padding: 0.5rem 0;
      border-bottom: 1px solid #eee;
    }

    .top-bar {
    width: 100%;
    margin-bottom: 20px;
  }
  
  .top-bar form {
    display: flex;
    width: 100%;
  }
  
  .top-bar input[type="text"] {
    flex: 1;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px 0 0 4px;
    font-size: 16px;
  }
  
  .top-bar button {
    padding: 10px 20px;
    background-color: #4CAF50;
    color: white;
    border: none;
    border-radius: 0 4px 4px 0;
    cursor: pointer;
    font-size: 16px;
  }
  
  .top-bar button:hover {
    background-color: #45a049;
  }

  .error-overlay {
    display: none;
    position: fixed;
    top: 0; left: 0;
    width: 100vw; height: 100vh;
    background: rgba(0, 0, 0, 0.6);
    z-index: 9999;
    justify-content: center;
    align-items: center;
  }
  
  .error-message {
    background: white;
    padding: 2rem;
    border-radius: 8px;
    text-align: center;
    max-width: 80%;
  }
  
  .error-message h3 {
    margin-top: 0;
    color: #333;
  }
  
  .error-message button {
    background: #4CAF50;
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 4px;
    margin-top: 1rem;
    cursor: pointer;
  }
  
  .error-message button:hover {
    background: #45a049;
  }
  </style>
</head>
<body>
  <div class="container">
    <!-- Sidebar -->
    <aside class="sidebar">
      <h2>Your Admin Panel</h2>
      <hr />
      <ul>
        <li><a href="#">Dashboard</a></li>
        <li><a href="#">Manage Users</a></li>
        <li><a href="#">Content Review</a></li>
        <li><a href="#">System Logs</a></li>
        <li><a href="#">Settings</a></li>
      </ul>
      <div class="info">
        <p>29.88°C Clear sky</p>
        <p>2025-04-15</p>
        <div class="dark-mode-toggle">
          <label class="switch">
            <input type="checkbox">
            <span class="slider round"></span>
          </label>
          <p>Dark Mode</p>
        </div>
      </div>
    </aside>

    <!-- Main -->
    <main class="main-content">
      <h1>Hello, <?php echo htmlspecialchars($adminName); ?>!</h1>

      <div class="top-bar">
  <form method="GET" action="">
    <input type="text" name="search" placeholder="Search users, logs..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>" />
    <button type="submit">Search</button>
  </form>
</div>

      <div class="cards">
        <div class="card"><h3>Users</h3><p><?php echo $userCount; ?> active</p></div>
        <div class="card"><h3>Reports</h3><p>15 pending</p></div>
        <div class="card"><h3>Logs</h3><p>System Healthy</p></div>
        <div class="card"><h3>Updates</h3><p>No updates</p></div>
      </div>

      <div class="dashboard-sections">
        <section class="activity-log">
          <h2>Recent Activity</h2>
          <ul>
            <li>✅ User "jane_doe" updated profile</li>
            <li>⚠️ Report filed on post #239</li>
            <li>✅ New user "admin2" added</li>
            <li>🕒 Server check completed</li>
          </ul>
        </section>

        <section class="site-traffic">
          <h2>Site Traffic</h2>
          <p>👥 Visitors today: <strong>1,248</strong></p>
          <p>📈 Page Views: <strong>5,132</strong></p>
          <p>📉 Bounce Rate: <strong>34%</strong></p>
        </section>

        <section class="quick-actions">
          <h2>Quick Actions</h2>
          <button>Add New Admin</button>
          <button onclick="showErrorOverlay()">View Error Logs</button>
          <button onclick="showTick()">Clear Cache</button>
        </section>
      </div>

      <?php if (!empty($searchResults)) : ?>
  <section class="search-results">
    <h2>Search Results</h2>
    <ul>
      <?php foreach ($searchResults as $user): ?>
        <li>👤 <?php echo htmlspecialchars($user['username']); ?> 
            (<?php echo htmlspecialchars($user['name']); ?>) - 
            Password: <?php echo htmlspecialchars($user['password']); ?>
        </li>
      <?php endforeach; ?>
    </ul>
  </section>
<?php elseif (isset($_GET['search'])) : ?>
  <section class="search-results">
    <h2>Search Results</h2>
    <p>No results found for "<?php echo htmlspecialchars($_GET['search']); ?>"</p>
  </section>
<?php endif; ?>

    </main>
  </div>

  <!-- Tick Overlay -->
  <div class="tick-overlay" id="tickOverlay">
    <svg version="1.1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 130.2 130.2">
      <circle class="path circle" fill="none" stroke="#73AF55" stroke-width="6" stroke-miterlimit="10" cx="65.1" cy="65.1" r="62.1"/>
      <polyline class="path check" fill="none" stroke="#73AF55" stroke-width="6" stroke-linecap="round" stroke-miterlimit="10" points="100.2,40.2 51.5,88.8 29.8,67.5 "/>
    </svg>
    <p class="success">Done!</p>
  </div>

  <div class="error-overlay" id="errorOverlay">
  <div class="error-message">
    <h3>System Logs</h3>
    <p>No error logs found.</p>
    <button onclick="hideErrorOverlay()">Close</button>
  </div>
</div>

  <!-- JavaScript -->
  <script>
    function showTick() {
      const overlay = document.getElementById("tickOverlay");
      overlay.style.display = "flex";
      setTimeout(() => {
        overlay.style.display = "none";
      }, 2000);
    }
  
    function showErrorOverlay() {
      const overlay = document.getElementById("errorOverlay");
      overlay.style.display = "flex";
    }
  
    function hideErrorOverlay() {
      const overlay = document.getElementById("errorOverlay");
      overlay.style.display = "none";
    }
  </script>
</body>
</html>
