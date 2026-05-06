<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>FoodFusion - Recipes</title>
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
                <h1>Recipe Collection</h1>
                <p>Explore our curated collection of delicious recipes.</p>
            </div>
        </section>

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
                    <h3>Quinoa Salad</h3>
                    <p>Healthy salad with quinoa, vegetables, and lemon dressing.</p>
                    <a href="#" class="btn">View Recipe</a>
                </div>
                <div class="recipe-card">
                    <div class="recipe-image">🍰</div>
                    <h3>Chocolate Cake</h3>
                    <p>Rich and moist chocolate cake perfect for any occasion.</p>
                    <a href="#" class="btn">View Recipe</a>
                </div>
                <div class="recipe-card">
                    <div class="recipe-image">🍲</div>
                    <h3>Vegetable Soup</h3>
                    <p>Comforting soup with seasonal vegetables.</p>
                    <a href="#" class="btn">View Recipe</a>
                </div>
                <div class="recipe-card">
                    <div class="recipe-image">🍕</div>
                    <h3>Margherita Pizza</h3>
                    <p>Simple and delicious pizza with tomato, mozzarella, and basil.</p>
                    <a href="#" class="btn">View Recipe</a>
                </div>
                <div class="recipe-card">
                    <div class="recipe-image">🥑</div>
                    <h3>Avocado Toast</h3>
                    <p>Quick breakfast with avocado on toasted bread.</p>
                    <a href="#" class="btn">View Recipe</a>
                </div>
            </div>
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