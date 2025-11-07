<?php include('header.php'); ?>
<?php
session_start();
require_once __DIR__ . "/db.php";   
if (!isset($_SESSION['username'])) {
    // Redirect to login page if not logged in
    header("Location: welcome.php");
    exit();
}

// Fetch the reserved books for the logged-in user
$username = $_SESSION['username'];
$sql = "SELECT b.ISBN, b.BookTitle, b.Author, b.Reserved FROM Books b JOIN ReservedBooks r ON b.ISBN = r.ISBN WHERE r.Username = '$username'";
$result = $conn->query($sql);

// Cancel reservation process
if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['cancel'])) {
    $isbnToCancel = $_GET['cancel'];

    // Update the reservation status to 'N' for the selected book
    $update_sql = "UPDATE Books SET Reserved = 'N' WHERE ISBN = '$isbnToCancel'";
    if ($conn->query($update_sql) === TRUE) {
        // Remove the entry from ReservedBooks table as well
        $delete_sql = "DELETE FROM ReservedBooks WHERE ISBN = '$isbnToCancel' AND Username = '$username'";
        $conn->query($delete_sql);

        echo "Reservation cancelled successfully.";
        header("Location: viewreserved.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}

?>

<h2>Reserved Books</h2>
<table>
    <tr>
        <th>Title</th>
        <th>Author</th>
        <th>Action</th>
    </tr>
    <?php if ($result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['BookTitle'] ?></td>
                <td><?= $row['Author'] ?></td>
                <td>
                    <?php if ($row['Reserved'] == 'Y'): ?>
                        <a href="viewreserved.php?cancel=<?= $row['ISBN'] ?>">Cancel Reservation</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="3">No reserved books found.</td></tr>
    <?php endif; ?>
</table>

<?php $conn->close(); ?>

<?php include('footer.php'); ?>
