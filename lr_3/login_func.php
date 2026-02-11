<?php 

function send_blocked_auth(){
    $pdo = new PDO("mysql:host=localhost;dbname=semena;charset=utf8", 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $sql = "INSERT INTO blocked_auth (uid, time) VALUES (:uid, :time)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':uid', $_SESSION['uid']);
    $curtime = time();
    $stmt->bindParam(':time', $curtime);
    $stmt->execute();
}
function check_my_time(){
    $pdo = new PDO("mysql:host=localhost;dbname=semena;charset=utf8", 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $users = $pdo->query("SELECT * FROM blocked_auth")->fetchAll();
    foreach ($users as $user){
        if ($_SESSION['uid'] == $user['uid']) {
            $time = $user['time'];
            if (isset($time)) {
                $now = time();
                $hour = 60 * 60;
                if ($now - $time > $hour) {
                    $sql = "DELETE FROM blocked_auth WHERE uid = :uid";
                    $stmt = $pdo->prepare($sql);
                    $stmt->bindParam(':uid', $_SESSION['uid']);
                    $stmt->execute();

                }
                return gmdate('i:s', $hour - ($now - $time));
            }
        } 
    } 
}


function get_blocked_auth(): bool
{
    $pdo = new PDO("mysql:host=localhost;dbname=semena;charset=utf8", 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $users = $pdo->query("SELECT * FROM blocked_auth")->fetchAll();
    foreach ($users as $user){
        if ($_SESSION['uid'] == $user['uid']) {
            return true;
        }
    }
    return false;
}

function unblock_auth(){
	$pdo = new PDO("mysql:host=localhost;dbname=semena;charset=utf8", 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	$sql = "DELETE FROM blocked_auth WHERE uid = :uid";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':uid', $_SESSION['uid']);
    $stmt->execute();
}

