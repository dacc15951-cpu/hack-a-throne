<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Asset Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            height: 100vh;
            display: flex;
            align-items: center;
        }
        .signup-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            width: 450px;
        }
        .signup-header {
            background: #343a40;
            color: white;
            padding: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container d-flex justify-content-center">
        <div class="signup-container">
            <div class="signup-header">
                <h3>Create Account</h3>
                <p class="mb-0">Asset Tracker System</p>
            </div>
            <div class="p-4">
                <?php
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $username = $_POST['username'];
                   $password = $_POST['password']; // Store password in plain text
                    $company = $_POST['company'];
                    $designation = $_POST['designation'];
                    
                    // Check if username already exists
                    $check_sql = "SELECT id FROM users WHERE username = '$username'";
                    $check_result = $conn->query($check_sql);
                    
                    if ($check_result->num_rows > 0) {
                        echo '<div class="alert alert-danger">Username already exists!</div>';
                    } else {
                        $sql = "INSERT INTO users (username, password, company_name, designation) 
                                VALUES ('$username', '$password', '$company', '$designation')";
                        
                        if ($conn->query($sql) {
                            echo '<div class="alert alert-success">Account created successfully! <a href="index.php">Login here</a></div>';
                        } else {
                            echo '<div class="alert alert-danger">Error: ' . $conn->error . '</div>';
                        }
                    }
                }
                ?>
                <form method="POST">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label for="company" class="form-label">Company Name</label>
                        <input type="text" class="form-control" id="company" name="company" required>
                    </div>
                    <div class="mb-3">
                        <label for="designation" class="form-label">Designation</label>
                        <select class="form-control" id="designation" name="designation" required>
                            <option value="">Select Designation</option>
                            <option value="admin">Admin</option>
                            <option value="it_staff">IT Staff</option>
                            <option value="manager">Manager</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Sign Up</button>
                </form>
                <div class="text-center mt-3">
                    <p>Already have an account? <a href="index.php">Login</a></p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>