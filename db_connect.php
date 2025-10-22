<?php
$host = 'localhost';
$username = 'root'; // or your database username
$password = ''; // your database password
$database = 'Travel_solution';

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>