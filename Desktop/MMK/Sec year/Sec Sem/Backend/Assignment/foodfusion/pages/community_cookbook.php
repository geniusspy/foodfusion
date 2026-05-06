<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>FoodFusion - Community Cookbook</title>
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
                <h1>Community Cookbook</h1>
                <p>Share and discover recipes from our amazing community.</p>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="#" class="btn">Add Your Recipe</a>
                <?php else: ?>
                    <a href="../auth/login.php" class="btn">Login to Contribute</a>
                <?php endif; ?>
            </div>
        </section>

        <div class="cookbook-content">
            <h2>Recent Submissions</h2>
            <div class="recipe-grid">
                <div class="recipe-card">
                    <div class="recipe-image">🍛</div>
                    <h3>Grandma's Curry</h3>
                    <p>By: Community Member</p>
                    <p>A family favorite passed down through generations.</p>
                    <a href="#" class="btn">View Recipe</a>
                </div>
                <div class="recipe-card">
                    <div class="recipe-image">🥧</div>
                    <h3>Apple Pie Surprise</h3>
                    <p>By: Baking Enthusiast</p>
                    <p>Twist on the classic apple pie.</p>
                    <a href="#" class="btn">View Recipe</a>
                </div>
                <div class="recipe-card">
                    <div class="recipe-image">🍜</div>
                    <h3>Quick Ramen</h3>
                    <p>By: Student Chef</p>
                    <p>Easy and fast meal for busy days.</p>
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