<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = new mysqli("localhost", "root", "", "titan_fitness");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $email = $_POST['email'];
    $stmt = $conn->prepare("SELECT * FROM signup WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Email found, display success alert and redirect
        echo "<script>alert('✅ Password reset link has been sent to your email.');</script>";
        
        // Redirect to index.html
        echo "<script>setTimeout(function() { window.location.href = 'index.html'; }, 2000);</script>";
    
    } 
    else {
        // Email not found, display error alert
        echo "<script>alert('❌ Email address not found in our records.');</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
