<?php
    require_once __DIR__ . "/db.php";   

    // SQL to create database
    $sql = "CREATE DATABASE IF NOT EXISTS library_db";
    if ($conn->query($sql) === TRUE) {
        echo "Database created successfully or already exists.\n";
    } else {
        echo "Error creating database: " . $conn->error;
    }

    // Select the database to work with
    $conn->select_db("library_db");

    // SQL to create tables without AUTO_INCREMENT and DEFAULT
    $tables = [
        "CREATE TABLE IF NOT EXISTS Users (
            Username VARCHAR(50) PRIMARY KEY,
            Password VARCHAR(255) NOT NULL,
            First_name VARCHAR(50) NOT NULL,
            Surname VARCHAR(50) NOT NULL,
            AddressLine1 VARCHAR(255) NOT NULL,
            AddressLine2 VARCHAR(255),
            City VARCHAR(100) NOT NULL,
            Telephone VARCHAR(15),
            Mobile VARCHAR(10) NOT NULL
        )",

        "CREATE TABLE IF NOT EXISTS Categories (
            CategoryId INT PRIMARY KEY,
            CategoryDetail VARCHAR(50) NOT NULL
        )",

        "CREATE TABLE IF NOT EXISTS Books (
            ISBN VARCHAR(20) PRIMARY KEY,
            BookTitle VARCHAR(255) NOT NULL,
            Author VARCHAR(255),
            Edition VARCHAR(50),
            Year YEAR,
            CategoryId INT,
            Reserved CHAR(1),
            FOREIGN KEY (CategoryId) REFERENCES Categories(CategoryId)
        )",

        "CREATE TABLE IF NOT EXISTS ReservedBooks (
            ISBN VARCHAR(20)PRIMARY KEY,
            Username VARCHAR(50),
            ReservedDate DATE NOT NULL,
            FOREIGN KEY (ISBN) REFERENCES Books(ISBN),
            FOREIGN KEY (Username) REFERENCES Users(Username)
        )"
    ];

    // Execute each table creation query
    foreach ($tables as $table_sql) {
        if ($conn->query($table_sql) === TRUE) {
            echo "Table created successfully.\n";
        } else {
            echo "Error creating table: " . $conn->error . "\n";
        }
    }

    // Close connection
    $conn->close();
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
