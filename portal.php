<?php
$servername = "localhost";
$username = "root";   // MySQL username
$password = "mayu@15*";       // MySQL password
$dbname = "user_portal"; // DB name

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$action = $_POST['action'];

function redirect($msg, $type="success") {
    header("Location: index.html?status=" . urlencode($msg) . "&type=" . $type);
    exit();
}

if ($action == "register") {
    $user = $_POST['username'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, email, password) VALUES ('$user', '$email', '$pass')";
    if ($conn->query($sql)) redirect("✅ Registration successful!");
    else redirect("❌ Error: " . $conn->error, "error");
}

elseif ($action == "login") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$user'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($pass, $row['password'])) {
            redirect("🎉 Login successful! Welcome, " . $row['username']);
        } else {
            redirect("❌ Invalid password!", "error");
        }
    } else {
        redirect("❌ User not found!", "error");
    }
}

elseif ($action == "feedback") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $msg = $_POST['message'];

    $sql = "INSERT INTO feedback (name, email, message) VALUES ('$name', '$email', '$msg')";
    if ($conn->query($sql)) redirect("✅ Thank you for your feedback!");
    else redirect("❌ Error: " . $conn->error, "error");
}

$conn->close();
?>
