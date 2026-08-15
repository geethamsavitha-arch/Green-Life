<?php

session_start();

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    $file = "data/users.json";

    if (file_exists($file)) {

        $users = json_decode(file_get_contents($file), true);

        foreach ($users as $user) {

            if (
                $user["username"] == $username &&
                password_verify($password, $user["password"])
            ) {

                $_SESSION["username"] = $user["username"];
                $_SESSION["name"] = $user["name"];

                header("Location: dashboard.php");
                exit();
            }
        }
    }

    $message = "Invalid username or password.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - GreenLife</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="form-container">

    <h2>🌱 GreenLife Login</h2>

    <?php if ($message != ""): ?>
        <p class="message"><?php echo $message; ?></p>
    <?php endif; ?>

    <form method="POST">

        <input type="text" name="username" placeholder="Username">

        <input type="password" name="password" placeholder="Password">

        <button type="submit">Login</button>

    </form>

    <p>Don't have an account?</p>
    <a href="register.php">Register</a>

</div>
     
</body>
</html>