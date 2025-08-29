<?php
include 'config.php';
checkAuth();
checkRole(['admin', 'it_staff']); // Only admin and IT staff can delete assets

if (isset($_GET['id'])) {
    $asset_id = $_GET['id'];
    
    // Delete the asset
    $sql = "DELETE FROM assets WHERE id = $asset_id";
    
    if ($conn->query($sql)) {
        $_SESSION['message'] = "Asset deleted successfully!";
    } else {
        $_SESSION['error'] = "Error deleting asset: " . $conn->error;
    }
    
    // Redirect back to view assets page
    header("Location: view_assets.php");
    exit();
} else {
    header("Location: view_assets.php");
    exit();
}
?>