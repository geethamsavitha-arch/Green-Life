<?php

session_start();

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Plant Care - GreenLife</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<nav>

    <h2>🌱 GreenLife</h2>

    <a href="dashboard.php">Home</a>
    <a href="plants.php">Plants</a>
    <a href="care.php">Plant Care</a>
    <a href="logout.php">Logout</a>

</nav>

<div class="container">

    <h1>🌿 Plant Care Tips</h1>

    <div class="care-box">

        <h2>💧 Watering</h2>
        <p>
            Water plants according to their type and soil condition.
            Avoid giving too much water.
        </p>

    </div>

    <div class="care-box">

        <h2>☀️ Sunlight</h2>
        <p>
            Give plants the appropriate amount of sunlight.
            Indoor plants generally need indirect light.
        </p>

    </div>

    <div class="care-box">

        <h2>🌱 Soil</h2>
        <p>
            Use suitable soil and make sure the plant pot has
            proper drainage.
        </p>

    </div>

    <div class="care-box">

        <h2>✂️ Pruning</h2>
        <p>
            Remove dry or damaged leaves regularly to keep plants healthy.
        </p>

    </div>

</div>

</body>
</html>