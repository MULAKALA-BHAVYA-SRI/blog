<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <style>
        .navbar-custom { background-color: #D8BFD8; } 
        .navbar-brand img { height: 40px; } 
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light">
        
            <a class="navbar-brand" href="index.php">
                <img src="assets/uploads/logo.png" alt="Logo" > 
                Home ✪ ω ✪
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="includes/about.php">About Us</a>
                    </li>
                    <!-- <li class="nav-item">
                        <a class="nav-link" href="includes/contact.php">Contact Us</a>
                    </li> -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Login
                        </a>
                        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                            <a class="dropdown-item" href="modules/admin/admin_login.php">Admin Login</a>
                            <a class="dropdown-item" href="modules/user/login.php">User Login</a>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="modules/user/register.php">Register</a>
                    </li>
                    
                </ul>
            </div>
        
    </nav>
</body>
</html>