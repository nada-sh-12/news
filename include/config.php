<?php
session_start();

$host = 'localhost';
$dbname = 'news';
$username = 'root';
$password = '';

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

define('BASE_URL', 'http://localhost/news_project/');
define('UPLOAD_DIR', 'uploads/');

if (!file_exists(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0777, true);
}

function checkLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: index.php");
        exit();
    }
}

function getImagePath($imageName) {
    if (!empty($imageName) && file_exists(UPLOAD_DIR . $imageName)) {
        return UPLOAD_DIR . $imageName;
    } else {
        return UPLOAD_DIR . 'default.jpg';
    }
}
?>