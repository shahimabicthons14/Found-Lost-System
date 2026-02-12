<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Found & Lost Items - University</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <header>
            <h1><i class= "fas fa-search"></i>University of Vavuniya Found & Lost System</h1>
            <nav>
                <a href="index.php"><i class="fas fa-home"></i> Home</a>
                <a href="#found-items">Found Items</a>
                <a href="#lost-items">Lost Items</a>
                <a href="add_item.php"><i class="fas fa-plus"></i> Report Item</a>
                <a href="dashboard.php" class="admin-btn"><i class="fas fa-cog"></i> Admin</a>
            </nav>
        </header>

        <div class="search-section">
            <h2>Find Lost Items or Report Found Items</h2>
            <form method="GET" action="index.php" class="search-form">
                <input type="text" name="search" placeholder="Search items (e.g., 'wallet', 'keys', 'phone')" 
                       value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                <select name="type">
                    <option value="">All Types</option>
                    <option value="found" <?php echo (isset($_GET['type']) && $_GET['type'] == 'found') ? 'selected' : ''; ?>>Found Items</option>
                    <option value="lost" <?php echo (isset($_GET['type']) && $_GET['type'] == 'lost') ? 'selected' : ''; ?>>Lost Items</option>
                </select>
                <button type="submit"><i class="fas fa-search"></i> Search</button>
            </form>
        </div>

        <main>
            <section id="found-items" class="items-section">
                <h2><i class="fas fa-hand-holding"></i> Recently Found Items</h2>
                <div class="items-grid">
                    <?php
                    $search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
                    $type = isset($_GET['type']) ? mysqli_real_escape_string($conn, $_GET['type']) : '';
                    
                    $query = "SELECT * FROM items WHERE status = 'available'";
                    
                    if (!empty($search)) {
                        $query .= " AND (item_name LIKE '%$search%' OR description LIKE '%$search%' OR location LIKE '%$search%')";
                    }
                    
                    if (!empty($type)) {
                        $query .= " AND item_type = '$type'";
                    } else {
                        $query .= " AND item_type = 'found'";
                    }
                    
                    $query .= " ORDER BY date_added DESC LIMIT 6";
                    
                    $result = mysqli_query($conn, $query);
                    
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo '<div class="item-card">';
                            echo '<div class="item-header">';
                            echo '<span class="item-type found">Found</span>';
                            if ($row['status'] == 'claimed') {
                                echo '<span class="item-status claimed">Claimed</span>';
                            }
                            echo '</div>';
                            echo '<h3>' . htmlspecialchars($row['item_name']) . '</h3>';
                            echo '<p><strong>Description:</strong> ' . htmlspecialchars($row['description']) . '</p>';
                            echo '<p><strong>Location:</strong> ' . htmlspecialchars($row['location']) . '</p>';
                            echo '<p><strong>Date Found:</strong> ' . date('M d, Y', strtotime($row['date_found_lost'])) . '</p>';
                            echo '<div class="contact-info">';
                            echo '<p><i class="fas fa-envelope"></i> ' . htmlspecialchars($row['contact_email']) . '</p>';
                            echo '</div>';
                            echo '</div>';
                        }
                    } else {
                        echo '<p class="no-items">No found items available at the moment.</p>';
                    }
                    ?>
                </div>
            </section>

            <section id="lost-items" class="items-section">
                <h2><i class="fas fa-question-circle"></i> Recently Lost Items</h2>
                <div class="items-grid">
                    <?php
                    $query = "SELECT * FROM items WHERE status = 'available' AND item_type = 'lost' ORDER BY date_added DESC LIMIT 6";
                    
                    if (!empty($search) && empty($type)) {
                        $query = "SELECT * FROM items WHERE status = 'available' AND item_type = 'lost' 
                                 AND (item_name LIKE '%$search%' OR description LIKE '%$search%' OR location LIKE '%$search%') 
                                 ORDER BY date_added DESC LIMIT 6";
                    }
                    
                    $result = mysqli_query($conn, $query);
                    
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo '<div class="item-card">';
                            echo '<div class="item-header">';
                            echo '<span class="item-type lost">Lost</span>';
                            echo '</div>';
                            echo '<h3>' . htmlspecialchars($row['item_name']) . '</h3>';
                            echo '<p><strong>Description:</strong> ' . htmlspecialchars($row['description']) . '</p>';
                            echo '<p><strong>Location:</strong> ' . htmlspecialchars($row['location']) . '</p>';
                            echo '<p><strong>Date Lost:</strong> ' . date('M d, Y', strtotime($row['date_found_lost'])) . '</p>';
                            echo '<div class="contact-info">';
                            echo '<p><i class="fas fa-user"></i> Contact: ' . htmlspecialchars($row['contact_phone']) . '</p>';
                            echo '</div>';
                            echo '</div>';
                        }
                    } else {
                        echo '<p class="no-items">No lost items reported at the moment.</p>';
                    }
                    ?>
                </div>
            </section>
        </main>

        <footer>
            <p>University Found & Lost System &copy; <?php echo date('Y'); ?></p>
            <p>For admin access, go to <a href="dashboard.php">Dashboard</a></p>
        </footer>
    </div>

    <script src="script.js"></script>
</body>
</html>