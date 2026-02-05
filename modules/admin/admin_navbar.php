<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <style>
        body { background-color: lavender; }
        .card { margin: 15px; }
        .navbar { background-color: #D8BFD8; } /* Light purple shade */
        .navbar-brand img { height: 40px; } 
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light">
    <a class="navbar-brand" href="admin_dashboard.php">
            <img src="../../assets/uploads/logo.png" alt="Logo" height="50">
        </a>
        <a class="navbar-brand" href="admin_dashboard.php">Admin Dashboard</a>
        <?php if (isset($_SESSION['username'])): ?>
                <span class="navbar-text welcome-msg">
                    <h3>Welcome, <?= htmlspecialchars($_SESSION['username']); ?> </h3>
                </span>
        <?php endif; ?>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link" href="manage_users.php">Manage Users</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="manage_posts.php">Manage Posts</a>
                </li> 
                <li class="nav-item">
                    <a class="nav-link" href="view_users_posts.php">View </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../../logout.php">Logout</a>
                </li>
            </ul>
        </div>
    </nav>
</body>
</html>