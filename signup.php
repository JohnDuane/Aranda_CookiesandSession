<?php
include 'database.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    echo "<pre>";
    print_r($_POST);
    echo "</pre>";

    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if (
        empty($fullname) ||
        empty($email) ||
        empty($username) ||
        empty($password) ||
        empty($confirm)
    ) {
        $message = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format.";
    } elseif (strlen($username) < 5) {
        $message = "Username must be at least 5 characters.";
    } elseif ($password != $confirm) {
        $message = "Passwords do not match.";
    } else {

        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users(fullname,email,username,password)
                VALUES('$fullname','$email','$username','$hashed')";

        if ($conn->query($sql)) {
            header("Location: login.php?success=1");
            exit();
        } else {
            $message = "Username already exists.";
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Signup</title>
</head>

<body>

    <h2>Signup Form</h2>

    <p style="color:red;">
        <?php echo $message; ?>
    </p>

    <form method="POST">

        <input type="text" name="fullname" placeholder="Full Name">
        <br><br>

        <input type="text" name="email" placeholder="Email">
        <br><br>

        <input type="text" name="username" placeholder="Username">
        <br><br>

        <input type="password" name="password" placeholder="Password">
        <br><br>

        <input type="password" name="confirm_password" placeholder="Confirm Password">
        <br><br>

        <button type="submit">Signup</button>

    </form>

    <br>

    <a href="login.php">Already have an account?</a>

</body>

</html>