<?php

session_start();

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}

$file = "data/plants.json";

$plants = [];

if (file_exists($file)) {
    $plants = json_decode(file_get_contents($file), true);
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Dashboard - GreenLife</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>


<!-- =========================
     NAVIGATION
========================= -->

<nav>

    <h2>🌱 GreenLife</h2>

    <a href="dashboard.php">Home</a>

    <a href="plants.php">Plants</a>

    <a href="care.php">Plant Care</a>

    <a href="logout.php">Logout</a>

</nav>


<!-- =========================
     MAIN CONTAINER
========================= -->

<div class="container">


    <!-- =========================
         BANNER
    ========================= -->

    <div class="banner">

        <img
            src="images/banner.jpg"
            alt="GreenLife Plants Banner"
        >

    </div>


    <!-- =========================
         WELCOME
    ========================= -->

    <h1>
        Welcome,
        <?php echo htmlspecialchars($_SESSION["name"]); ?>!
    </h1>


    <!-- =========================
         DASHBOARD CARDS
    ========================= -->

    <div class="cards">


        <div class="card">

            <h3>🌱 Total Plants</h3>

            <p>
                <?php echo count($plants); ?>
            </p>

        </div>


        <div class="card">

            <h3>🌿 Plant Management</h3>

            <p>
                Add, edit and delete plants.
            </p>

        </div>


        <div class="card">

            <h3>💧 Plant Care</h3>

            <p>
                Check watering and sunlight information.
            </p>

        </div>


    </div>


    <!-- =========================
         BUTTONS
    ========================= -->

    <a href="add_plant.php" class="btn">
        + Add Plant
    </a>

    <a href="plants.php" class="btn">
        View Plants
    </a>


</div>


<!-- =========================
     PLANT CATEGORIES
========================= -->

<section class="categories">

    <h2>🌿 Explore Plant Categories</h2>

    <p class="category-subtitle">
        Discover different types of plants and learn how to care for them.
    </p>


    <div class="category-container">


        <!-- Indoor Plants -->

        <div class="category-card">

            <div class="category-icon">
                🌿
            </div>

            <h3>Indoor Plants</h3>

            <p>
                Beautiful plants that grow well inside your home.
            </p>

            <a href="plants.php">
                Explore Plants
            </a>

        </div>


        <!-- Flower Plants -->

        <div class="category-card">

            <div class="category-icon">
                🌹
            </div>

            <h3>Flower Plants</h3>

            <p>
                Colorful flowering plants that make your garden beautiful.
            </p>

            <a href="plants.php">
                Explore Plants
            </a>

        </div>


        <!-- Succulents -->

        <div class="category-card">

            <div class="category-icon">
                🌵
            </div>

            <h3>Succulents</h3>

            <p>
                Low-maintenance plants that need less water.
            </p>

            <a href="plants.php">
                Explore Plants
            </a>

        </div>


        <!-- Medicinal Plants -->

        <div class="category-card">

            <div class="category-icon">
                🌱
            </div>

            <h3>Medicinal Plants</h3>

            <p>
                Plants commonly grown for traditional purposes.
            </p>

            <a href="plants.php">
                Explore Plants
            </a>

        </div>


        <!-- Outdoor Plants -->

        <div class="category-card">

            <div class="category-icon">
                🌳
            </div>

            <h3>Outdoor Plants</h3>

            <p>
                Plants suitable for gardens and outdoor spaces.
            </p>

            <a href="plants.php">
                Explore Plants
            </a>

        </div>


    </div>

</section>


<!-- =========================
     FOOTER
========================= -->

<footer class="footer">

    <div class="footer-container">

        <div class="footer-section">

            <h2>🌱 GreenLife</h2>

            <p>
                Plant Care Management System
            </p>

            <p>
                Take Care of Your Plants,
                Grow a Greener Life.
            </p>

        </div>


        <div class="footer-section">

            <h3>Quick Links</h3>

            <a href="dashboard.php">Home</a>

            <a href="plants.php">Plants</a>

            <a href="care.php">Plant Care</a>

            <a href="logout.php">Logout</a>

        </div>


        <div class="footer-section">

            <h3>Plant Care</h3>

            <p>💧 Watering</p>

            <p>☀️ Sunlight</p>

            <p>🌱 Healthy Soil</p>

            <p>✂️ Pruning</p>

        </div>


        <div class="footer-section">

            <h3>Contact</h3>

            <p>📧 greenlife@example.com</p>

            <p>📞 +91 98765 43210</p>

            <p>📍 India</p>

        </div>

    </div>


    <div class="footer-bottom">

        <p>
            © 2026 GreenLife | Plant Care Management System
        </p>

    </div>

</footer>


<script src="js/script.js"></script>

</body>

</html>