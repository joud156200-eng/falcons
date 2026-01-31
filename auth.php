<?php
require "config.php";
if ($_POST['user'] === "admin" && $_POST['pass'] === "1234") {
    $_SESSION['login'] = true;
}
header("Location: index.php");
?>