<?php
require_once 'config.php';

// Redirect to dashboard if not logged in
if (!isAdminLoggedIn()) {
    header("Location: dashboard.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // First, check if item exists
    $check_query = "SELECT * FROM items WHERE id = $id";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        // Delete the item
        $delete_query = "DELETE FROM items WHERE id = $id";
        
        if (mysqli_query($conn, $delete_query)) {
            $_SESSION['delete_success'] = "Item deleted successfully!";
        } else {
            $_SESSION['delete_error'] = "Error deleting item: " . mysqli_error($conn);
        }
    } else {
        $_SESSION['delete_error'] = "Item not found!";
    }
}

// Redirect back to dashboard
header("Location: dashboard.php");
exit();
?>