<?php
$servername = "localhost";  // or 127.0.0.1
$username   = "root";       // default XAMPP username
$password   = "";           // default XAMPP password is empty
$dbname     = "crud_operation";       // your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// $conn = mysqli_connect($servername, $username, $password, $dbname);
// Check connection
if (!$conn) {
    die("Connection failed: ");
} 
// else {
//     echo "✅ Connected successfully";
// }
