<?php
session_start();
include('header.php');
require_once __DIR__ . "/db.php";

// Check if the user is already logged in, if so, redirect to the homepage
if (isset($_SESSION['username'])) {
    header('Location: index.php');
    exit();
}


// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $first_name = $_POST['first_name'];
    $surname = $_POST['surname'];
    $address_line1 = $_POST['address_line1'];
    $address_line2 = $_POST['address_line2'];
    $city = $_POST['city'];
    $telephone = $_POST['telephone'];
    $mobile = $_POST['mobile'];

    // Validate the form data
    $errors = [];

    // Validate password
    if ($password != $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    // Check password length
    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    // Validate mobile phone
    if (!is_numeric($mobile) || strlen($mobile) != 10) {
        $errors[] = "Mobile number must be numeric and 10 characters long.";
    }

    // Check if username already exists
    $sql = "SELECT * FROM Users WHERE Username='$username'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $errors[] = "Username already exists.";
    }

    // If no errors, insert into the database
    if (empty($errors)) {
        // Insert new user into the Users table (password stored as plain text)
        $sql = "INSERT INTO Users (Username, Password, First_name, Surname, AddressLine1, AddressLine2, City, Telephone, Mobile) 
                VALUES ('$username', '$password', '$first_name', '$surname', '$address_line1', '$address_line2', '$city', '$telephone', '$mobile')";

        if ($conn->query($sql) === TRUE) {
            echo "Registration successful! You can now <a href='welcome.php'>log in</a>.";
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        // Display errors
        foreach ($errors as $error) {
            echo "<p style='color: red;'>$error</p>";
        }
    }
}

?>

<h2>Register</h2>
<form method="POST" action="register.php">
    <p>
        <label for="username">Username:</label>
        <input type="text" name="username" id="username" required>
    </p>
    <p>
        <label for="password">Password:</label>
        <input type="password" name="password" id="password" required>
    </p>
    <p>
        <label for="confirm_password">Confirm Password:</label>
        <input type="password" name="confirm_password" id="confirm_password" required>
    </p>
    <p>
        <label for="first_name">First Name:</label>
        <input type="text" name="first_name" id="first_name" required>
    </p>
    <p>
        <label for="surname">Surname:</label>
        <input type="text" name="surname" id="surname" required>
    </p>
    <p>
        <label for="address_line1">Address Line 1:</label>
        <input type="text" name="address_line1" id="address_line1" required>
    </p>
    <p>
        <label for="address_line2">Address Line 2:</label>
        <input type="text" name="address_line2" id="address_line2">
    </p>
    <p>
        <label for="city">City:</label>
        <input type="text" name="city" id="city" required>
    </p>
    <p>
        <label for="telephone">Telephone:</label>
        <input type="text" name="telephone" id="telephone">
    </p>
    <p>
        <label for="mobile">Mobile:</label>
        <input type="text" name="mobile" id="mobile" required>
    </p>
    <p>
        <input type="submit" value="Register">
    </p>
</form>

<p>Already have an account? <a href="welcome.php">Login here</a></p>

<?php include('footer.php'); ?>
