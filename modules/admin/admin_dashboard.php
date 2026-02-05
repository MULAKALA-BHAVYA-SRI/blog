<?php
include '../../config/config.php';
session_start();
// Ensure the user is an admin
if ($_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

// Fetch all posts along with the user information
$query = "SELECT posts.*, users.username, categories.name AS category FROM posts 
          JOIN users ON posts.user_id = users.id 
          JOIN categories ON posts.category_id = categories.id 
          ORDER BY posts.created_at DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body { background-color: lavender; }
        .card { margin: 15px; }
        .navbar { background-color: #D8BFD8; }
        .navbar-brand img { width: 50px; }
        .card { margin-bottom: 20px; }
    </style>
</head>
<body>
<?php include('admin_navbar.php'); ?>

<div class="container mt-5">
    <h2>Posts</h2>
    <div class="row">
        <?php while ($post = $result->fetch_assoc()): ?>
            <div class="col-md-4 post-card" id="post-<?= $post['id']; ?>">
                <div class="card">
                    <img class="card-img-top" src="../../<?= $post['image']; ?>" alt="Post Image">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($post['title']); ?></h5>
                        <p class="card-text"><?= htmlspecialchars(substr($post['content'], 0, 100)); ?>...</p>
                        <p><strong>Author:</strong> <?= htmlspecialchars($post['username']); ?></p>
                        <p><strong>Category:</strong> <?= htmlspecialchars($post['category']); ?></p>
                        <!-- <a href="../update_post.php?id=<?= $post['id']; ?>" class="btn btn-primary">Edit</a>
                        <button class="btn btn-danger delete-post" data-id="<?= $post['id']; ?>">Delete</button> -->
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>
</body>
</html>

<?php $conn->close(); ?>
