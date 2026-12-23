<?php
$host = 'localhost';
// Determine if the server is localhost
if (in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1'])) {
    $user = "root";
    $pass = "";
    $db = "appledental";
} else {
    $user = "appledentalspecialities";
    $pass = "aR6HPpKhxuyNlGcaZucfhPqCV";
    $db = "appledentalspecialities";
}



try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Could not connect to the database $db :" . $e->getMessage());
}
