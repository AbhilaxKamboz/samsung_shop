<?php
include('db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE fullname='$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            echo "<script>alert('Login Successful!'); window.location='web.html';</script>";
        } else {
            echo "<script>alert('Invalid Password!'); window.location='login.html';</script>";
        }
    } else {
        echo "<script>alert('User not found! Please sign up.'); window.location='signup.html';</script>";
    }
}
$conn->close();
?>
