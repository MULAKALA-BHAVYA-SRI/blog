<?php
include '../../config/config.php';
session_start();
// Check if the user is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch posts for the logged-in user
$query = "SELECT posts.*, categories.name AS category FROM posts 
          JOIN categories ON posts.category_id = categories.id 
          WHERE user_id = $user_id 
          ORDER BY posts.created_at DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>User Dashboard</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body { background-color: lavender; }
        .card { margin: 15px; }
        .navbar { background-color: #D8BFD8; }
        .navbar-brand img { width: 50px; }
        .card { margin-bottom: 20px; }
        .welcome-msg { margin-right: 15px; color: #333; font-weight: bold; }
    </style>
</head>
<body>
<?php include('user_navbar.php'); ?>
    <div class="container mt-5">
        <h2>Your Posts</h2>
        <a href="../create_post.php" class="btn btn-success mb-3">Create New Post</a>
        <div class="row">
            <?php while ($post = $result->fetch_assoc()): ?>
                <div class="col-md-4 post-card" id="post-<?= $post['id']; ?>">
                    <div class="card">
                        <img class="card-img-top" src="../../<?= $post['image']; ?>" alt="Post Image">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($post['title']); ?></h5>
                            <p class="card-text"><?= htmlspecialchars(substr($post['content'], 0, 100)); ?>...</p>
                            <p><strong>Category:</strong> <?= htmlspecialchars($post['category']); ?></p>
                            <a href="../update_post.php?id=<?= $post['id']; ?>" class="btn btn-primary">Edit</a>
                            <button class="btn btn-danger delete-post" data-id="<?= $post['id']; ?>">Delete</button>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // Delete post via AJAX
            $('.delete-post').click(function() {
                let postId = $(this).data('id');
                let postCard = $('#post-' + postId);

                if (confirm('Are you sure you want to delete this post?')) {
                    $.ajax({
                        url: '../delete_post.php',
                        type: 'POST',
                        data: { post_id: postId },
                        success: function(response) {
                            alert(response);  // Show the response as an alert
                            if (response === 'Post deleted successfully') {
                                postCard.remove();  // Remove the post from the DOM if successful
                            }
                        },
                        error: function() {
                            alert('An error occurred. Please try again.');
                        }
                    });
                }
            });
        });
    </script>
</body>
</html>

<?php $conn->close(); ?>
