<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="FoodFusion - Discover, share, and create amazing recipes with our futuristic culinary community.">
    <title>FoodFusion - Home</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/main.js" defer></script>
</head>
<body>
    <nav class="responsive-nav">
        <ul>
            <li><a href="index.php" class="active">Home</a></li>
            <li><a href="pages/about.php">About Us</a></li>
            <li><a href="pages/recipe_collection.php">Recipes</a></li>
            <li><a href="pages/community_cookbook.php">Community</a></li>
            <li><a href="pages/contact.php">Contact</a></li>
            <?php if(isset($_SESSION['user_id'])): ?>
                <li><a href="logout.php">Logout (<?= htmlspecialchars($_SESSION['user_name']) ?>)</a></li>
            <?php else: ?>
                <li><a href="auth/login.php">Login</a></li>
                <li><a href="#" id="joinUsBtn">Join Us</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Welcome to FoodFusion</h1>
            <p>Experience the future of culinary exploration. Discover, share, and create extraordinary recipes with our global community.</p>
            <a href="#recipes" class="btn">Explore Recipes</a>
        </div>
    </section>

    <div class="container">
        <!-- Carousel / Events -->
        <div class="carousel">
            <h2>Upcoming Events</h2>
            <p>Pasta Masterclass - April 20 | Baking 101 - April 25 | Fusion Cooking Workshop - May 2</p>
        </div>

        <!-- News Feed -->
        <div class="news-feed">
            <h2>Latest News</h2>
            <div class="news-cards">
                <div class="card">
                    <h3>Featured: 10 Quick Vegan Recipes</h3>
                    <p>Easy and delicious plant-based meals for busy days. Revolutionize your kitchen with these innovative recipes.</p>
                </div>
                <div class="card">
                    <h3>Trending: Air Fryer Innovations</h3>
                    <p>Discover the latest air fryer techniques for healthy, crispy perfection without the guilt.</p>
                </div>
            </div>
        </div>

        <!-- Featured Recipes -->
        <section id="recipes" class="featured-recipes">
            <h2>Featured Recipes</h2>
            <div class="recipe-grid">
                <div class="recipe-card">
                    <div class="recipe-image">🍝</div>
                    <h3>Spaghetti Carbonara</h3>
                    <p>Classic Italian pasta with a modern twist.</p>
                </div>
                <div class="recipe-card">
                    <div class="recipe-image">🥗</div>
                    <h3>Quinoa Power Bowl</h3>
                    <p>Nutrient-packed superfood salad.</p>
                </div>
                <div class="recipe-card">
                    <div class="recipe-image">🍰</div>
                    <h3>Chocolate Lava Cake</h3>
                    <p>Decadent dessert with molten center.</p>
                </div>
            </div>
        </section>
    </div>

    <!-- Join Us Modal -->
    <div id="joinModal" class="modal">
        <form action="auth/register.php" method="POST">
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
        <a href="privacy.php">Privacy Policy</a>
    </div>

    <!-- Footer -->
    <footer>
        <a href="#">Instagram</a>
        <a href="#">Facebook</a>
        <a href="#">YouTube</a>
        <a href="#">Twitter</a>
        <p>&copy; 2024 FoodFusion. All rights reserved. <a href="privacy.php">Privacy Policy</a></p>
    </footer>
</body>
</html>
