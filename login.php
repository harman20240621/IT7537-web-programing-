
  <?php
session_start();
include "config.php";         // DB credentials
include "checksession.php";   // Session and login/logout functions

// --- Process logout ---
if (isset($_POST['logout'])) {
    logout();
}

// --- Process login ---
if (isset($_POST['login']) && !empty($_POST['login']) && ($_POST['login'] === 'Login')) {
    $DBC = mysqli_connect(DBHOST, DBUSER, DBPASSWORD, DBDATABASE) or die("DB connection failed");

    $error = 0;
    $msg = 'Error: ';

    // Validate username
    if (isset($_POST['username']) && !empty($_POST['username']) && is_string($_POST['username'])) {
        $un = htmlspecialchars(stripslashes(trim($_POST['username'])));
        $username = (strlen($un) > 32) ? substr($un, 0, 32) : $un;
    } else {
        $error++;
        $msg .= 'Invalid username ';
        $username = '';
    }

    // Get password (do not alter)
    $password = trim($_POST['password']);

    if ($error === 0) {
        // Use prepared statement
        $query = "SELECT customerID, password FROM customer WHERE email = ?";
        $stmt = mysqli_prepare($DBC, $query);
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            // Use plain text comparison
            if ($password === $row['password']) {
                mysqli_free_result($result);
                mysqli_close($DBC);
                login($row['customerID'], $username); // from checksession.php
            } else {
                echo "<h6>Login failed: Incorrect password</h6>";
            }
        } else {
            echo "<h6>Login failed: User not found</h6>";
        }

        mysqli_stmt_close($stmt);
        mysqli_close($DBC);
    } else {
        echo "<h6>$msg</h6>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>
    <h1>Login</h1>
    <h2>
        <a href="registercustomer.php">[Create new customer]</a>
        <a href="/bnb">[Return to main page]</a>
    </h2>

    <form method="POST">
        <p>
            <label for="username">Username (email):</label>
            <input type="text" id="username" name="username" maxlength="32" autocomplete="off">
        </p>
        <p>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" maxlength="32" autocomplete="off">
        </p>
        <input type="submit" name="login" value="Login">
        <input type="submit" name="logout" value="Logout">
    </form>
</body>
</html>