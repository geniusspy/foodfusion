<?php
session_start();
require_once '../includes/db_connect.php';

$login_error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user) {
        // Check if account is locked
        $now = new DateTime();
        $locked_until = $user['locked_until'] ? new DateTime($user['locked_until']) : null;
        
        if ($locked_until && $now < $locked_until) {
            $login_error = "Account locked. Try again after " . $locked_until->format('H:i:s');
        } elseif (password_verify($password, $user['password_hash'])) {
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
                $login_error = "Too many failed attempts. Account locked for 3 minutes.";
            } else {
                $login_error = "Invalid email or password. Attempts: $new_attempts/3";
            }
        }
    } else {
        $login_error = "Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Login to your FoodFusion account to access exclusive recipes and features.">
    <title>FoodFusion - Login</title>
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
            <li><a href="login.php" class="active">Login</a></li>
            <li><a href="#" id="joinUsBtn">Join Us</a></li>
        </ul>
    </nav>

    <section class="hero">
        <div class="hero-content">
            <h1>Welcome Back</h1>
            <p>Login to access your personalized culinary experience.</p>
        </div>
    </section>

    <div class="container">
        <div class="login-form">
            <form action="login.php" method="POST">
                <input type="email" name="email" placeholder="Email Address" value="<?= htmlspecialchars($email) ?>" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" class="btn">Login</button>
            </form>
            <?php if ($login_error): ?>
                <div class="error-message"><?= htmlspecialchars($login_error) ?></div>
            <?php endif; ?>
            <p>New to FoodFusion? <a href="register.php">Create an account</a></p>
        </div>
    </div>

    <!-- Join Us Modal -->
    <div id="joinModal" class="modal">
        <form action="register.php" method="POST">
            <input type="text" name="first_name" placeholder="First Name" required>
            <input type="text" name="last_name" placeholder="Last Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Create Password" required>
            <button type="submit">Create Account</button>
        </form>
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
