<?php
// 1. Define database connection details
$servername = "localhost";  // server where MySQL is running (localhost for XAMPP/WAMP)
$username   = "root";       // default username for MySQL
$password   = "";           // default password (empty in XAMPP unless you set one)
$dbname     = "school";     // the name of your database

// 2. Create a new MySQLi connection object
$conn = new mysqli($servername, $username, $password, $dbname);

// 3. Check if connection was successful
if ($conn->connect_error) {
   // If connection fails, stop execution and show the error
   die("Connection failed: " . $conn->connect_error);
}
?>
