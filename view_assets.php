<?php 
include 'config.php';
checkAuth();

// Display success/error messages
if (isset($_SESSION['message'])) {
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
            ' . $_SESSION['message'] . '
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>';
    unset($_SESSION['message']);
}

if (isset($_SESSION['error'])) {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            ' . $_SESSION['error'] . '
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>';
    unset($_SESSION['error']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Assets - Asset Tracker</title>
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
        .asset-card {
            margin-bottom: 20px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: 0.3s;
            cursor: pointer;
        }
        .asset-card:hover {
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
            transform: translateY(-5px);
        }
        .filter-section {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .status-badge {
            font-size: 0.8rem;
            padding: 5px 10px;
            border-radius: 15px;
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
                    <?php if ($_SESSION['designation'] == 'admin' || $_SESSION['designation'] == 'it_staff') { ?>
                    <a href="add_asset.php"><i class="bi bi-plus-circle"></i> Add Asset</a>
                    <?php } ?>
                    <a href="view_assets.php" class="active"><i class="bi bi-list-check"></i> View Assets</a>
                    <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 main-content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>View Assets</h2>
                    <div class="d-flex align-items-center">
                        <span class="me-2">Welcome, <?php echo $_SESSION['username']; ?></span>
                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="bi bi-person text-white"></i>
                        </div>
                    </div>
                </div>

                <!-- Filter Section -->
                <div class="filter-section">
                    <form method="GET" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Category</label>
                            <select class="form-control" name="category" onchange="this.form.submit()">
                                <option value="">All Categories</option>
                                <option value="hardware" <?php if(isset($_GET['category']) && $_GET['category'] == 'hardware') echo 'selected'; ?>>Hardware</option>
                                <option value="software" <?php if(isset($_GET['category']) && $_GET['category'] == 'software') echo 'selected'; ?>>Software</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Type</label>
                            <select class="form-control" name="type" onchange="this.form.submit()">
                                <option value="">All Types</option>
                                <?php
                                $type_sql = "SELECT DISTINCT type FROM assets";
                                $type_result = $conn->query($type_sql);
                                while($type = $type_result->fetch_assoc()) {
                                    $selected = (isset($_GET['type']) && $_GET['type'] == $type['type']) ? 'selected' : '';
                                    echo "<option value='{$type['type']}' $selected>{$type['type']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Status</label>
                            <select class="form-control" name="status" onchange="this.form.submit()">
                                <option value="">All Status</option>
                                <option value="active" <?php if(isset($_GET['status']) && $_GET['status'] == 'active') echo 'selected'; ?>>Active</option>
                                <option value="damaged" <?php if(isset($_GET['status']) && $_GET['status'] == 'damaged') echo 'selected'; ?>>Damaged</option>
                                <option value="retired" <?php if(isset($_GET['status']) && $_GET['status'] == 'retired') echo 'selected'; ?>>Retired</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Search</label>
                            <div class="input-group">
                                <input type="text" class="form-control" name="search" value="<?php if(isset($_GET['search'])) echo $_GET['search']; ?>" placeholder="Search assets...">
                                <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
                                <a href="view_assets.php" class="btn btn-secondary"><i class="bi bi-arrow-clockwise"></i></a>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Assets List -->
                <div class="row">
                    <?php
                    // Build query with filters
                    $sql = "SELECT * FROM assets WHERE 1=1";
                    
                    if (isset($_GET['category']) && !empty($_GET['category'])) {
                        $category = $_GET['category'];
                        $sql .= " AND category = '$category'";
                    }
                    
                    if (isset($_GET['type']) && !empty($_GET['type'])) {
                        $type = $_GET['type'];
                        $sql .= " AND type = '$type'";
                    }
                    
                    if (isset($_GET['status']) && !empty($_GET['status'])) {
                        $status = $_GET['status'];
                        $sql .= " AND status = '$status'";
                    }
                    
                    if (isset($_GET['search']) && !empty($_GET['search'])) {
                        $search = $_GET['search'];
                        $sql .= " AND (name LIKE '%$search%' OR description LIKE '%$search%' OR batch_no LIKE '%$search%' OR assigned_to LIKE '%$search%')";
                    }
                    
                    $sql .= " ORDER BY id DESC";
                    
                    $result = $conn->query($sql);
                    
                    if ($result->num_rows > 0) {
                        while($asset = $result->fetch_assoc()) {
                            $warranty_status = (strtotime($asset['warranty_date']) < time()) ? 
                                '<span class="badge bg-danger status-badge">Expired</span>' : 
                                '<span class="badge bg-success status-badge">Active</span>';
                                
                            $status_badge = '';
                            switch($asset['status']) {
                                case 'active': $status_badge = 'bg-success'; break;
                                case 'damaged': $status_badge = 'bg-danger'; break;
                                case 'retired': $status_badge = 'bg-secondary'; break;
                            }
                            
                            echo "<div class='col-md-4'>
                                <div class='card asset-card' onclick='showAssetDetails({$asset['id']})'>
                                    <div class='card-body'>
                                        <div class='d-flex justify-content-between align-items-start'>
                                            <h5 class='card-title'>{$asset['name']}</h5>
                                            <span class='badge {$status_badge} status-badge'>{$asset['status']}</span>
                                        </div>
                                        <h6 class='card-subtitle mb-2 text-muted'>{$asset['type']}</h6>
                                        <p class='card-text'><small>{$asset['description']}</small></p>
                                        
                                        <div class='d-flex justify-content-between mb-2'>
                                            <span class='badge bg-primary'>{$asset['category']}</span>
                                            {$warranty_status}
                                        </div>
                                        
                                        <p class='card-text'><small class='text-muted'><i class='bi bi-person'></i> {$asset['assigned_to']}</small></p>
                                        <p class='card-text'><small class='text-muted'><i class='bi bi-calendar'></i> Warranty: {$asset['warranty_date']}</small></p>
                                        
                                        <div class='d-flex justify-content-between mt-3'>
                                            ".(($_SESSION['designation'] == 'admin' || $_SESSION['designation'] == 'it_staff') ? "
                                            <a href='add_asset.php?edit={$asset['id']}' class='btn btn-sm btn-outline-primary'><i class='bi bi-pencil'></i> Edit</a>
                                            <button class='btn btn-sm btn-outline-danger' onclick='event.stopPropagation(); deleteAsset({$asset['id']}, \"{$asset['name']}\")'><i class='bi bi-trash'></i> Delete</button>
                                            " : "")."
                                            <button class='btn btn-sm btn-outline-info' onclick='event.stopPropagation(); showAssetDetails({$asset['id']})'><i class='bi bi-info-circle'></i> Details</button>
                                        </div>
                                    </div>
                                </div>
                            </div>";
                        }
                    } else {
                        echo "<div class='col-12'><div class='alert alert-info text-center'><i class='bi bi-inbox'></i> No assets found</div></div>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Asset Details Modal -->
    <div class="modal fade" id="assetDetailsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Asset Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="assetDetailsContent">
                    <!-- Details will be loaded here by JavaScript -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Function to show asset details in modal
        function showAssetDetails(assetId) {
            fetch('get_asset_details.php?id=' + assetId)
                .then(response => response.text())
                .then(data => {
                    document.getElementById('assetDetailsContent').innerHTML = data;
                    var modal = new bootstrap.Modal(document.getElementById('assetDetailsModal'));
                    modal.show();
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('assetDetailsContent').innerHTML = '<div class="alert alert-danger">Error loading asset details.</div>';
                    var modal = new bootstrap.Modal(document.getElementById('assetDetailsModal'));
                    modal.show();
                });
        }
        
        // Function to delete an asset
        function deleteAsset(assetId, assetName) {
            if (confirm(`Are you sure you want to delete "${assetName}"? This action cannot be undone.`)) {
                window.location.href = `delete_asset.php?id=${assetId}`;
            }
        }
        
        // Close modal when clicking outside
        document.getElementById('assetDetailsModal').addEventListener('click', function(event) {
            if (event.target === this) {
                var modal = bootstrap.Modal.getInstance(this);
                modal.hide();
            }
        });
    </script>
</body>
</html>