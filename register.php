<?php

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    if ($name == "" || $username == "" || $password == "") {

        $message = "Please fill all fields.";

    } else {

        $file = "data/users.json";

        if (!file_exists($file)) {
            file_put_contents($file, "[]");
        }

        $users = json_decode(file_get_contents($file), true);

        foreach ($users as $user) {

            if ($user["username"] == $username) {
                $message = "Username already exists.";
                break;
            }
        }

        if ($message == "") {

            $newUser = [
                "id" => "U" . str_pad(count($users) + 1, 3, "0", STR_PAD_LEFT),
                "name" => $name,
                "username" => $username,
                "password" => password_hash($password, PASSWORD_DEFAULT)
            ];

            $users[] = $newUser;

            file_put_contents(
                $file,
                json_encode($users, JSON_PRETTY_PRINT)
            );

            // Directly go to login page
            header("Location: login.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Register - GreenLife</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="form-container">

    <h2>🌱 GreenLife Registration</h2>

    <?php if ($message != ""): ?>

        <p class="message">
            <?php echo $message; ?>
        </p>

    <?php endif; ?>

    <form method="POST">

        <input
            type="text"
            name="name"
            placeholder="Enter Name"
            required
        >

        <input
            type="text"
            name="username"
            placeholder="Enter Username"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="Enter Password"
            required
        >

        <button type="submit">Register</button>

    </form>

    <p>Already have an account?</p>

    <a href="login.php">Login</a>

</div>

</body>

</html>