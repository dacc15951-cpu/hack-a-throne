<?php
include 'config.php';

if (isset($_GET['id'])) {
    $asset_id = $_GET['id'];
    $sql = "SELECT * FROM assets WHERE id = $asset_id";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $asset = $result->fetch_assoc();
        
        // Determine warranty status
        $warranty_status = (strtotime($asset['warranty_date']) < time()) ? 
            '<span class="badge bg-danger">Expired</span>' : 
            '<span class="badge bg-success">Active</span>';
            
        // Determine status badge color
        $status_badge = '';
        switch($asset['status']) {
            case 'active': $status_badge = 'bg-success'; break;
            case 'damaged': $status_badge = 'bg-danger'; break;
            case 'retired': $status_badge = 'bg-secondary'; break;
        }
        
        echo "<div class='row'>
                <div class='col-md-6'>
                    <h4>{$asset['name']}</h4>
                    <p class='text-muted'>{$asset['type']} • <span class='badge {$status_badge}'>{$asset['status']}</span></p>
                </div>
                <div class='col-md-6 text-end'>
                    <p>Warranty Status: {$warranty_status}</p>
                </div>
            </div>
            
            <hr>
            
            <div class='row'>
                <div class='col-md-6'>
                    <h5>Basic Information</h5>
                    <p><strong>Category:</strong> {$asset['category']}</p>
                    <p><strong>Description:</strong> {$asset['description']}</p>
                    <p><strong>Batch Number:</strong> {$asset['batch_no']}</p>
                    <p><strong>Buyer Name:</strong> {$asset['buyer_name']}</p>
                    <p><strong>Location:</strong> {$asset['location']}</p>
                </div>
                <div class='col-md-6'>
                    <h5>Dates & Status</h5>
                    <p><strong>Buying Date:</strong> {$asset['buying_date']}</p>
                    <p><strong>Warranty Date:</strong> {$asset['warranty_date']}</p>
                    <p><strong>Assigned To:</strong> {$asset['assigned_to']}</p>
                    <p><strong>Vendor:</strong> {$asset['vendor_name']}</p>
                </div>
            </div>";
            
        // Show software-specific details if it's software
        if ($asset['category'] == 'software') {
            echo "<hr>
                  <div class='row'>
                    <div class='col-12'>
                        <h5>Software Details</h5>
                        <p><strong>Software Name:</strong> {$asset['software_name']}</p>
                        <p><strong>Access Details:</strong> {$asset['access_details']}</p>
                        <p><strong>Server Payment Info:</strong> {$asset['server_payment_info']}</p>
                        <p><strong>Policies:</strong> {$asset['policies']}</p>
                    </div>
                  </div>";
        }
        
    } else {
        echo "<div class='alert alert-danger'>Asset not found.</div>";
    }
} else {
    echo "<div class='alert alert-danger'>Invalid request.</div>";
}
?>