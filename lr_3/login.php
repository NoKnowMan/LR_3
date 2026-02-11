<?php
include_once 'register_logic.php';
include_once 'login_func.php';

if (get_user_login()){
    header("Location: " . "index.php");
}
if (empty($_SESSION['uid'])) {
    $_SESSION['uid'] = uniqid('user_', true);
};
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>SMSeMENA.RU</title>
    <link rel="stylesheet" href="bootstrap.css">
    <style>
        .bg-custom-dark {
            background-color: #2c3e50;
        }
        .gray-my {
            background-color: #aaa;
            opacity: 30%;
        }
    </style>
    <script src="js/jquery.js"></script>
    <script src="js/script.js"></script>
</head>

<body>
    <div class="bg-custom-dark text-white py-1">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-6">
                    <small>Интернет-магазин семян и саженцев</small>
                </div>
                <div class="col-6 text-end">
                    <a href="#" class="text-white me-3">Контакты</a>
                    <a href="#" class="text-white me-3">Акции</a>
                    <?php $iuser = get_user_login(); ?>
                    <?php if ($iuser): ?>
                        <h5>Привет, <b><?php echo htmlspecialchars($iuser); ?></b></h5>
                        <a href="logout.php" style='color: red; font-size: 2em;'>Выйти</a>
                    <?php else: ?>
                        <a href="login.php" class="text-white" style='border: 1px dotted red; padding: 5px;'>Войти / Регистрация</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="fw-bold fs-3" href="index.php">
                SMSeMENA.RU
            </a>
            <div class="navbar">
                <div class="navbar-nav">
                    <div class="nav-item">
                        <span class="nav-link text-dark fw-bold">
                            <i class="bi bi-telephone me-1"></i>8 800 600 10 60
                        </span>
                    </div>
                    <div class="nav-item">
                        <span class="nav-link text-dark">
                            <i class="bi bi-envelope me-1"></i>client@semena.ru
                        </span>
                    </div>
                </div>
                <div class="navbar-nav align-items-center">
                    <a href="clear_tries.php" class="nav-link text-dark me-3">
                        Избранное
                    </a>
                    <a href="#" class="nav-link text-dark me-3">
                        Корзина
                    </a>
                    <a href="#" class="btn btn-outline-primary">
                        Заказать звонок
                    </a>
                </div>
            </div>
        </div>
    </nav>
    <nav class="navbar navbar-expand navbar-dark bg-primary py-1">
        <div class="container">
            <ul class="navbar-nav">
                <li>
                    <a class="nav-link text-light" href="#">КАТАЛОГ</a>
                </li>
                <li>
                    <a class="nav-link text-light" href="#">СЕМЕНА</a>
                </li>
                <li>
                    <a class="nav-link text-light" href="#">САЖЕНЦЫ</a>
                </li>
                <li>
                    <a class="nav-link text-light" href="#">ТОРФ И ГРУНТЫ</a>
                </li>
                <li>
                    <a class="nav-link text-light" href="#">РОЗЫ</a>
                </li>
                <li>
                    <a class="nav-link text-light" href="#">ЛУКОВИЧНЫЕ</a>
                </li>
                <li>
                    <a class="nav-link text-light" href="#">МНОГОЛЕТНИКИ</a>
                </li>
                <li>
                    <a class="nav-link text-light" href="#">УДОБРЕНИЯ И АГРОХИМИЯ</a>
                </li>
            </ul>
        </div>
    </nav>
    <?php if (get_blocked_auth()): ?>
    <div class="container">
        <div class="row pt-4" style='text-align: center;'>
            <?php
            $last_time = check_my_time();
            ?>
            <span>Ошибка: вы слишком часто пытались войти. Попробуйте еще раз через <?php echo htmlspecialchars($last_time)?>.<br><b> <?php echo $_SESSION['uid']; ?></b></span>
            <button onclick="window.location.href='clear_tries.php'" class="btn btn-danger" type="button">Сбросить блокировку (кнопка для теста)</button>
        </div>
    </div>
    <?php endif; ?>
    <?php 
    if (isset($_SESSION['tries'])){
        if (($_SESSION['tries'] > 3) && !get_blocked_auth()){
            send_blocked_auth();
            
        }
    } 
    ?>
    
   <!-- ТУТ ДОЛЖНА БЫТЬ ФОРМА АВТОРИЗАЦИИ -->
   <div class="container my-5 <?php if (get_blocked_auth()) {echo 'gray-my';} ?>" style='<?php if (get_blocked_auth()):?> pointer-events: none; cursor: default; <?php endif; ?>'>
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h4 class="mb-0">Вход в личный кабинет</h4>
                </div>
                <div class="card-body p-4">
                    <form <?php if (!get_blocked_auth()){ echo 'action="login_logic.php" method="POST"'; } ?>>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email адрес</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Введите ваш email" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Пароль</label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Введите пароль" required>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                            <label class="form-check-label" for="remember">Запомнить меня</label>
                            <a href="#" class="float-end text-decoration-none">Забыли пароль?</a>
                        </div>
                        <div class="d-grid gap-2 mb-3">
                            <button type="submit" class="btn btn-primary btn-lg" style='<?php if (get_blocked_auth()) {echo 'visibility:  hidden';} else {echo 'visibility:  visible';} ?>'>Войти</button>
                        </div>
                        <div class="text-center">
                            <p class="mb-0">Нет аккаунта? <a href="register.php" class="text-decoration-none">Зарегистрироваться</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
    <div class="container-fluid mt-4 bg-dark bg-opacity-10">
        <div class="row">
            <div class="col-8">
                <div class="row">
                    <div class="col-4">
                        <h4 class="mb-3">Семена</h4>
                        <ul class="list-unstyled">
                            <li class="mb-1">Созенцы</li>
                            <li class="mb-1">Гортензии</li>
                            <li class="mb-1">Розы</li>
                            <li class="mb-1">Садовый инвентарь</li>
                        </ul>
                    </div>
                    <div class="col-4">
                        <h4 class="mb-3">О МАГАЗИНЕ</h4>
                        <ul class="list-unstyled">
                            <li class="mb-1">О нас</li>
                            <li class="mb-1">Акции</li>
                            <li class="mb-1">Доставка</li>
                            <li class="mb-1">Оплата</li>
                            <li class="mb-1">Контакты</li>
                        </ul>
                    </div>
                    <div class="col-4">
                        <h4 class="mb-3">ПОКУПАТЕЛЯМ</h4>
                        <ul class="list-unstyled">
                            <li class="mb-1">Как оформить заказ</li>
                            <li class="mb-1">Статьи садоводу</li>
                            <li class="mb-1">Отправки покупателям</li>
                            <li class="mb-1">Вопрос-ответ</li>
                            <li class="mb-1">Отдел по работе с клиентами</li>
                            <li class="mb-1">Политика конфиденциальности</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-4">
                <h4 class="mb-3">КОНТАКТЫ</h4>
                <p class="mb-3">Планета Марс, **Mars Rover Perseverance**: 18.4447°N, 77.4508°E (кратер Езеро)</p>
                <h5 class="mb-2">Т. 8 800 600 10 60</h5>
                <p class="small mb-3">Контакт - центр работает <br>в понедельник: 8:00 до 8:01 МКС</p>
                <p class="fw-bold mb-3">Мы в рыболовных сетях <i>(помогите)</i></p>
                <p class="small mb-2">Семена ру - зарегистрированный товарный знак © 2001-2025.</p>
                <p class="small mb-4">Семена ру - семена и саженцы почтой на все регионы России</p>
                <div class="d-flex gap-2">
                    <span class="border px-3 py-1 bg-primary bg-opacity-50">Google Play</span>
                    <span class="border px-3 py-1 bg-primary bg-opacity-50">App Store</span>
                </div>
            </div>
        </div>
    </div>
</body>

</html>