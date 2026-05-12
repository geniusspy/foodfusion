<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Learn about FoodFusion - Our mission, story, and the team behind the future of culinary exploration.">
    <title>FoodFusion - About Us</title>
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
            <li><a href="about.php" class="active">About Us</a></li>
            <li><a href="recipe_collection.php">Recipes</a></li>
            <li><a href="community_cookbook.php">Community</a></li>
            <li><a href="contact.php">Contact</a></li>
            <?php if(isset($_SESSION['user_id'])): ?>
                <li><a href="../logout.php">Logout (<?= htmlspecialchars($_SESSION['user_name']) ?>)</a></li>
            <?php else: ?>
                <li><a href="../auth/login.php">Login</a></li>
                <li><a href="#" id="joinUsBtn">Join Us</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <section class="hero">
        <div class="hero-content">
            <h1>About FoodFusion</h1>
            <p>Pioneering the future of culinary innovation through community, creativity, and cutting-edge technology.</p>
        </div>
    </section>

    <div class="container">
        <div class="about-content">
            <h2>Our Story</h2>
            <p>FoodFusion was born from a revolutionary vision: to transform how people discover, share, and create recipes. We believe that food is more than sustenance—it is an art form, a bridge between cultures, and a catalyst for human connection in the digital age.</p>

            <h2>Our Mission</h2>
            <p>To build the most innovative platform where home cooks, professional chefs, and food enthusiasts can collaborate, learn, and push the boundaries of culinary creativity. We are designing the future of food, one recipe at a time.</p>

            <h2>What We Offer</h2>
            <ul>
                <li>AI-Powered Recipe Discovery Engine</li>
                <li>Global Community-Driven Cookbook</li>
                <li>Interactive Virtual Cooking Classes</li>
                <li>Expert Tips & Molecular Gastronomy Guides</li>
                <li>Smart Kitchen Integration Tools</li>
                <li>Personalized Nutrition Analytics</li>
            </ul>
        </div>
    </div>

    <!-- Join Us Modal -->
    <div id="joinModal" class="modal">
        <form action="../auth/register.php" method="POST">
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
