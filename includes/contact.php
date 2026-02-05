<?php
include '../config/config.php'; 
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);
    
    
    if (empty($name) || empty($email) || empty($message)) {
        $error = "All fields are required.";
    } else {
        
        $stmt = $conn->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $message);

        
        if ($stmt->execute()) {
            $success = "Your message has been sent successfully!";
        } else {
            $error = "There was an error submitting your message. Please try again.";
        }

        $stmt->close(); 
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <style>
        body { background-color: lavender; }
        .container { margin-top: 50px; }
        .contact-form { background: white; padding: 20px; border-radius: 8px; }
    </style>
</head>
<body>
    
    <div class="container mt-5">
        <div class="contact-form">
            <h1>Contact Us</h1>
            <p>If you have any questions, feel free to reach out to us. We'd love to hear from you!</p>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
            <?php elseif (isset($success)): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <form method="POST" action="includes/contact.php">
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" name="name" id="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea name="message" id="message" class="form-control" rows="5" required></textarea>
                </div>
                <div class="form-group text-center">
                    <button type="submit" class="btn btn-primary btn-block">Send Message</button>
                </div>
            </form>
        </div>
    </div>
    <?php include ('../includes/footer.php'); ?>
</body>

</html>
