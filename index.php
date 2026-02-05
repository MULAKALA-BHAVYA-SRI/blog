<?php
include 'config/config.php';
session_start();

$query = "SELECT posts.*, users.username, categories.name AS category FROM posts 
          JOIN users ON posts.user_id = users.id 
          JOIN categories ON posts.category_id = categories.id 
          ORDER BY posts.created_at DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Blooming Views</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <?php include('includes/navbar.php'); ?> 
    <div class="container mt-5">
        <h1 class="text-center">Your Gateway to Every Interest</h1>
        <div class="row p-3">
            <?php while ($post = $result->fetch_assoc()): ?>
                <div class="col-6 col-lg-6 col-sm-4">
                    <div class="card">
                        <img class="card-img-top" src="<?= htmlspecialchars($post['image']); ?>" alt="Post Image" width="630px" height="430px">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($post['title']); ?></h5>
                            <p class="card-text"><?= htmlspecialchars(substr($post['content'], 0, 100)); ?>...</p>
                            <p><strong>Author:</strong> <?= htmlspecialchars($post['username']); ?></p>
                            <p><strong>Category:</strong> <?= htmlspecialchars($post['category']); ?></p>
                            <a href="modules/view_post.php?id=<?= $post['id']; ?>" class="btn btn-primary">Read More</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
<?php include('includes/footer.php')?>

</body>
</html>

<?php $conn->close(); ?>