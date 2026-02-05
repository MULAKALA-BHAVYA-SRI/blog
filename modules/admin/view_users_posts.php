<?php
// view_users_posts.php
include '../../config/config.php';
session_start();

// Ensure the user is an admin
if ($_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

// Fetch all users with their posts
// $query = "SELECT users.username, posts.* FROM users 
//           LEFT JOIN posts ON users.id = posts.user_id 
//           ORDER BY users.username, posts.created_at DESC";
$query = "SELECT users.username, posts.* FROM users 
          LEFT JOIN posts ON users.id = posts.user_id 
          WHERE users.role = 'user' 
          ORDER BY users.username, posts.created_at DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>View Users and Posts</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
</head>
<body>

<?php include ('admin_navbar.php'); ?>
<div class="container mt-5">
    <h2>Users and Their Posts</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Username</th>
                <th>Post ID</th>
                <th>Title</th>
                <th>Content</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['username']); ?></td>
                <td><?= $row['id'] ? $row['id'] : 'No Post'; ?></td>
                <td><?= $row['title'] ? htmlspecialchars($row['title']) : 'N/A'; ?></td>
                <td><?= $row['content'] ? htmlspecialchars(substr($row['content'], 0, 100)) . '...' : 'N/A'; ?></td>
                <td><?= $row['created_at'] ? $row['created_at'] : 'N/A'; ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>