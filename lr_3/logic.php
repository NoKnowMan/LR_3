<?php 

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

// Если это AJAX-запрос (POST) - возвращаем только таблицу
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $sql = "SELECT s.*, t.name as type_name 
            FROM semena s 
            LEFT JOIN types t ON s.type_id = t.id ";
    
    $whereConditions = [];
    $params = [];

    // Обработка фильтра по цене "от"
    if (!empty($_POST['price_from']) && is_numeric($_POST['price_from'])) {
        $whereConditions[] = 's.price >= :min_price';
        $params[':min_price'] = $_POST['price_from'];
    }

    // Обработка фильтра по цене "до"
    if (!empty($_POST['price_to']) && is_numeric($_POST['price_to'])) {
        $whereConditions[] = 's.price <= :max_price';
        $params[':max_price'] = $_POST['price_to'];
    }

    // Обработка фильтра по типу
    if (!empty($_POST['type'])) {
        $whereConditions[] = 's.type_id = :type';
        $params[':type'] = $_POST['type'];
    }

    // Обработка фильтра по описанию
    if (!empty($_POST['description'])) {
        $whereConditions[] = 's.description LIKE :description';
        $params[':description'] = '%' . $_POST['description'] . '%';
    }

    // Обработка фильтра по наименованию
    if (!empty($_POST['name'])) {
        $whereConditions[] = 's.name LIKE :name';
        $params[':name'] = '%' . $_POST['name'] . '%';
    }

    // Добавляем WHERE если есть условия
    if (!empty($whereConditions)) {
        $sql .= 'WHERE ' . implode(' AND ', $whereConditions);
    }

    $sql .= ' ORDER BY s.id';
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($records) == 0) {
    	echo '<br><h6 class="text-center">Нет результатов.</h6>';
    }
    // Выводим только таблицу для AJAX
    foreach ($records as $index => $row): ?>
        <div class="row border-bottom py-3 align-items-center <?php if ($row['id'] % 2 == 0) {echo 'bg-dark';}; ?> bg-opacity-10">
            <div class="col-2">
                <div class="d-flex align-items-center justify-content-center">
                    <?php if (isset($_COOKIE['uid'])): ?>
                    <img src="<?php echo htmlspecialchars($row['img_path']); ?>" 
                                             alt="<?php echo htmlspecialchars($row['name']); ?>" 
                                             class="product-img"
                                             style='height: 250px;'>
                    <?php else: ?>
                        <a href="login.php">
                            <img src="img/block.jpg" 
                                 alt="Нету :(" 
                                 class="product-img"
                                 style='height: 250px;'>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-2"><?php echo htmlspecialchars($row['name']); ?></div>
            <div class="col-2"><?php echo htmlspecialchars($row['type_name'] ?? 'Не указан'); ?></div>
            <div class="col-3"><?php echo htmlspecialchars($row['description']); ?></div>
            <div class="col-1 text-center"><?php echo htmlspecialchars($row['price']); ?> ₽</div>
        </div>
    <?php endforeach;
    
    exit; // Завершаем выполнение после вывода таблицы
}

// Если это обычный GET-запрос - готовим данные для первоначальной загрузки
else {
    $sql = "SELECT s.*, t.name as type_name 
            FROM semena s 
            LEFT JOIN types t ON s.type_id = t.id 
            ORDER BY s.id";
    
    $stmt = $pdo->query($sql);
    $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Получаем min и max цены для плейсхолдеров
    $prices = array_column($records, 'price');
}
?>