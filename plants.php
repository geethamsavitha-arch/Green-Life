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
    <title>Plants - GreenLife</title>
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

    <h1>My Plants 🌿</h1>

    <a href="add_plant.php" class="btn">+ Add Plant</a>

    <div class="plant-grid">

        <?php foreach ($plants as $plant): ?>

            <div class="plant-card">

                <img
                    src="<?php echo htmlspecialchars($plant["image"]); ?>"
                    alt="<?php echo htmlspecialchars($plant["name"]); ?>"
                >

                <h2><?php echo htmlspecialchars($plant["name"]); ?></h2>

                <p>
                    <b>Type:</b>
                    <?php echo htmlspecialchars($plant["type"]); ?>
                </p>

                <p>
                    <b>Water:</b>
                    <?php echo htmlspecialchars($plant["water"]); ?>
                </p>

                <p>
                    <b>Sunlight:</b>
                    <?php echo htmlspecialchars($plant["sunlight"]); ?>
                </p>

                <a href="edit_plant.php?id=<?php echo $plant["id"]; ?>">
                    Edit
                </a>

                |

                <a
                    href="delete_plant.php?id=<?php echo $plant["id"]; ?>"
                    onclick="return confirm('Delete this plant?')"
                >
                    Delete
                </a>

            </div>

        <?php endforeach; ?>

    </div>

</div>

</body>
</html>