<?php
include('db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm-password'];

    if ($password === $confirm) {
        // Hash password before saving
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (fullname, password) VALUES ('$fullname', '$hashed_password')";

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Signup successful! Please login now.'); window.location='login.html';</script>";
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        echo "<script>alert('Passwords do not match!'); window.location='signup.html';</script>";
    }
}

$conn->close();
?>
