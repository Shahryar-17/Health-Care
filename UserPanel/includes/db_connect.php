<?php
// Database credentials
$servername = "localhost";
$username = "root"; // Your MySQL username (default for XAMPP is 'root')
$password = "";     // Your MySQL password (default for XAMPP is empty)
$dbname = "care_group_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// You can echo a success message for testing purposes, but you should remove this in a production environment
// echo "Connected successfully";
?>



<!---------------      EXLANATION     --------------->



<!-- How it works:

$servername, $username, $password, and $dbname are variables holding your database details.

new mysqli(...) creates a new database connection object.

The if ($conn->connect_error) block checks if the connection failed. If it did, it stops the script and displays the error message. This is a basic form of error handling. -->