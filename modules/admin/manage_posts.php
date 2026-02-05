<?php
include '../../config/config.php';
session_start();

// Ensure the user is an admin
if ($_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

// Fetch all posts along with the user information
$query = "SELECT posts.*, users.username FROM posts JOIN users ON posts.user_id = users.id";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Posts</title>
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../assets/css/styles.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<?php include ('admin_navbar.php'); ?>

<div class="container mt-5">
    <h2>Manage Posts</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Post ID</th>
                <th>Title</th>
                <th>Author</th>
                <th>Content</th>
                <th>Created At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($post = $result->fetch_assoc()): ?>
            <tr id="post-<?= $post['id']; ?>">
                <td><?= $post['id']; ?></td>
                <td><?= htmlspecialchars($post['title']); ?></td>
                <td><?= htmlspecialchars($post['username']); ?></td>
                <td><?= htmlspecialchars(substr($post['content'], 0, 100)); ?>...</td>
                <td><?= $post['created_at']; ?></td>
                <td>
                    <button class="btn btn-danger delete-post" data-id="<?= $post['id']; ?>">Delete</button>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script>
$(document).ready(function() {
    $('.delete-post').on('click', function() {
        var postId = $(this).data('id');
        if (confirm('Are you sure you want to delete this post?')) {
            $.ajax({
                url: 'delete_post.php',
                type: 'POST',
                data: { post_id: postId },
                success: function(response) {
                    if (response.success) {
                        $('#post-' + postId).remove();
                        alert('Post deleted successfully!');
                    } else {
                        alert('Error deleting post: ' + response.message);
                    }
                },
                error: function() {
                    alert('An error occurred while processing your request.');
                }
            });
        }
    });
});
</script>

</body>
</html>

<?php $conn->close(); ?>
