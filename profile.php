<?php
session_start();
include "db.php";

$user = $_SESSION['user'];

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    mysqli_query($conn, "UPDATE users SET name='$name' WHERE id=".$user['id']);
    echo "Profile Updated";
}
?>

<form method="post">
  Name: <input type="text" name="name" value="<?php echo $user['name']; ?>"><br><br>
  <button name="update">Update</button>
</form>
