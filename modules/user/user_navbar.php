<nav class="navbar navbar-expand-lg navbar-light">
        <a class="navbar-brand" href="#">
            <img src="../../assets/uploads/logo.png" alt="Logo" height="50">
        </a>
        <a class="navbar-brand" href="#">User Dashboard</a>
        <?php if (isset($_SESSION['username'])): ?>
                    <span class="navbar-text welcome-msg">
                        <h3>Welcome, <?= htmlspecialchars($_SESSION['username']); ?> </h3>
                    </span>
                <?php endif; ?>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ml-auto">
                
                <li class="nav-item">
                    <a class="nav-link" href="../posts.php">Posts</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../../logout.php">Logout</a>
                </li>
            </ul>
        </div>
    </nav>