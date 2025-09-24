<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "AssignmentOne";

// Connect without selecting DB first to allow creating it
$conn = mysqli_connect($servername, $username, $password);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Create database if it doesn't exist
$createDbSql = "CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci";
if (!mysqli_query($conn, $createDbSql)) {
    die("Failed to create database: " . htmlspecialchars(mysqli_error($conn)));
}

// Select the database
if (!mysqli_select_db($conn, $dbname)) {
    die("Failed to select database: " . htmlspecialchars(mysqli_error($conn)));
}

// Load schema and data from Employees.sql
$sqlFile = 'Employees.sql';
if (!file_exists($sqlFile)) {
    die("SQL file not found: " . htmlspecialchars($sqlFile));
}

$sqlContents = file_get_contents($sqlFile);

if ($sqlContents === false || trim($sqlContents) === '') {
    die("SQL file is empty or unreadable.");
}

// Allow multiple statements for phpMyAdmin dumps
if (mysqli_multi_query($conn, $sqlContents)) {
    do {
        // flush results for multi_query
        if ($result = mysqli_store_result($conn)) {
            mysqli_free_result($result);
        }
    } while (mysqli_more_results($conn) && mysqli_next_result($conn));
    echo "Database setup and initial data inserted successfully.";
} else {
    echo "Error running SQL: " . htmlspecialchars(mysqli_error($conn));
}

mysqli_close($conn);
?>
