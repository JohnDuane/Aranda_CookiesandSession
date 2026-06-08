<?php
session_start();
include 'database.php';

$message = "";

if (isset($_COOKIE['remember_user'])) {
    $remembered = $_COOKIE['remember_user'];
} else {
    $remembered = "";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    echo "<pre>";
    print_r($_POST);
    echo "</pre>";

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            if (isset($_POST['remember'])) {

                setcookie(
                    "remember_user",
                    $username,
                    time() + (86400 * 7),
                    "/"
                );

            }

            header("Location: dashboard.php");
            exit();

        } else {
            $message = "Incorrect password.";
        }

    } else {
        $message = "User not found.";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Login</title>
</head>

<body>

    <h2>Login Form</h2>

    <?php
    if (isset($_GET['success'])) {
        echo "<p style='color:green;'>Signup Successful!</p>";
    }
    ?>

    <p style="color:red;">
                <?php echo $message; ?>
    </p>

    <form method="POST">

        <input type="text" name="username" placeholder="Username" value="<?php echo $remembered; ?>">
        <br><br>

        <input type="password" name="password" placeholder="Password">
        <br><br>

        <label>
            <input type="checkbox" name="remember">
            Remember Me
        </label>

        <br><br>

        <button type="submit">Login</button>

    </form>

    <br>

    <a href="signup.php">Create Account</a>

</body>

</html>