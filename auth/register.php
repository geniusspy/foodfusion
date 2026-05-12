<?php
require_once '../includes/db_connect.php';

$registration_error = '';
$registration_success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    // Password encryption
    $password_hash = password_hash($password, PASSWORD_BCRYPT);
    
    try {
        $stmt = $pdo->prepare("INSERT INTO users (first_name, last_name, email, password_hash) VALUES (?, ?, ?, ?)");
        $stmt->execute([$first_name, $last_name, $email, $password_hash]);
        $registration_success = "Registration successful. <a href='login.php'>Login here</a>";
    } catch(PDOException $e) {
        $registration_error = "Email already registered.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Join FoodFusion and become part of our culinary community.">
    <title>FoodFusion - Register</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/main.js" defer></script>
</head>
<body>
    <nav class="responsive-nav">
        <ul>
            <li><a href="../index.php">Home</a></li>
            <li><a href="../pages/about.php">About Us</a></li>
            <li><a href="../pages/recipe_collection.php">Recipes</a></li>
            <li><a href="../pages/community_cookbook.php">Community</a></li>
            <li><a href="../pages/contact.php">Contact</a></li>
            <li><a href="login.php">Login</a></li>
            <li><a href="register.php" class="active">Join Us</a></li>
        </ul>
    </nav>

    <section class="hero">
        <div class="hero-content">
            <h1>Join FoodFusion</h1>
            <p>Create your account and start your journey into the future of culinary exploration.</p>
        </div>
    </section>

    <div class="container">
        <div class="login-form">
            <?php if ($registration_success): ?>
                <div class="success-message"><?= $registration_success ?></div>
            <?php else: ?>
                <form action="register.php" method="POST">
                    <input type="text" name="first_name" placeholder="First Name" required>
                    <input type="text" name="last_name" placeholder="Last Name" required>
                    <input type="email" name="email" placeholder="Email Address" required>
                    <input type="password" name="password" placeholder="Create Password" required>
                    <button type="submit" class="btn">Create Account</button>
                </form>
                <?php if ($registration_error): ?>
                    <div class="error-message"><?= $registration_error ?></div>
                <?php endif; ?>
                <p>Already have an account? <a href="login.php">Login here</a></p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Cookie Consent -->
    <div id="cookieConsent" class="cookie-banner">
        We use cookies to enhance your experience.
        <button id="acceptCookies">Accept</button>
        <a href="../privacy.php">Privacy Policy</a>
    </div>

    <!-- Footer -->
    <footer>
        <a href="#">Instagram</a>
        <a href="#">Facebook</a>
        <a href="#">YouTube</a>
        <a href="#">Twitter</a>
        <p>&copy; 2024 FoodFusion. All rights reserved. <a href="../privacy.php">Privacy Policy</a></p>
    </footer>
</body>
</html>
