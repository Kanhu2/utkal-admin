<?php
// session_start();

// ----------------------
// DATABASE CONNECTION
// ----------------------
$hostname = "localhost";
$username = "root";
$password = "";
$database = "utkal_admin";

// Create a new MySQLi connection
$mysqli = new mysqli($hostname, $username, $password, $database);

// Check if the connection was successful
if ($mysqli->connect_error) {
    die(json_encode([
        'success' => false,
        'message' => "Database connection failed: " . $mysqli->connect_error
    ]));
}
