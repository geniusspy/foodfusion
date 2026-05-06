<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>FoodFusion - Contact</title>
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
                <h1>Contact Us</h1>
                <p>Get in touch with the FoodFusion team.</p>
            </div>
        </section>

        <div class="contact-content">
            <div class="contact-form">
                <h2>Send us a message</h2>
                <form action="#" method="POST">
                    <input type="text" name="name" placeholder="Your Name" required>
                    <input type="email" name="email" placeholder="Your Email" required>
                    <textarea name="message" placeholder="Your Message" rows="5" required></textarea>
                    <button type="submit" class="btn">Send Message</button>
                </form>
            </div>
            <div class="contact-info">
                <h2>Contact Information</h2>
                <p><strong>Email:</strong> info@foodfusion.com</p>
                <p><strong>Phone:</strong> (123) 456-7890</p>
                <p><strong>Address:</strong> 123 Food Street, Culinary City, FC 12345</p>
                <h3>Follow Us</h3>
                <p>
                    <a href="#">Instagram</a> |
                    <a href="#">Facebook</a> |
                    <a href="#">YouTube</a>
                </p>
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