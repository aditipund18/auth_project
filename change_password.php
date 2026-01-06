<?php
session_start();
include "db.php";

if (isset($_POST['change'])) {
    $newpass = password_hash($_POST['newpassword'], PASSWORD_DEFAULT);
    $id = $_SESSION['user']['id'];

    mysqli_query($conn, "UPDATE users SET password='$newpass' WHERE id=$id");
    echo "Password Changed";
}
?>

<form method="post">
  New Password: <input type="password" name="newpassword"><br><br>
  <button name="change">Change Password</button>
</form>
