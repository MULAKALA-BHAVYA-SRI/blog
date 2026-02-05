<?php
include '../config/config.php';
session_start();

// Check if the post ID is provided in the URL
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$post_id = $_GET['id'];

// Fetch the post details, including the author and category
$query = "SELECT posts.*, users.username, categories.name AS category 
          FROM posts 
          JOIN users ON posts.user_id = users.id 
          JOIN categories ON posts.category_id = categories.id 
          WHERE posts.id = $post_id";
$result = $conn->query($query);

// Check if the post exists
if ($result->num_rows == 0) {
    echo "Post not found.";
    exit();
}

$post = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>View Post</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <style>
        body { background-color: lavender; }
        .container { margin-top: 50px; }
        .post-image { width: 100%; height: auto; max-height: 400px; object-fit: cover; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <h2 class="card-title"><?= htmlspecialchars($post['title']); ?></h2>
                        <p class="text-muted">Posted by <?= htmlspecialchars($post['username']); ?> on <?= date('F j, Y', strtotime($post['created_at'])); ?></p>
                        <p><strong>Category:</strong> <?= htmlspecialchars($post['category']); ?></p>
                        
                        <?php if ($post['image']): ?>
                            <img src="../<?= $post['image']; ?>" alt="Post Image" class="post-image">
                        <?php endif; ?>

                        <div class="mt-4">
                            <p><?= nl2br(htmlspecialchars($post['content'])); ?></p>
                        </div>

                        
                        <a href="
                        <?php
                            if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
                                echo 'admin/admin_dashboard.php';
                            } elseif (isset($_SESSION['role']) && $_SESSION['role'] == 'user') {
                                echo 'user/user_dashboard.php';
                            } else {
                                echo '../index.php';
                            }
                        ?>" class="btn btn-primary mt-3">Back to Home</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

<?php $conn->close(); ?>
