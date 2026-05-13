<?php
session_start();
include "koneksi.php";

if(isset($_POST['login'])){
    $user = $_POST['user'];
    $_SESSION['user'] = $user;
    header("Location:index.php");
}
?>

<form method="post" class="container mt-5">
    <input type="text" name="user" class="form-control mb-2" placeholder="Username">
    <button name="login" class="btn btn-primary">Login</button>
</form>