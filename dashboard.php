<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
</head>

<body>

    <h1>Dashboard</h1>

    <h3>
        Welcome,
        <?php echo $_SESSION['username']; ?>
    </h3>

    <hr>

    <h3>Session Data</h3>

    <pre>
<?php
print_r($_SESSION);
?>
</pre>

    <hr>

    <h3>Cookie Data</h3>

    <?php

    if (isset($_COOKIE['remember_user'])) {
        echo "Remembered User: " . $_COOKIE['remember_user'];
    } else {
        echo "No cookie found.";
    }

    ?>

    <hr>

    <h3>GET Method Example</h3>

    <form method="GET">

        <input type="text" name="search" placeholder="Search Customer">

        <button type="submit">
            Search
        </button>

    </form>

    <?php

    if (isset($_GET['search'])) {

        echo "<h4>GET Data:</h4>";

        echo "<pre>";
        print_r($_GET);
        echo "</pre>";

        echo "Searching for: " . htmlspecialchars($_GET['search']);
    }

    ?>

    <br><br>

    <a href="logout.php">Logout</a>

</body>

</html>