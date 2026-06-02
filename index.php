<?php
header('Content-Type: text/html; charset=utf-8');

// Автозагрузка классов
spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/controllers/' . $class . '.php',
        __DIR__ . '/models/' . $class . '.php',
    ];
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

// Подключение к БД для счётчика статей
require_once __DIR__ . '/config/database.php';

$requestUri = $_SERVER['REQUEST_URI'];
$requestUri = strtok($requestUri, '?');
$requestUri = urldecode($requestUri);

// РОУТЫ ДЛЯ СТАТЕЙ 
// Редактирование статьи /article/{id}/edit
if (preg_match('#^/article/(\d+)/edit$#', $requestUri, $matches)) {
    $id = (int)$matches[1];
    $controller = new ArticlesController();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $controller->update($id);
    } else {
        $controller->edit($id);
    }
    exit;
}

// Просмотр одной статьи /article/{id}
if (preg_match('#^/article/(\d+)$#', $requestUri, $matches)) {
    $id = (int)$matches[1];
    $controller = new ArticlesController();
    $controller->show($id);
    exit;
}

// Главная страница (список статей)
if ($requestUri === '/' || $requestUri === '/index.php') {
    $controller = new ArticlesController();
    $controller->index();
    exit;
}

// ДИНАМИЧЕСКИЕ СТРАНИЦЫ 
// Приветствие /hello/Имя
if (preg_match('#^/hello/(.+)$#u', $requestUri, $matches)) {
    $name = htmlspecialchars(trim($matches[1]));
    $title = "Приветствие";
    ob_start();
    include __DIR__ . '/views/pages/hello.php';
    $content = ob_get_clean();
    include __DIR__ . '/main.php';
    exit;
}

// Прощание /bye/Имя
if (preg_match('#^/bye/(.+)$#u', $requestUri, $matches)) {
    $name = htmlspecialchars(trim($matches[1]));
    $title = "Прощание";
    ob_start();
    include __DIR__ . '/views/pages/bye.php';
    $content = ob_get_clean();
    include __DIR__ . '/main.php';
    exit;
}

// СТАТИЧЕСКИЕ СТРАНИЦЫ 
// Обо мне
if ($requestUri === '/about-me') {
    $title = "Обо мне";
    ob_start();
    include __DIR__ . '/views/pages/about.php';
    $content = ob_get_clean();
    include __DIR__ . '/main.php';
    exit;
}

// Калькулятор
if ($requestUri === '/calculator') {
    $title = "Калькулятор";
    ob_start();
    include __DIR__ . '/views/pages/calculator.php';
    $content = ob_get_clean();
    include __DIR__ . '/main.php';
    exit;
}

// Вычисление для калькулятора (AJAX)
if ($requestUri === '/calculator/calculate' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $expr = $_POST['expression'] ?? '';
    header('Content-Type: application/json');
    try {
        $result = eval('return ' . $expr . ';');
        echo json_encode(['result' => $result]);
    } catch (Throwable $e) {
        echo json_encode(['error' => 'Ошибка']);
    }
    exit;
}

//  ООП ПРИМЕРЫ 
// Прямой доступ к файлам в папке oop/
if (strpos($requestUri, '/oop/') === 0) {
    $file = __DIR__ . $requestUri;
    if (file_exists($file) && pathinfo($file, PATHINFO_EXTENSION) === 'php') {
        include $file;
    } else {
        http_response_code(404);
        echo "404 - Файл не найден: " . htmlspecialchars($requestUri);
    }
    exit;
}

// 404
http_response_code(404);
$title = "404";
ob_start();
echo '<div class="error-message"><h2>404 - Страница не найдена</h2><p><a href="/">← На главную</a></p></div>';
$content = ob_get_clean();
include __DIR__ . '/main.php';
?>