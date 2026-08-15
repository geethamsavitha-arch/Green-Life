<?php

session_start();

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}

$file = "data/plants.json";

$plants = json_decode(file_get_contents($file), true);

$id = $_GET["id"] ?? "";

$plantIndex = -1;

foreach ($plants as $index => $plant) {

    if ($plant["id"] == $id) {
        $plantIndex = $index;
        break;
    }
}

if ($plantIndex == -1) {
    die("Plant not found.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $plants[$plantIndex]["name"] = trim($_POST["name"]);
    $plants[$plantIndex]["type"] = trim($_POST["type"]);
    $plants[$plantIndex]["water"] = trim($_POST["water"]);
    $plants[$plantIndex]["sunlight"] = trim($_POST["sunlight"]);

    file_put_contents(
        $file,
        json_encode($plants, JSON_PRETTY_PRINT)
    );

    header("Location: plants.php");
    exit();
}

$plant = $plants[$plantIndex];

?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Plant</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="form-container">

    <h2>✏️ Edit Plant</h2>

    <form method="POST">

        <input
            type="text"
            name="name"
            value="<?php echo htmlspecialchars($plant["name"]); ?>"
            required
        >

        <input
            type="text"
            name="type"
            value="<?php echo htmlspecialchars($plant["type"]); ?>"
            required
        >

        <input
            type="text"
            name="water"
            value="<?php echo htmlspecialchars($plant["water"]); ?>"
            required
        >

        <input
            type="text"
            name="sunlight"
            value="<?php echo htmlspecialchars($plant["sunlight"]); ?>"
            required
        >

        <button type="submit">Update Plant</button>

    </form>

    <a href="plants.php">Back</a>

</div>

</body>
</html>