<?php 
include 'config.php';
checkAuth();
checkRole(['admin', 'it_staff']); // Only admin and IT staff can add assets

// Check if we're editing an existing asset
$editing = false;
$asset_data = null;

if (isset($_GET['edit'])) {
    $asset_id = $_GET['edit'];
    $sql = "SELECT * FROM assets WHERE id = $asset_id";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $editing = true;
        $asset_data = $result->fetch_assoc();
    }
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $type = $_POST['type'];
    $description = $_POST['description'];
    $batch_no = $_POST['batch_no'];
    $buyer_name = $_POST['buyer_name'];
    $location = $_POST['location'];
    $buying_date = $_POST['buying_date'];
    $warranty_date = $_POST['warranty_date'];
    $status = $_POST['status'];
    $assigned_to = $_POST['assigned_to'];
    $vendor_name = $_POST['vendor_name'];
    $software_name = $_POST['software_name'];
    $access_details = $_POST['access_details'];
    $server_payment_info = $_POST['server_payment_info'];
    $policies = $_POST['policies'];
    $created_by = $_SESSION['user_id'];
    
    if ($editing) {
        // Update existing asset
        $asset_id = $_POST['asset_id'];
        $sql = "UPDATE assets SET name='$name', category='$category', type='$type', description='$description', 
                batch_no='$batch_no', buyer_name='$buyer_name', location='$location', buying_date='$buying_date', 
                warranty_date='$warranty_date', status='$status', assigned_to='$assigned_to', vendor_name='$vendor_name', 
                software_name='$software_name', access_details='$access_details', server_payment_info='$server_payment_info', 
                policies='$policies' WHERE id=$asset_id";
        
        if ($conn->query($sql)) {
            echo '<div class="alert alert-success">Asset updated successfully!</div>';
        } else {
            echo '<div class="alert alert-danger">Error: ' . $conn->error . '</div>';
        }
    } else {
        // Add new asset
        $sql = "INSERT INTO assets (name, category, type, description, batch_no, buyer_name, location, buying_date, warranty_date, status, assigned_to, vendor_name, software_name, access_details, server_payment_info, policies, created_by) 
                VALUES ('$name', '$category', '$type', '$description', '$batch_no', '$buyer_name', '$location', '$buying_date', '$warranty_date', '$status', '$assigned_to', '$vendor_name', '$software_name', '$access_details', '$server_payment_info', '$policies', '$created_by')";
        
        if ($conn->query($sql)) {
            echo '<div class="alert alert-success">Asset added successfully!</div>';
        } else {
            echo '<div class="alert alert-danger">Error: ' . $conn->error . '</div>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $editing ? 'Edit' : 'Add'; ?> Asset - Asset Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background: #343a40;
            color: white;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 10px 15px;
        }
        .sidebar a:hover {
            background: #495057;
        }
        .main-content {
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar p-0">
                <div class="p-3">
                    <h4>Asset Tracker</h4>
                    <p class="text-muted small"><?php echo $_SESSION['company']; ?></p>
                </div>
                <hr class="bg-light">
                <div class="menu">
                    <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
                    <a href="add_asset.php" class="active"><i class="bi bi-plus-circle"></i> <?php echo $editing ? 'Edit' : 'Add'; ?> Asset</a>
                    <a href="view_assets.php"><i class="bi bi-list-check"></i> View Assets</a>
                    <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 main-content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><?php echo $editing ? 'Edit Asset' : 'Add New Asset'; ?></h2>
                    <div class="d-flex align-items-center">
                        <span class="me-2">Welcome, <?php echo $_SESSION['username']; ?></span>
                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="bi bi-person text-white"></i>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <form method="POST">
                            <?php if ($editing): ?>
                                <input type="hidden" name="asset_id" value="<?php echo $asset_data['id']; ?>">
                            <?php endif; ?>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Asset Name *</label>
                                        <input type="text" class="form-control" name="name" value="<?php echo $editing ? $asset_data['name'] : ''; ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Category *</label>
                                        <select class="form-control" name="category" id="category" required onchange="toggleFields()">
                                            <option value="">Select Category</option>
                                            <option value="hardware" <?php echo ($editing && $asset_data['category'] == 'hardware') ? 'selected' : ''; ?>>Hardware</option>
                                            <option value="software" <?php echo ($editing && $asset_data['category'] == 'software') ? 'selected' : ''; ?>>Software</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Type *</label>
                                        <select class="form-control" name="type" id="type" required>
                                            <option value="">Select Type</option>
                                            <!-- Hardware options -->
                                            <option value="Laptop" class="hardware-option" <?php echo ($editing && $asset_data['type'] == 'Laptop') ? 'selected' : ''; ?>>Laptop</option>
                                            <option value="Desktop" class="hardware-option" <?php echo ($editing && $asset_data['type'] == 'Desktop') ? 'selected' : ''; ?>>Desktop</option>
                                            <option value="CPU" class="hardware-option" <?php echo ($editing && $asset_data['type'] == 'CPU') ? 'selected' : ''; ?>>CPU</option>
                                            <option value="Keyboard" class="hardware-option" <?php echo ($editing && $asset_data['type'] == 'Keyboard') ? 'selected' : ''; ?>>Keyboard</option>
                                            <option value="Server" class="hardware-option" <?php echo ($editing && $asset_data['type'] == 'Server') ? 'selected' : ''; ?>>Server</option>
                                            <option value="Other Hardware" class="hardware-option" <?php echo ($editing && $asset_data['type'] == 'Other Hardware') ? 'selected' : ''; ?>>Other Hardware</option>
                                            <!-- Software options -->
                                            <option value="Operating System" class="software-option" <?php echo ($editing && $asset_data['type'] == 'Operating System') ? 'selected' : ''; ?>>Operating System</option>
                                            <option value="Application Software" class="software-option" <?php echo ($editing && $asset_data['type'] == 'Application Software') ? 'selected' : ''; ?>>Application Software</option>
                                            <option value="Security Software" class="software-option" <?php echo ($editing && $asset_data['type'] == 'Security Software') ? 'selected' : ''; ?>>Security Software</option>
                                            <option value="Other Software" class="software-option" <?php echo ($editing && $asset_data['type'] == 'Other Software') ? 'selected' : ''; ?>>Other Software</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Status *</label>
                                        <select class="form-control" name="status" required>
                                            <option value="active" <?php echo ($editing && $asset_data['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
                                            <option value="damaged" <?php echo ($editing && $asset_data['status'] == 'damaged') ? 'selected' : ''; ?>>Damaged</option>
                                            <option value="retired" <?php echo ($editing && $asset_data['status'] == 'retired') ? 'selected' : ''; ?>>Retired</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" name="description" rows="2"><?php echo $editing ? $asset_data['description'] : ''; ?></textarea>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Batch Number</label>
                                        <input type="text" class="form-control" name="batch_no" value="<?php echo $editing ? $asset_data['batch_no'] : ''; ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Buyer Name</label>
                                        <input type="text" class="form-control" name="buyer_name" value="<?php echo $editing ? $asset_data['buyer_name'] : ''; ?>">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Location</label>
                                        <input type="text" class="form-control" name="location" value="<?php echo $editing ? $asset_data['location'] : ''; ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Assigned To</label>
                                        <input type="text" class="form-control" name="assigned_to" value="<?php echo $editing ? $asset_data['assigned_to'] : ''; ?>">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Buying Date</label>
                                        <input type="date" class="form-control" name="buying_date" value="<?php echo $editing ? $asset_data['buying_date'] : ''; ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Warranty Date</label>
                                        <input type="date" class="form-control" name="warranty_date" value="<?php echo $editing ? $asset_data['warranty_date'] : ''; ?>">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Vendor Name</label>
                                <input type="text" class="form-control" name="vendor_name" value="<?php echo $editing ? $asset_data['vendor_name'] : ''; ?>">
                            </div>
                            
                            <!-- Software-specific fields -->
                            <div id="software-fields" style="display: none;">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Software Name</label>
                                            <input type="text" class="form-control" name="software_name" value="<?php echo $editing ? $asset_data['software_name'] : ''; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Server Payment Info</label>
                                            <input type="text" class="form-control" name="server_payment_info" value="<?php echo $editing ? $asset_data['server_payment_info'] : ''; ?>">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Access Details</label>
                                    <textarea class="form-control" name="access_details" rows="2"><?php echo $editing ? $asset_data['access_details'] : ''; ?></textarea>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Policies</label>
                                    <textarea class="form-control" name="policies" rows="2"><?php echo $editing ? $asset_data['policies'] : ''; ?></textarea>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary"><?php echo $editing ? 'Update' : 'Add'; ?> Asset</button>
                            <a href="view_assets.php" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleFields() {
            var category = document.getElementById('category').value;
            var typeSelect = document.getElementById('type');
            var softwareFields = document.getElementById('software-fields');
            
            // Show/hide software-specific fields
            if (category === 'software') {
                softwareFields.style.display = 'block';
            } else {
                softwareFields.style.display = 'none';
            }
            
            // Show/hide options based on category
            var options = typeSelect.getElementsByTagName('option');
            for (var i = 0; i < options.length; i++) {
                if (category === 'hardware') {
                    if (options[i].className === 'hardware-option') {
                        options[i].style.display = 'block';
                    } else {
                        options[i].style.display = 'none';
                    }
                } else if (category === 'software') {
                    if (options[i].className === 'software-option') {
                        options[i].style.display = 'block';
                    } else {
                        options[i].style.display = 'none';
                    }
                } else {
                    options[i].style.display = 'block';
                }
            }
            
            // Reset type selection if it's not compatible with the selected category
            if ((category === 'hardware' && typeSelect.value && !typeSelect.options[typeSelect.selectedIndex].classList.contains('hardware-option')) ||
                (category === 'software' && typeSelect.value && !typeSelect.options[typeSelect.selectedIndex].classList.contains('software-option'))) {
                typeSelect.value = '';
            }
        }
        
        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            // If editing, set the category to show/hide appropriate fields
            <?php if ($editing): ?>
                toggleFields();
            <?php endif; ?>
        });
    </script>
</body>
</html>