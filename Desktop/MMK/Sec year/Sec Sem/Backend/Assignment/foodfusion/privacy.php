<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>FoodFusion - Privacy Policy</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/main.js" defer></script>
</head>
<body>
    <nav class="responsive-nav">
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="pages/about.php">About Us</a></li>
            <li><a href="pages/recipe_collection.php">Recipes</a></li>
            <li><a href="pages/community_cookbook.php">Community Cookbook</a></li>
            <li><a href="pages/contact.php">Contact</a></li>
            <?php if(isset($_SESSION['user_id'])): ?>
                <li><a href="logout.php">Logout (<?= $_SESSION['user_name'] ?>)</a></li>
            <?php else: ?>
                <li><a href="auth/login.php">Login</a></li>
                <li><a href="#" id="joinUsBtn">Join Us</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <div class="container">
        <section class="hero">
            <div class="hero-content">
                <h1>Privacy Policy</h1>
                <p>How we protect your information.</p>
            </div>
        </section>

        <div class="privacy-content">
            <h2>Information We Collect</h2>
            <p>We collect information you provide directly to us, such as when you create an account or contact us.</p>

            <h2>How We Use Your Information</h2>
            <p>We use the information to provide, maintain, and improve our services.</p>

            <h2>Information Sharing</h2>
            <p>We do not sell, trade, or otherwise transfer your personal information to third parties.</p>

            <h2>Data Security</h2>
            <p>We implement appropriate security measures to protect your personal information.</p>

            <h2>Contact Us</h2>
            <p>If you have questions about this Privacy Policy, please contact us.</p>
        </div>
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
</body>
</html>