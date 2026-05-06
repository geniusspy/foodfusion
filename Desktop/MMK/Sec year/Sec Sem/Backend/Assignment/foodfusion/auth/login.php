<?php
session_start();
require_once '../includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user) {
        // Check if account is locked (5 marks)
        $now = new DateTime();
        $locked_until = $user['locked_until'] ? new DateTime($user['locked_until']) : null;
        
        if ($locked_until && $now < $locked_until) {
            die("Account locked. Try again after " . $locked_until->format('H:i:s'));
        }
        
        if (password_verify($password, $user['password_hash'])) {
            // Reset failed attempts on successful login
            $pdo->prepare("UPDATE users SET failed_attempts = 0, locked_until = NULL WHERE user_id = ?")->execute([$user['user_id']]);
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['user_name'] = $user['first_name'];
            header("Location: ../index.php");
            exit();
        } else {
            // Increment failed attempts
            $new_attempts = $user['failed_attempts'] + 1;
            $update = $pdo->prepare("UPDATE users SET failed_attempts = ? WHERE user_id = ?");
            $update->execute([$new_attempts, $user['user_id']]);
            
            if ($new_attempts >= 3) {
                $lock_time = new DateTime('+3 minutes');
                $pdo->prepare("UPDATE users SET locked_until = ? WHERE user_id = ?")->execute([$lock_time->format('Y-m-d H:i:s'), $user['user_id']]);
                die("Too many failed attempts. Account locked for 3 minutes.");
            }
            echo "Invalid password. Attempts: $new_attempts/3";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>FoodFusion - Login</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/main.js" defer></script>
</head>
<body>
    <nav class="responsive-nav">
        <ul>
            <li><a href="../index.php">Home</a></li>
            <li><a href="../pages/about.php">About Us</a></li>
            <li><a href="../pages/recipe_collection.php">Recipes</a></li>
            <li><a href="../pages/community_cookbook.php">Community Cookbook</a></li>
            <li><a href="../pages/contact.php">Contact</a></li>
            <li><a href="login.php">Login</a></li>
            <li><a href="#" id="joinUsBtn">Join Us</a></li>
        </ul>
    </nav>

    <div class="container">
        <section class="hero">
            <div class="hero-content">
                <h1>Login to FoodFusion</h1>
                <p>Welcome back! Please log in to your account.</p>
            </div>
        </section>

        <div class="login-form">
            <form action="login.php" method="POST">
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" class="btn">Login</button>
            </form>
            <p>Don't have an account? <a href="register.php">Register here</a></p>
        </div>
    </div>

    <!-- Join Us Popup Form -->
    <div id="joinModal" class="modal">
        <form action="register.php" method="POST">
            <input type="text" name="first_name" placeholder="First Name" required>
            <input type="text" name="last_name" placeholder="Last Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Sign Up</button>
        </form>
    </div>

    <!-- Cookie Consent -->
    <div id="cookieConsent" class="cookie-banner">
        We use cookies. <button id="acceptCookies">Accept</button>
        <a href="../privacy.php">Privacy Policy</a>
    </div>

    <!-- Social Links -->
    <footer>
        <a href="#">Instagram</a> | <a href="#">Facebook</a> | <a href="#">YouTube</a>
        <p><a href="../privacy.php">Privacy Policy</a></p>
    </footer>
</body>
</html>