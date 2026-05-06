<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>FoodFusion - Home</title>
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

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Welcome to FoodFusion</h1>
            <p>Discover, share, and create amazing recipes with our community.</p>
            <a href="#recipes" class="btn">Explore Recipes</a>
        </div>
    </section>

    <div class="container">
        <!-- Carousel -->
        <div class="carousel">
            <h2>Upcoming Events</h2>
            <p>Upcoming: Pasta Masterclass - April 20 | Baking 101 - April 25</p>
        </div>

        <!-- News Feed -->
        <div class="news-feed">
            <h2>Latest News</h2>
            <div class="news-cards">
                <div class="card">
                    <h3>Featured: 10 Quick Vegan Recipes</h3>
                    <p>Easy and delicious vegan meals for busy days.</p>
                </div>
                <div class="card">
                    <h3>Trending: Air Fryer Meals</h3>
                    <p>Healthy cooking with your air fryer.</p>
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
                    <p>Classic Italian pasta dish.</p>
                </div>
                <div class="recipe-card">
                    <div class="recipe-image">🥗</div>
                    <h3>Quinoa Salad</h3>
                    <p>Healthy and refreshing salad.</p>
                </div>
                <div class="recipe-card">
                    <div class="recipe-image">🍰</div>
                    <h3>Chocolate Cake</h3>
                    <p>Decadent dessert for any occasion.</p>
                </div>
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
</body>
</html>