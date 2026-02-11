<?php 
session_start();
$host = 'localhost';
$dbname = 'semena';
$username = 'root';
$password = '';
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Ошибка подключения к базе данных: " . $e->getMessage());
}



$flag = 0;
if (isset($_POST)){
	if (isset($_POST['email']) && isset($_POST['password'])){
		$users = $pdo->query("SELECT * FROM users")->fetchAll();
		if ($_SESSION['tries'] > 4) {
			header("Location: " . 'login.php?error=2');
		} 
		foreach ($users as $user) {
			if (password_verify($_POST['password'], $user['password']) && $user['email']==$_POST['email']){
				echo 'OK!';
				$flag = 1;
				$_SESSION['tries'] = 0;

				$_SESSION['uid'] = $user['uid'];
				setcookie('uid', $user['uid'], time() + 30 * 24 * 60 * 60, '/', '', true, true);
			}
		} 
		if ($flag == 0) {
			if (!isset($_SESSION['tries'])) {
				$_SESSION['tries'] = 0;
			}
			$_SESSION['tries'] += 1;
		}
	} else {
		header("Location: " . 'login.php?error=1');
	}
} 
header("Location: " . 'login.php');

 ?>