<?php
include '../config/config.php'; // include your database connection
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Fetch all posts
$query = "SELECT posts.*, users.username, categories.name AS category 
          FROM posts 
          JOIN users ON posts.user_id = users.id 
          JOIN categories ON posts.category_id = categories.id 
          ORDER BY posts.created_at DESC";

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>All Posts</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <style>
        body { background-color: lavender; }
        .card { margin: 15px; }
    </style>
</head>
<body>

    <div class="container mt-5">
    <a href="user/user_dashboard.php" class="btn btn-secondary">Back to home</a>
        <h2>All Posts</h2>
        <div class="row">
            <?php while ($post = $result->fetch_assoc()): ?>
                <div class="col-6 col-lg-6 col-sm-4">
                    <div class="card">
                        <img class="card-img-top" src="../<?= $post['image']; ?>" alt="Post Image" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($post['title']); ?></h5>
                            <p class="card-text"><?= htmlspecialchars(substr($post['content'], 0, 100)); ?>...</p>
                            <p><strong>Category:</strong> <?= htmlspecialchars($post['category']); ?></p>
                            <p><strong>Author:</strong> <?= htmlspecialchars($post['username']); ?></p>
                            <a href="view_post.php?id=<?= $post['id']; ?>" class="btn btn-primary">View</a>
                            <!-- <a href="update_post.php?id=<?= $post['id']; ?>" class="btn btn-warning">Edit</a>
                            <a href="delete_post.php?id=<?= $post['id']; ?>" class="btn btn-danger">Delete</a> -->
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>

<?php $conn->close(); ?>
