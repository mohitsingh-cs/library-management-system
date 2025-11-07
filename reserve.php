<?php include('header.php'); ?>
<?php
session_start();
require_once __DIR__ . "/db.php";   
if (!isset($_SESSION['username'])) {
    header('Location: login.php');  // Redirect if not logged in
    exit();
}

if (isset($_GET['isbn'])) {
    $isbn = $_GET['isbn'];
    $username = $_SESSION['username'];
    $reserved_date = date('Y-m-d');  // Get the current date


    // Check if the book is already reserved
    $check_reserved = "SELECT * FROM ReservedBooks WHERE ISBN = '$isbn'";
    $result = $conn->query($check_reserved);

    if ($result->num_rows > 0) {
        echo "This book is already reserved.";
    } else {
        // Insert reservation into ReservedBooks
        $sql = "INSERT INTO ReservedBooks (ISBN, Username, ReservedDate) 
                VALUES ('$isbn', '$username', '$reserved_date')";

        if ($conn->query($sql) === TRUE) {
            // Update the Reserved status in the Books table
            $update_book_status = "UPDATE Books SET Reserved = 'Y' WHERE ISBN = '$isbn'";
            if ($conn->query($update_book_status) === TRUE) {
                echo "Book reserved successfully.";
            } else {
                echo "Error updating book reservation status: " . $conn->error;
            }
        } else {
            echo "Error reserving book: " . $conn->error;
        }
    }

    // Close connection
    $conn->close();
}
?>

<?php include('footer.php'); ?>