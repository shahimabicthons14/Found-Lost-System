<?php
require_once 'config.php';

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (authenticateAdmin($username, $password)) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $username;
    } else {
        $login_error = "Invalid username or password!";
    }
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: dashboard.php");
    exit();
}

// Check if admin is logged in
$is_logged_in = isAdminLoggedIn();

// Get statistics
$total_items = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM items"))['count'];
$found_items = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM items WHERE item_type = 'found'"))['count'];
$lost_items = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM items WHERE item_type = 'lost'"))['count'];
$available_items = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM items WHERE status = 'available'"))['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Found & Lost</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-tachometer-alt"></i> Admin Dashboard</h1>
            <nav>
                <a href="index.php"><i class="fas fa-home"></i> Home</a>
                <?php if ($is_logged_in): ?>
                    <a href="dashboard.php?logout=true"><i class="fas fa-sign-out-alt"></i> Logout</a>
                <?php endif; ?>
            </nav>
        </header>

        <?php if (!$is_logged_in): ?>
        <!-- Login Form -->
        <div class="login-container">
            <div class="login-box">
                <h2><i class="fas fa-lock"></i> Admin Login</h2>
                <?php if (isset($login_error)): ?>
                    <div class="alert error"><?php echo $login_error; ?></div>
                <?php endif; ?>
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="username"><i class="fas fa-user"></i> Username:</label>
                        <input type="text" id="username" name="username" required>
                    </div>
                    <div class="form-group">
                        <label for="password"><i class="fas fa-key"></i> Password:</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    <button type="submit" name="login" class="btn-login">Login</button>
                </form>
                <div class="demo-credentials">
                    <p><strong>Demo Credentials:</strong></p>
                    <p>Username: <code>admin</code></p>
                    <p>Password: <code>admin123</code></p>
                </div>
            </div>
        </div>
        <?php else: ?>
        <!-- Dashboard Content -->
        <div class="dashboard">
            <div class="welcome-message">
                <h2>Welcome, <?php echo $_SESSION['admin_username']; ?>!</h2>
                <p>You can manage all found and lost items from this dashboard.</p>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $total_items; ?></h3>
                        <p>Total Items</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-hand-holding"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $found_items; ?></h3>
                        <p>Found Items</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-question-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $lost_items; ?></h3>
                        <p>Lost Items</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $available_items; ?></h3>
                        <p>Available Items</p>
                    </div>
                </div>
            </div>

            <div class="items-table-container">
                <h2><i class="fas fa-list"></i> All Items</h2>
                <table class="items-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Item Name</th>
                            <th>Type</th>
                            <th>Description</th>
                            <th>Location</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Contact Email</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT * FROM items ORDER BY date_added DESC";
                        $result = mysqli_query($conn, $query);
                        
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo '<tr>';
                                echo '<td>' . $row['id'] . '</td>';
                                echo '<td>' . htmlspecialchars($row['item_name']) . '</td>';
                                echo '<td><span class="badge ' . ($row['item_type'] == 'found' ? 'badge-found' : 'badge-lost') . '">' . 
                                     ucfirst($row['item_type']) . '</span></td>';
                                echo '<td>' . htmlspecialchars(substr($row['description'], 0, 50)) . '...</td>';
                                echo '<td>' . htmlspecialchars($row['location']) . '</td>';
                                echo '<td>' . date('M d, Y', strtotime($row['date_found_lost'])) . '</td>';
                                echo '<td><span class="badge badge-' . $row['status'] . '">' . 
                                     ucfirst($row['status']) . '</span></td>';
                                echo '<td>' . htmlspecialchars($row['contact_email']) . '</td>';
                                echo '<td class="actions">';
                                echo '<a href="delete_item.php?id=' . $row['id'] . '" class="btn-delete" 
                                      onclick="return confirm(\'Are you sure you want to delete this item?\')">
                                      <i class="fas fa-trash"></i> Delete</a>';
                                echo '</td>';
                                echo '</tr>';
                            }
                        } else {
                            echo '<tr><td colspan="9" class="no-data">No items found</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
    </div>
    <script src="script.js"></script>
</body>
</html>