<?php
session_start();
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>FoodFusion - Logged Out</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <meta http-equiv="refresh" content="3;url=index.php">
</head>
<body>
    <nav class="responsive-nav">
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="pages/about.php">About Us</a></li>
            <li><a href="pages/recipe_collection.php">Recipes</a></li>
            <li><a href="pages/community_cookbook.php">Community Cookbook</a></li>
            <li><a href="pages/contact.php">Contact</a></li>
            <li><a href="auth/login.php">Login</a></li>
            <li><a href="#" id="joinUsBtn">Join Us</a></li>
        </ul>
    </nav>

    <div class="container">
        <section class="hero">
            <div class="hero-content">
                <h1>You have been logged out</h1>
                <p>Thank you for using FoodFusion. Redirecting to home page...</p>
            </div>
        </section>
    </div>

    <!-- Join Us Popup Form -->
    <div id="joinModal" class="modal">
        <form action="auth/register.php" method="POST">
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
        <a href="privacy.php">Privacy Policy</a>
    </div>

    <!-- Social Links -->
    <footer>
        <a href="#">Instagram</a> | <a href="#">Facebook</a> | <a href="#">YouTube</a>
        <p><a href="privacy.php">Privacy Policy</a></p>
    </footer>
    <script src="assets/js/main.js" defer></script>
</body>
</html>