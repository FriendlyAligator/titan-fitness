<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'db_connect.php'; // Ensure this sets $conn

// Get username and password from POST
$username = strtolower(trim($_POST['username']));
$password = $_POST['password']; // You can later use this for verification

// Define allowed user(s)
$valid_users = [
    "sumit roy" => "basicmembership.html"
];

// Check if user exists in the array
if (array_key_exists($username, $valid_users)) {
    // ✅ Redirect to the user's membership page
    header("Location: " . $valid_users[$username]);
    exit();
} else {
    // ❌ Invalid user → redirect to index.html
    echo "<script>
        alert('❌ Username not found. Redirecting to homepage.');
        window.location.href = 'index.html';
    </script>";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($conn === null || $conn->connect_error) {
        die("Database connection failed.");
    }

    // Use prepared statement correctly
    $sql = "SELECT name, password FROM signup WHERE name = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        die("SQL prepare failed: " . $conn->error);
    }

    $stmt->bind_param("s", $username); // ✅ Only bind one parameter
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($db_username, $db_password);
        $stmt->fetch();

        if ($password === $db_password) {
            $_SESSION['user_name'] = $db_username;
            echo "<script>alert('Login successful! Welcome, $db_username.'); window.location.href='basicmembership.html';</script>";
        } 
            else {
            echo "<script>alert('Incorrect password.'); window.location.href='login.html';</script>";
        }
    } else {
        echo "<script>alert('No account found with that username.'); window.location.href='login.html';</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
