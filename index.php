<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "AssignmentOne";

$conn = mysqli_connect($servername, $username, $password);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Ensure database exists
if (!mysqli_select_db($conn, $dbname)) {
    $createDbSql = "CREATE DATABASE `$dbname`";
    if (!mysqli_query($conn, $createDbSql)) {
        die("Failed creating DB: " . mysqli_error($conn));
    }
}
mysqli_select_db($conn, $dbname);

// Load schema/data
$sqlFileCandidates = [
    'Employees.sql', // contains schema and seed data
    'database.sql'   // fallback
];

$loaded = false;
foreach ($sqlFileCandidates as $sqlFile) {
    if (file_exists($sqlFile)) {
        $sqlContents = file_get_contents($sqlFile);
        if ($sqlContents !== false && trim($sqlContents) !== '') {
            if (mysqli_multi_query($conn, $sqlContents)) {
                // flush remaining results for multi_query
                do { /* no-op */ } while (mysqli_more_results($conn) && mysqli_next_result($conn));
                $loaded = true;
                break;
            } else {
                echo "Error loading $sqlFile: " . mysqli_error($conn);
            }
        }
    }
}

if ($loaded) {
    echo "Database setup and initial data inserted successfully.";
} else {
    echo "No SQL file loaded. Ensure Employees.sql exists.";
}

mysqli_close($conn);
?>
