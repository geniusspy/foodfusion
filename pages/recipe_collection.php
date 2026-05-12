<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Explore our curated collection of innovative recipes from around the world.">
    <title>FoodFusion - Recipes</title>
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
            <li><a href="recipe_collection.php" class="active">Recipes</a></li>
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
            <h1>Recipe Collection</h1>
            <p>Explore our curated selection of extraordinary recipes, crafted for the modern kitchen.</p>
        </div>
    </section>

    <div class="container">
        <div class="recipe-content">
            <h2>Popular Recipes</h2>
            <div class="recipe-grid">
                <div class="recipe-card">
                    <div class="recipe-image">🍝</div>
                    <h3>Spaghetti Carbonara</h3>
                    <p>Classic Italian pasta with eggs, cheese, and pancetta.</p>
                    <a href="#" class="btn">View Recipe</a>
                </div>
                <div class="recipe-card">
                    <div class="recipe-image">🥗</div>
                    <h3>Quinoa Power Bowl</h3>
                    <p>Nutrient-dense salad with quinoa and fresh vegetables.</p>
                    <a href="#" class="btn">View Recipe</a>
                </div>
                <div class="recipe-card">
                    <div class="recipe-image">🍰</div>
                    <h3>Chocolate Lava Cake</h3>
                    <p>Decadent dessert with molten chocolate center.</p>
                    <a href="#" class="btn">View Recipe</a>
                </div>
                <div class="recipe-card">
                    <div class="recipe-image">🍲</div>
                    <h3>Fusion Ramen</h3>
                    <p>Japanese-inspired noodle soup with modern twists.</p>
                    <a href="#" class="btn">View Recipe</a>
                </div>
                <div class="recipe-card">
                    <div class="recipe-image">🍕</div>
                    <h3>Truffle Pizza</h3>
                    <p>Artisan pizza with truffle oil and wild mushrooms.</p>
                    <a href="#" class="btn">View Recipe</a>
                </div>
                <div class="recipe-card">
                    <div class="recipe-image">🥑</div>
                    <h3>Avocado Toast Deluxe</h3>
                    <p>Elevated breakfast with poached egg and microgreens.</p>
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
