<?php
include '../config/config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $post_id = $_POST['post_id'];

    // Ensure the user is logged in
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
        echo "Unauthorized";
        exit();
    }

    // Delete the post from the database
    $delete_query = "DELETE FROM posts WHERE id = ?";
    $stmt = $conn->prepare($delete_query);
    $stmt->bind_param('i', $post_id);

    if ($stmt->execute()) {
        echo "Post deleted successfully";
    } else {
        echo "Failed to delete post";
    }
    $stmt->close();
    $conn->close();
    exit();
}
?>
