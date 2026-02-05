<?php
include '../config/config.php';
session_start();

// Redirect to login if user is not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Check if user role is set in the session
if (!isset($_SESSION['role'])) {
    die('Error: Undefined role in session.');
}

$post_id = $_GET['id'];
$user_id = $_SESSION['user_id'];
$role = $_SESSION['role']; // Now properly set

// Fetch the post details based on user role (admin can edit all posts, users only their own)
$sql = ($role === 'admin') ? "SELECT * FROM posts WHERE id=$post_id" : "SELECT * FROM posts WHERE id=$post_id AND user_id=$user_id";
$post = $conn->query($sql)->fetch_assoc();

// Fetch categories for the post form
$categories = $conn->query("SELECT * FROM categories");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Escape special characters to avoid SQL syntax errors
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $category_id = $_POST['category_id'];

    // Handle image upload (keep existing image if no new one is uploaded)
    $image = $post['image']; 
    if (!empty($_FILES['image']['name'])) {
        $image = 'assets/uploads/' . basename($_FILES['image']['name']);
        $uploadPath = '../' . $image;
        move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath);
        //move_uploaded_file($_FILES['image']['tmp_name'], $image);
    }

    // Update post in the database
    $sql = "UPDATE posts SET title='$title', content='$content', image='$image', category_id=$category_id WHERE id=$post_id AND user_id=$user_id";
    
    if ($conn->query($sql)) {
        header('Location: user/user_dashboard.php');
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Post</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <style>
        body { background-color: lavender; }
    </style>
</head>
<body>
<div class="container mt-5">
    <h2>Update Post</h2>
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" class="form-control" name="title" value="<?= $post['title']; ?>" required>
        </div>
        <div class="form-group">
            <label for="content">Content</label>
            <textarea class="form-control" name="content" rows="5" required><?= $post['content']; ?></textarea>
        </div>
        <div class="form-group">
            <label for="image">Image</label>
            <input type="file" class="form-control-file" name="image">
            <?php if ($post['image']) : ?>
                <img src="<?= $post['image']; ?>" alt="Current Image" class="img-fluid mt-2">
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label for="category_id">Category</label>
            <select class="form-control" name="category_id" required>
                <?php while ($category = $categories->fetch_assoc()) : ?>
                    <option value="<?= $category['id']; ?>" <?= ($post['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                        <?= $category['name']; ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Update Post</button>
    </form>
</div>
</body>
</html>
