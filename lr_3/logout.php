<?php 
if (isset($_COOKIE['email'])) {
	setcookie('email', '', time() - 3600, '/', '.localhost', false, false);
	var_dump($_COOKIE['email']);

}
if (isset($_COOKIE['password'])) {
	var_dump($_COOKIE['password']);
    setcookie('password', '', time() - 3600, '/', '.localhost', false, false);
}
if (isset($_COOKIE['uid'])) {
	var_dump($_COOKIE['uid']);
    setcookie('uid', '', time() - 3600, '/', '', true, true);
}
header("Location: " . 'semena.php');
die();
 ?>