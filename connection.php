<?php
// connection.php
$servername = "localhost";
$username = "root";
$password = ""; // Assuming the password is empty
$db_name = "minip";
$conn = new mysqli($servername, $username, $password, $db_name, 3306);
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}
?>
