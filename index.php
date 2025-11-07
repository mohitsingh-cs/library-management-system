<?php include('header.php'); ?>
<?php
session_start();
if (!isset($_SESSION['username'])) {
    // Redirect to login page if not logged in
    header("Location: welcome.php");
    exit();
}
?>
<?php
require_once "db.php";
$searchTitle = isset($_POST['title']) ? $_POST['title'] : '';
$searchAuthor = isset($_POST['author']) ? $_POST['author'] : '';
$searchCategory = isset($_POST['category']) ? $_POST['category'] : '';

// Retrieve categories for dropdown
$category_sql = "SELECT * FROM Categories";
$category_result = $conn->query($category_sql);

// Initialize search query
$sql = "SELECT * FROM Books WHERE 1=1"; // Start with all books

// Modify search query based on user input
if ($searchTitle) {
    $sql .= " AND BookTitle LIKE '%$searchTitle%'";
}
if ($searchAuthor) {
    $sql .= " AND Author LIKE '%$searchAuthor%'";
}
if ($searchCategory) {
    $sql .= " AND CategoryId = '$searchCategory'";
}

$result = $conn->query($sql);
?>

<form method="POST">
    Title: <input type="text" name="title" value="<?= $searchTitle ?>"><br>
    Author: <input type="text" name="author" value="<?= $searchAuthor ?>"><br>
    Category: 
    <select name="category">
        <option value="">Select Category</option>
        <?php while ($row = $category_result->fetch_assoc()) { ?>
            <option value="<?= $row['CategoryId'] ?>" <?= $row['CategoryId'] == $searchCategory ? 'selected' : '' ?>><?= $row['CategoryDetail'] ?></option>
        <?php } ?>
    </select><br>
    <input type="submit" value="Search">
</form>

<?php if ($_SERVER['REQUEST_METHOD'] == 'POST'): ?>
    <h2>Search Results</h2>
    <table>
        <tr>
            <th>Title</th>
            <th>Author</th>
            <th>Category</th>
            <th>Action</th>
        </tr>
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['BookTitle'] ?></td>
                    <td><?= $row['Author'] ?></td>
                    <td><?= $row['CategoryId'] ?></td>
                    <td>
                        <?php if ($row['Reserved'] == 'Y'): ?>
                            <span>Reserved</span>
                        <?php else: ?>
                            <a href="reserve.php?isbn=<?= $row['ISBN'] ?>">Reserve</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="4">No results found.</td></tr>
        <?php endif; ?>
    </table>
<?php endif; ?>

<?php $conn->close(); ?>

<?php include('footer.php'); ?>
