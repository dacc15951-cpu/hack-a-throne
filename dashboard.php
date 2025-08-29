<?php 
include 'config.php';
checkAuth();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Asset Tracker</title>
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
        .card {
            margin-bottom: 20px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: 0.3s;
        }
        .card:hover {
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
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
                    <a href="dashboard.php" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a>
                    <?php if ($_SESSION['designation'] == 'admin' || $_SESSION['designation'] == 'it_staff') { ?>
                    <a href="add_asset.php"><i class="bi bi-plus-circle"></i> Add Asset</a>
                    <?php } ?>
                    <a href="view_assets.php"><i class="bi bi-list-check"></i> View Assets</a>
                    <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 main-content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Dashboard</h2>
                    <div class="d-flex align-items-center">
                        <span class="me-2">Welcome, <?php echo $_SESSION['username']; ?> (<?php echo $_SESSION['designation']; ?>)</span>
                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="bi bi-person text-white"></i>
                        </div>
                    </div>
                </div>

                <!-- Alert for warranty expiration -->
                <?php
                $alert_sql = "SELECT * FROM assets WHERE warranty_date <= DATE_ADD(CURDATE(), INTERVAL 7 DAY) AND warranty_date >= CURDATE()";
                $alert_result = $conn->query($alert_sql);
                
                if ($alert_result->num_rows > 0) {
                    echo '<div class="alert alert-warning">';
                    echo '<h5><i class="bi bi-exclamation-triangle"></i> Warranty Alerts</h5>';
                    while($asset = $alert_result->fetch_assoc()) {
                        $days_left = round((strtotime($asset['warranty_date']) - time()) / (60 * 60 * 24));
                        echo "<p>Warranty for {$asset['name']} expires in $days_left days.</p>";
                    }
                    echo '</div>';
                }
                ?>

                <!-- Stats Cards -->
                <div class="row">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <h5 class="card-title">Total Assets</h5>
                                <?php
                                $total_sql = "SELECT COUNT(*) as total FROM assets";
                                $total_result = $conn->query($total_sql);
                                $total = $total_result->fetch_assoc()['total'];
                                ?>
                                <h2><?php echo $total; ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <h5 class="card-title">Hardware</h5>
                                <?php
                                $hw_sql = "SELECT COUNT(*) as total FROM assets WHERE category='hardware'";
                                $hw_result = $conn->query($hw_sql);
                                $hw_total = $hw_result->fetch_assoc()['total'];
                                ?>
                                <h2><?php echo $hw_total; ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <h5 class="card-title">Software</h5>
                                <?php
                                $sw_sql = "SELECT COUNT(*) as total FROM assets WHERE category='software'";
                                $sw_result = $conn->query($sw_sql);
                                $sw_total = $sw_result->fetch_assoc()['total'];
                                ?>
                                <h2><?php echo $sw_total; ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-dark">
                            <div class="card-body">
                                <h5 class="card-title">Expiring Soon</h5>
                                <?php
                                $exp_sql = "SELECT COUNT(*) as total FROM assets WHERE warranty_date <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)";
                                $exp_result = $conn->query($exp_sql);
                                $exp_total = $exp_result->fetch_assoc()['total'];
                                ?>
                                <h2><?php echo $exp_total; ?></h2>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Assets -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5>Recent Assets</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Category</th>
                                        <th>Type</th>
                                        <th>Buying Date</th>
                                        <th>Warranty</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $recent_sql = "SELECT * FROM assets ORDER BY id DESC LIMIT 5";
                                    $recent_result = $conn->query($recent_sql);
                                    
                                    if ($recent_result->num_rows > 0) {
                                        while($asset = $recent_result->fetch_assoc()) {
                                            $warranty_status = (strtotime($asset['warranty_date']) < time()) ? 
                                                '<span class="badge bg-danger">Expired</span>' : 
                                                '<span class="badge bg-success">Active</span>';
                                                
                                            echo "<tr>
                                                <td>{$asset['name']}</td>
                                                <td>{$asset['category']}</td>
                                                <td>{$asset['type']}</td>
                                                <td>{$asset['buying_date']}</td>
                                                <td>{$warranty_status}</td>
                                                <td><span class='badge bg-primary'>{$asset['status']}</span></td>
                                            </tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='6' class='text-center'>No assets found</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>