<?php

session_start();

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $file = "data/plants.json";

    $plants = [];

    if (file_exists($file)) {
        $plants = json_decode(file_get_contents($file), true);
    }

    $newPlant = [

        "id" => "P" . str_pad(count($plants) + 1, 3, "0", STR_PAD_LEFT),

        "name" => trim($_POST["name"]),

        "type" => trim($_POST["type"]),

        "water" => trim($_POST["water"]),

        "sunlight" => trim($_POST["sunlight"]),

        "image" => "images/plant1.jpg"
    ];

    $plants[] = $newPlant;

    file_put_contents(
        $file,
        json_encode($plants, JSON_PRETTY_PRINT)
    );

    header("Location: plants.php");
    exit();
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Add Plant</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="form-container">

    <h2>🌱 Add New Plant</h2>

    <form method="POST">

        <input
            type="text"
            name="name"
            placeholder="plantName"
            required
        >

        <input
            type="text"
            name="type"
            placeholder="plantType"
            required
        >

        <input
            type="text"
            name="water"
            placeholder="Watering Information"
            required
        >

        <input
            type="text"
            name="sunlight"
            placeholder="Sunlight Information"
            required
        >

        <button type="submit">Add Plant</button>

    </form>

    <a href="plants.php">Back to Plants</a>

</div>

</body>
</html>