<?php
require_once 'config.php';

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_name = mysqli_real_escape_string($conn, $_POST['item_name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $item_type = mysqli_real_escape_string($conn, $_POST['item_type']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $date_found_lost = mysqli_real_escape_string($conn, $_POST['date_found_lost']);
    $contact_email = mysqli_real_escape_string($conn, $_POST['contact_email']);
    $contact_phone = mysqli_real_escape_string($conn, $_POST['contact_phone']);
    
    // Handle image upload (optional)
    $image_path = '';
    if (isset($_FILES['item_image']) && $_FILES['item_image']['error'] == 0) {
        $target_dir = "images/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $image_name = time() . '_' . basename($_FILES['item_image']['name']);
        $target_file = $target_dir . $image_name;
        
        if (move_uploaded_file($_FILES['item_image']['tmp_name'], $target_file)) {
            $image_path = $target_file;
        }
    }
    
    $query = "INSERT INTO items (item_name, description, item_type, location, date_found_lost, 
              contact_email, contact_phone, image_path) 
              VALUES ('$item_name', '$description', '$item_type', '$location', '$date_found_lost', 
              '$contact_email', '$contact_phone', '$image_path')";
    
    if (mysqli_query($conn, $query)) {
        $success_message = "Item reported successfully!";
    } else {
        $error_message = "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Found/Lost Item</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-plus-circle"></i> Report Found or Lost Item</h1>
            <nav>
                <a href="index.php"><i class="fas fa-home"></i> Home</a>
                <a href="#found-items">Found Items</a>
                <a href="#lost-items">Lost Items</a>
                <a href="dashboard.php"><i class="fas fa-cog"></i> Admin</a>
            </nav>
        </header>

        <div class="form-container">
            <?php if ($success_message): ?>
                <div class="alert success">
                    <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
                    <a href="index.php">View Items</a> | 
                    <a href="add_item.php">Add Another</a>
                </div>
            <?php endif; ?>
            
            <?php if ($error_message): ?>
                <div class="alert error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="" enctype="multipart/form-data" class="item-form">
                <div class="form-group">
                    <label for="item_type"><i class="fas fa-tag"></i> Item Type *</label>
                    <select id="item_type" name="item_type" required onchange="toggleContactInfo()">
                        <option value="">Select Type</option>
                        <option value="found">I Found an Item</option>
                        <option value="lost">I Lost an Item</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="item_name"><i class="fas fa-cube"></i> Item Name *</label>
                    <input type="text" id="item_name" name="item_name" required 
                           placeholder="e.g., Wallet, Phone, Keys, Bag">
                </div>

                <div class="form-group">
                    <label for="description"><i class="fas fa-file-alt"></i> Description *</label>
                    <textarea id="description" name="description" rows="4" required 
                              placeholder="Describe the item in detail (color, brand, distinctive features)"></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="location"><i class="fas fa-map-marker-alt"></i> Location *</label>
                        <input type="text" id="location" name="location" required 
                               placeholder="e.g., Library, Cafeteria, Building A, Room 101">
                    </div>
                    <div class="form-group">
                        <label for="date_found_lost"><i class="fas fa-calendar"></i> Date *</label>
                        <input type="date" id="date_found_lost" name="date_found_lost" required 
                               value="<?php echo date('Y-m-d'); ?>">
                    </div>
                </div>

                <div id="contact-info">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="contact_email"><i class="fas fa-envelope"></i> Contact Email *</label>
                            <input type="email" id="contact_email" name="contact_email" required 
                                   placeholder="your.email@example.com">
                        </div>
                        <div class="form-group">
                            <label for="contact_phone"><i class="fas fa-phone"></i> Contact Phone</label>
                            <input type="tel" id="contact_phone" name="contact_phone" 
                                   placeholder="(123) 456-7890">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="item_image"><i class="fas fa-image"></i> Item Image (Optional)</label>
                    <input type="file" id="item_image" name="item_image" accept="image/*">
                    <small>Upload a clear photo of the item (Max: 2MB)</small>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-paper-plane"></i> Submit Report
                    </button>
                    <button type="reset" class="btn-reset">
                        <i class="fas fa-redo"></i> Reset Form
                    </button>
                    <a href="index.php" class="btn-cancel">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>
            </form>
        </div>

        <footer>
            <p>Report items responsibly. Provide accurate information to help others.</p>
            <p>Need help? Contact university administration.</p>
        </footer>
    </div>

    <script src="script.js"></script>
</body>
</html>