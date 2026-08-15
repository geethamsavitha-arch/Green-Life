<?php

session_start();

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}

$file = "data/plants.json";

$plants = json_decode(file_get_contents($file), true);

$id = $_GET["id"] ?? "";

$newPlants = [];

foreach ($plants as $plant) {

    if ($plant["id"] != $id) {
        $newPlants[] = $plant;
    }
}

file_put_contents(
    $file,
    json_encode($newPlants, JSON_PRETTY_PRINT)
);

header("Location: plants.php");
exit();

?>