<?php
include '../config/config.php';
session_start();

// if (!isset($_SESSION['user_id'])) {
//     header('Location: login.php');
//     exit();
// }

// $user_id = $_SESSION['user_id'];

// Fetch categories for the post form
$categories = $conn->query("SELECT * FROM categories");

// if ($_SERVER['REQUEST_METHOD'] == 'POST') {
//     $title = $_POST['title'];
//     $content = $_POST['content'];
//     $category_id = $_POST['category_id'];
    
//     // Handle image upload
//     $image = '';
//     if (!empty($_FILES['image']['name'])) {
//         $image = 'uploads/' . basename($_FILES['image']['name']);
//         move_uploaded_file($_FILES['image']['tmp_name'], $image);
//     }

//     // Insert post into the database
//     $sql = "INSERT INTO posts (title, content, image, user_id, category_id) VALUES ('$title', '$content', '$image', $user_id, $category_id)";
//     if ($conn->query($sql)) {
//         header('Location: dashboard.php');
//         exit();
//     } else {
//         echo "Error: " . $sql . "<br>" . $conn->error;
//     }
// }

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Escape special characters to prevent SQL syntax errors and injection
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $category_id = $_POST['category_id'];
    
    // Handle image upload
    $image = '';
    if (!empty($_FILES['image']['name'])) {
        $image = 'assets/uploads/' . basename($_FILES['image']['name']);
        $uploadPath = '../' . $image;
        move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath);
        //move_uploaded_file($_FILES['image']['tmp_name'], $image);
    }

    // Insert post into the database with proper escaping
    $sql = "INSERT INTO posts (title, content, image, user_id, category_id) 
            VALUES ('$title', '$content', '$image', $user_id, $category_id)";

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
    <title>Create Post</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <style>
        body { background-color: lavender; }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2>Create a New Post</h2>
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" class="form-control" name="title" required>
            </div>
            <div class="form-group">
                <label for="content">Content</label>
                <textarea class="form-control" name="content" rows="5" required></textarea>
            </div>
            <div class="form-group">
                <label for="image">Image</label>
                <input type="file" class="form-control-file" name="image">
            </div>
            <div class="form-group">
                <label for="category_id">Category</label>
                <select class="form-control" name="category_id" required>
                    <?php while ($category = $categories->fetch_assoc()) : ?>
                        <option value="<?= $category['id']; ?>"><?= $category['name']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Create Post</button>
        </form>
    </div>
</body>
</html>