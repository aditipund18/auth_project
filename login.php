<?php
include "db.php";
session_start();

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user;
        echo "Login Successful";
    } else {
        echo "Invalid Login";
    }
}
?>

<form method="post">
  Email: <input type="email" name="email"><br><br>
  Password: <input type="password" name="password"><br><br>
  <button name="login">Login</button>
</form>
