<?php
// manage_users.php
include '../../config/config.php';
session_start();

// Ensure the user is an admin
if ($_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

// Fetch users from the database
$query = "SELECT id, username, email, role FROM users where role = 'user'";
$result = $conn->query($query);

if (isset($_POST['delete_user'])) {
    $user_id = $_POST['user_id'];
    // Delete user and all their posts
    $conn->query("DELETE FROM posts WHERE user_id = $user_id");
    $conn->query("DELETE FROM users WHERE id = $user_id");
    header('Location: admin_dashboard.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Users</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
</head>
<body>

<?php include ('admin_navbar.php'); ?>
<div class="container mt-5">
    <h2>Manage Users</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>User ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($user = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $user['id']; ?></td>
                <td><?= htmlspecialchars($user['username']); ?></td>
                <td><?= htmlspecialchars($user['email']); ?></td>
                <td><?= htmlspecialchars($user['role']); ?></td>
                <td>
                    <form method="post" style="display: inline;">
                        <input type="hidden" name="user_id" value="<?= $user['id']; ?>">
                        <button type="submit" name="delete_user" class="btn btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>


</body>
</html>
