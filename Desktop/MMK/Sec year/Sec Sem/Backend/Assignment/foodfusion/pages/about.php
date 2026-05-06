<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>FoodFusion - About Us</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/main.js" defer></script>
</head>
<body>
    <nav class="responsive-nav">
        <ul>
            <li><a href="../index.php">Home</a></li>
            <li><a href="about.php">About Us</a></li>
            <li><a href="recipe_collection.php">Recipes</a></li>
            <li><a href="community_cookbook.php">Community Cookbook</a></li>
            <li><a href="contact.php">Contact</a></li>
            <?php if(isset($_SESSION['user_id'])): ?>
                <li><a href="../logout.php">Logout (<?= $_SESSION['user_name'] ?>)</a></li>
            <?php else: ?>
                <li><a href="../auth/login.php">Login</a></li>
                <li><a href="#" id="joinUsBtn">Join Us</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <div class="container">
        <section class="hero">
            <div class="hero-content">
                <h1>About FoodFusion</h1>
                <p>Bringing food lovers together through recipes, community, and creativity.</p>
            </div>
        </section>

        <div class="about-content">
            <h2>Our Story</h2>
            <p>FoodFusion was born from a passion for cooking and sharing. We believe that food is more than just sustenance—it's a way to connect, create, and celebrate.</p>

            <h2>Our Mission</h2>
            <p>To provide a platform where home cooks, chefs, and food enthusiasts can discover new recipes, share their creations, and build a vibrant community.</p>

            <h2>What We Offer</h2>
            <ul>
                <li>Extensive recipe collection</li>
                <li>Community-driven cookbook</li>
                <li>Cooking classes and events</li>
                <li>Tips and tricks from experts</li>
            </ul>
        </div>
    </div>

    <!-- Join Us Popup Form -->
    <div id="joinModal" class="modal">
        <form action="../auth/register.php" method="POST">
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