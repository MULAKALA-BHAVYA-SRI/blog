<?php
include '../../config/config.php';
session_start();

// Check if the admin is already logged in
if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'admin') {
    header('Location: admin_dashboard.php');
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Prepare and execute query
    $stmt = $conn->prepare("SELECT id, role, password, username FROM users WHERE username = ? AND role = 'admin'");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();
    
    // Check if admin exists
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($user_id, $role, $hashed_password,$fetched_username);
        $stmt->fetch();

        // Verify password
        if (password_verify($password, $hashed_password)) {
            $_SESSION['user_id'] = $user_id;
            $_SESSION['role'] = $role;
            $_SESSION['username'] = $fetched_username;
            header('Location: admin_dashboard.php');
            exit();
        } else {
            $error = "Invalid username or password.";
        }
    } else {
        $error = "Invalid username or password.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <style>
        body { background-color: lavender; }
        .container { margin-top: 50px; }
    </style>
</head>
<body>
    <div class="container">
    <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                       <h2 class="card-title text-center">Admin Login</h2>
                       <?php if (isset($error)): ?>
                       <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
                       <?php endif; ?>
                    <form action="admin_login.php" method="post">
                    <div class="form-group">
                       <label for="username">Username</label>
                       <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    <div class="form-group">
                       <label for="password">Password</label>
                       <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Login</button>
                    </form>
                    </div>
                </div>
            </div>
    </div>
    </div>
</body>
</html>

<?php $conn->close(); ?>