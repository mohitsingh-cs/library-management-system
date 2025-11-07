<?php
    require_once __DIR__ . "/db.php";   

// Sample data for Users
$users = [
    ['john1', '123456', 'Johnny', 'Doe', '456 High St', 'Apt 1', 'Dublin', '9876543210', '0871234567'],
    ['mary23', 'letmein', 'Mary', 'Brien', '12 Oak Rd', '', 'Cork', '0211234567', '0869876543'],
    ['rick', 'boombam', 'Patrick', 'McCarthy', '78 Elm Ave', 'Flat 3', 'Galway', '0911234567', '0858765432']
];

// Insert users into the Users table
foreach ($users as $user) {
    $sql = "INSERT INTO Users (Username, Password, First_name, Surname, AddressLine1, AddressLine2, City, Telephone, Mobile) 
            VALUES ('$user[0]', '$user[1]', '$user[2]', '$user[3]', '$user[4]', '$user[5]', '$user[6]', '$user[7]', '$user[8]')";
    if ($conn->query($sql) === TRUE) {
        echo "User " . $user[0] . " inserted successfully.<br>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error . "<br>";
    }
}

// Sample data for Categories
$categories = [
    [1, 'Fiction'],
    [2, 'Non-Fiction'],
    [3, 'Science'],
    [4, 'History'],
    [5, 'Biography'],
    [6, 'Technology']
];

// Insert categories into the Categories table
foreach ($categories as $category) {
    $sql = "INSERT INTO Categories (CategoryId, CategoryDetail) VALUES ($category[0], '$category[1]')";
    if ($conn->query($sql) === TRUE) {
        echo "Category " . $category[1] . " inserted successfully.<br>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error . "<br>";
    }
}

// Sample data for Books
$books = [

    ['978-0-111-23456-7', 'Advanced Web Development', 'Jane Doe', '4th Edition', '2022', 6],
    ['978-1-567-89012-8', 'Quantum Physics for Dummies', 'Richard Feynman', '1st Edition', '2015', 3],
    ['978-0-678-12345-6', 'The Theory of Evolution', 'Charles Darwin', '7th Edition', '2019', 2],
    ['978-1-234-56789-6', 'World Geography: An Overview', 'Geoffrey Parker', '3rd Edition', '2021', 4],
    ['978-0-345-67891-9', 'Cooking with Vegan Ingredients', 'Isa Chandra Moskowitz', '5th Edition', '2020', 5],
    ['978-1-234-56789-7', 'Cybersecurity Basics', 'Bruce Schneier', '2nd Edition', '2021', 6],
    ['978-0-876-54321-0', 'The Mystery of Dark Matter', 'Brian Greene', '1st Edition', '2018', 3],
    ['978-1-234-67890-1', 'Human Anatomy Simplified', 'Marion D. McLeod', '4th Edition', '2022', 2],
    ['978-0-345-67892-0', 'The Digital Age', 'Kevin Kelly', '6th Edition', '2020', 6],
    ['978-0-234-56789-8', 'Exploring the Oceans', 'Sylvia A. Earle', '3rd Edition', '2017', 4],
    ['978-0-123-45678-9', 'Space Exploration', 'Neil Armstrong', '3rd Edition', '2016', 3],
    ['978-1-234-56789-0', 'Introduction to Programming', 'John Doe', '2nd Edition', '2019', 6],
    ['978-0-987-65432-1', 'The History of Time', 'Stephen Hawking', '5th Edition', '2015', 3],
];


// Insert books into the Books table
foreach ($books as $book) {
    $sql = "INSERT INTO Books (ISBN, BookTitle, Author, Edition, Year, CategoryId, Reserved) 
            VALUES ('$book[0]', '$book[1]', '$book[2]', '$book[3]', '$book[4]', $book[5], 'N')";
    
    if ($conn->query($sql) === TRUE) {
        echo "Book " . $book[1] . " inserted successfully.<br>";
    } else {
        echo "Error inserting book " . $book[1] . ": " . $conn->error . "<br>";
    }
}

// Sample data for ReservedBooks
$reservations = [
    ['978-0-111-23456-7', 'john1', '2024-12-06'],
    ['978-1-567-89012-8', 'mary23', '2024-12-06'],
    ['978-0-678-12345-6', 'rick', '2024-12-06']
];

// Insert reservations into the ReservedBooks table and update Books table
foreach ($reservations as $reservation) {
    // Insert into ReservedBooks
    $sql = "INSERT INTO ReservedBooks (ISBN, Username, ReservedDate) 
            VALUES ('$reservation[0]', '$reservation[1]', '$reservation[2]')";
    
    if ($conn->query($sql) === TRUE) {
        echo "Reservation for book " . $reservation[0] . " by user " . $reservation[1] . " added successfully.<br>";

        // Update the Reserved field in Books table
        $updateSql = "UPDATE Books SET Reserved = 'Y' WHERE ISBN = '$reservation[0]'";
        if ($conn->query($updateSql) === TRUE) {
            echo "Book " . $reservation[0] . " marked as reserved.<br>";
        } else {
            echo "Error updating book reservation status: " . $conn->error . "<br>";
        }
    } else {
        echo "Error inserting reservation for book " . $reservation[0] . ": " . $conn->error . "<br>";
    }
}


// Close connection
$conn->close();
?>
