<?php
session_start();

if(isset($_POST['login'])) {
    setcookie("user", $_POST['login'], time()+3600);
    echo "Logged in";
}
?>

<form method="post">
    <input type="text" name="login" placeholder="Login">
    <button type="submit">Login</button>
</form>