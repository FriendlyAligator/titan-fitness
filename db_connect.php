<?php
// Turn on error reporting to see problems
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database config
$host = 'localhost';
$username = 'root';
$password = ''; // Default in XAMPP is blank
$dbname = 'titan_fitness';

// Try to connect
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("❌ Database Connection Failed: " . $conn->connect_error);
} 
// Optional: set character encoding to UTF-8 (good for Hindi/Bengali text)
$conn->set_charset("utf8");

?>
<?php

// Database config
$host = 'localhost';
$username = 'root';
$password = ''; // Default in XAMPP is blank
$dbname = 'titan_fitness';

// Try to connect
$conn = new mysqli($host, $username, $password, $dbname);

if (isset($_POST['action']) && $_POST['action'] === 'signup') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO signup (name, email, password) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $name, $email, $password);

    if ($stmt->execute()) {
        echo "<script>alert('Signup successful! You can now login.'); window.location.href='login.html';</script>";
    } else {
        echo "<script>alert('Signup failed: " . $stmt->error . "'); window.history.back();</script>";
    }

    $stmt->close();
    exit();
}

// Handle Login
if (isset($_POST['action']) && $_POST['action'] === 'login') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT id, full_name, password FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($id, $name, $hashed_password);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            $_SESSION['user_id'] = $id;
            $_SESSION['user_name'] = $name;
            echo "Login successful!";
        } else {
            echo "Invalid password.";
        }
    } else {
        echo "User not found.";
    }

    $stmt->close();
    exit();
}

?>
