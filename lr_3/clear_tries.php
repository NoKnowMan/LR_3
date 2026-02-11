<?php 
include_once 'login_func.php';
session_start();
$_SESSION['tries'] = 0;
unblock_auth();
header("Location: login.php");
 ?>