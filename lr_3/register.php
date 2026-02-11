<?php
include_once 'register_logic.php';
if (get_user_login()){
    header("Location: " . "index.php");
}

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
                    <a href="#" class="text-white me-2">Контакты</a>
                    <a href="#" class="text-white me-2">Акции</a>
                    <?php $iuser = get_user_login(); ?>
                    <div class="container me-2">
                        <?php if ($iuser): ?>
                            <h5>Привет, <b><?php echo $iuser; ?></b></h5>
                        <?php else: ?>
                            <a href="login.php" class="text-white" style='border: 1px solid red; padding: 5px;'>Войти / Регистрация</a>
                        <?php endif; ?>
                    </div>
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
                    <a href="#" class="nav-link text-dark me-3">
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
   <!-- ФОРМА РЕГИСТРАЦИИ -->
    <?php if (isset($_GET['error']) && $_GET['error'] == 1): ?>
        <br>
    <div style="text-align: center"><h3>Ошибка: пользователь с таким email <?php echo htmlspecialchars($_GET['errored_email'])?> уже существует</h3></div>
    <?php endif; ?>
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow">
                <div class="card-header bg-success text-white text-center py-3">
                    <h4 class="mb-0">Регистрация нового пользователя</h4>
                </div>
                <div class="card-body p-4">
                    <form action="register_logic.php" method="POST">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="lastName" class="form-label">Фамилия *</label>
                                <input type="text" class="form-control" id="lastName" name="lastName" placeholder="Введите фамилию" required>
                            </div>
                            <div class="col-md-6">
                                <label for="firstName" class="form-label">Имя *</label>
                                <input type="text" class="form-control" id="firstName" name="firstName" placeholder="Введите имя" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="middleName" class="form-label">Отчество</label>
                                <input type="text" class="form-control" id="middleName" name="middleName" placeholder="Введите отчество">
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Телефон *</label>
                                <input type="tel" class="form-control" id="phone" name="phone" placeholder="+7 (___) ___-__-__" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email адрес *</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="example@mail.ru" required>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="password" class="form-label">Пароль *</label>
                                <input type="password" minlength='8' class="form-control" id="password" name="password" placeholder="Не менее 8 символов" required>
                                <div class="form-text">Минимум 8 символов</div>
                            </div>
                            <div class="col-md-6">
                                <label for="confirmPassword" class="form-label">Подтвердите пароль *</label>
                                <input type="password" minlength='8' class="form-control" id="confirmPassword" name="confirmPassword" placeholder="Повторите пароль" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="address" class="form-label">Адрес доставки</label>
                            <textarea class="form-control" id="address" name="address" rows="2" placeholder="Город, улица, дом, квартира"></textarea>
                        </div>
                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="subscribe" name="subscribe" checked>
                                <label class="form-check-label" for="subscribe">
                                    Подписаться на новости и акции
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="agreeTerms" name="agreeTerms" required>
                                <label class="form-check-label" for="agreeTerms">
                                    Я согласен(а) с <a href="#" class="text-decoration-none">правилами пользования</a> и 
                                    <a href="#" class="text-decoration-none">политикой конфиденциальности</a> *
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="personalData" name="personalData" required>
                                <label class="form-check-label" for="personalData">
                                    Согласие на обработку персональных данных *
                                </label>
                            </div>
                        </div>
                        <div class="d-grid gap-2 mb-3">
                            <button type="submit" class="btn btn-success btn-lg">Зарегистрироваться</button>
                        </div>
                        <div class="text-center">
                            <p class="mb-0">Уже есть аккаунт? <a href="login.php" class="text-decoration-none">Войти</a></p>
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