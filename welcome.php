<?php include('header.php'); ?>
<?php
session_start();
require_once __DIR__ . "/db.php";   
// Checks if user has already logged in
if (isset($_SESSION['username'])) {
    header("Location: index.php"); // Redirect to the index page
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Sanitize and capture user input
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);

    // Query to check if user exists in the database
    $sql = "SELECT * FROM Users WHERE Username='$user' AND Password='$pass'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Start a session if user exists
        $_SESSION['username'] = $user;
        header("Location: index.php"); // Redirect to index
        exit();
    } else {
        $error = "Invalid username or password.";
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h1>Welcome!</h1>
    <h2>Login</h2>
    <form method="POST" action="welcome.php">
        <label for="username">Username:</label>
        <input type="text" name="username" required>
        <br><br>
        
        <label for="password">Password:</label>
        <input type="password" name="password" required>
        <br><br>
        
        <input type="submit" value="Login">
    </form>

    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <p>Don't have an account? <a href="register.php">Register here</a></p>
</body>
</html>

<?php include('footer.php'); ?>