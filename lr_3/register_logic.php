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



function check_auth(PDO $pdo, string $uid){ // на вход - проверяемый uid
    $users = [];
    $db_users = $pdo->query("SELECT * FROM users")->fetchAll();
    foreach ($db_users as $db_user) {
        $users[] = [$db_user['uid'], $db_user['name']];
    }


    foreach ($users as $user) {
        if ($user[0] === $uid){
            $_SESSION['uid'] = $uid;
            setcookie('uid', $uid, time() + 30 * 24 * 60 * 60, '/', '', true, true);
            return $user;
        }
    }
    return null;
};

function get_user_login (){
    $pdo = new PDO("mysql:host=localhost;dbname=semena;charset=utf8", 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (isset($_COOKIE['uid'])){
        $uid_from_cookie = $_COOKIE['uid'];
    } else {
        return null;
    }

    $login = check_auth($pdo, $uid_from_cookie);
    if (isset($login)){
        return $login[1];
    }
    return null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' ){
//     array(11) {
//   ["lastName"]=>
//   string(6) "dasDAS"
//   ["firstName"]=>
//   string(2) "jh"
//   ["middleName"]=>
//   string(3) "jhb"
//   ["phone"]=>
//   string(3) "jhb"
//   ["email"]=>
//   string(3) "j@s"
//   ["password"]=>
//   string(15) "NtcEZiJ7VJR7EZU"
//   ["confirmPassword"]=>
//   string(15) "NtcEZiJ7VJR7EZU"
//   ["address"]=>
//   string(3) "jhb"
//   ["subscribe"]=>
//   string(2) "on"
//   ["agreeTerms"]=>
//   string(2) "on"
//   ["personalData"]=>
//   string(2) "on"
// }

    // Массив с данными из формы
    $formData = [
        "lastName" => filter_input(INPUT_POST, 'lastName', FILTER_SANITIZE_SPECIAL_CHARS),
        "firstName" => filter_input(INPUT_POST, 'firstName', FILTER_SANITIZE_SPECIAL_CHARS),
        "middleName" => filter_input(INPUT_POST, 'middleName', FILTER_SANITIZE_SPECIAL_CHARS),
        "phone" => filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_SPECIAL_CHARS),
        "email" => filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL),
        "password" => $_POST['password'] ?? '', // пароль для хэширования
        "address" => filter_input(INPUT_POST, 'address', FILTER_SANITIZE_SPECIAL_CHARS),
        "subscribe" => isset($_POST['subscribe']) ? 'on' : 'off',
        "personalData" => isset($_POST['personalData']) ? 'on' : 'off'
    ];
//    проверка существования аккаунта с этой почтой
    $users = $pdo->query("SELECT email FROM users")->fetchAll();
    foreach ($users as $user) {
        if ($user[0] === $formData['email']){
            header('Location: register.php?error=1&errored_email='.$formData['email']);
            exit;
        }
    }

    function allTrue($array) {
        foreach ($array as $value) {
            if (!$value) {
                return false;
            }
        }
        return true;
    }
    if (allTrue($formData)) {
        // Подготовка данных для вставки
        // Преобразуем значения чекбоксов в соответствующие форматы для БД
        $agreed_for_news = ($formData['subscribe'] === 'on') ? 'yes' : 'no';
        $agreed_for_ads = ($formData['personalData'] === 'on') ? 'yes' : 'no';

        // Хэшируем пароль для безопасного хранения
        $hashedPassword = password_hash($formData['password'], PASSWORD_DEFAULT);

        // Генерируем уникальный идентификатор
        $uid = uniqid('user_', true);

        // Статус пользователя по умолчанию
        $status = 'user';

        // Подготовленный SQL запрос с именованными параметрами для защиты от SQL-инъекций
        $sql = "INSERT INTO users (
            name, 
            surname, 
            faname, 
            phone_number, 
            email, 
            password, 
            adress, 
            agreed_for_news, 
            uid 
        ) VALUES (
            :name, 
            :surname, 
            :faname, 
            :phone_number, 
            :email, 
            :password, 
            :adress, 
            :agreed_for_news, 
            :uid
        )";

        try {
            // Подготовка запроса
            $stmt = $pdo->prepare($sql);

            // Привязка параметров
            $stmt->bindParam(':name', $formData['firstName']);
            $stmt->bindParam(':surname', $formData['lastName']);
            $stmt->bindParam(':faname', $formData['middleName']);
            $stmt->bindParam(':phone_number', $formData['phone']);
            $stmt->bindParam(':email', $formData['email']);
            $stmt->bindParam(':password', $hashedPassword);
            $stmt->bindParam(':adress', $formData['address']);
            $stmt->bindParam(':agreed_for_news', $agreed_for_news);
            $stmt->bindParam(':uid', $uid);

            // Выполнение запроса
            if ($stmt->execute()) {
                echo "Данные успешно добавлены в таблицу. ID новой записи: " . $pdo->lastInsertId();
                $_SESSION['uid'] = $uid;
                // Сохраняем токен в БД
                $stmt = $pdo->prepare('INSERT INTO remember_tokens (user_id) VALUES (?)');
                if ($stmt->execute([$uid])){

                } else {
                    echo 'Ошибка при сохранении данных в таблицу.';
                }
                // Устанавливаем cookie
                setcookie('uid', $uid, time() + 30 * 24 * 60 * 60, '/', '', true, true);

                header('Location: index.php');
            } else {
                echo "Ошибка при добавлении данных.";
            }

        } catch (PDOException $e) {
            // Обработка ошибок
            echo "Ошибка базы данных: " . $e->getMessage();
            // Для отладки можно также записать ошибку в лог
            error_log("PDO Error: " . $e->getMessage());
        }
    } else {
        echo 'NotEnoughData (Не все поля заполнены)';
    }
}