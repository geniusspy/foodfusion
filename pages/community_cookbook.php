<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Share and discover recipes from our amazing global community of food enthusiasts.">
    <title>FoodFusion - Community Cookbook</title>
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
            <li><a href="about.php">About Us</a></li>
            <li><a href="recipe_collection.php">Recipes</a></li>
            <li><a href="community_cookbook.php" class="active">Community</a></li>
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
            <h1>Community Cookbook</h1>
            <p>Connect with food lovers worldwide. Share your creations, discover hidden gems, and be part of the culinary revolution.</p>
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="#" class="btn">Add Your Recipe</a>
            <?php else: ?>
                <a href="../auth/login.php" class="btn">Login to Contribute</a>
            <?php endif; ?>
        </div>
    </section>

    <div class="container">
        <div class="cookbook-content">
            <h2>Recent Submissions</h2>
            <div class="recipe-grid">
                <div class="recipe-card">
                    <div class="recipe-image">🍛</div>
                    <h3>Grandma&apos;s Secret Curry</h3>
                    <p>By: CulinaryMaster</p>
                    <p>A cherished family recipe passed through generations.</p>
                    <a href="#" class="btn">View Recipe</a>
                </div>
                <div class="recipe-card">
                    <div class="recipe-image">🥧</div>
                    <h3>Apple Pie Reimagined</h3>
                    <p>By: BakingEnthusiast</p>
                    <p>Modern twist on the timeless classic dessert.</p>
                    <a href="#" class="btn">View Recipe</a>
                </div>
                <div class="recipe-card">
                    <div class="recipe-image">🍜</div>
                    <h3>5-Minute Ramen Hack</h3>
                    <p>By: StudentChef</p>
                    <p>Quick gourmet meal for busy lifestyles.</p>
                    <a href="#" class="btn">View Recipe</a>
                </div>
            </div>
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
