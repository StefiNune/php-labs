<?php
// Устанавливаем кодировку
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

// Получаем URI
$requestUri = $_SERVER['REQUEST_URI'];
$requestUri = strtok($requestUri, '?');
$requestUri = urldecode($requestUri);

// ========== НОВЫЙ РОУТ ДЛЯ РЕДАКТИРОВАНИЯ ==========
// Роут /article/{id}/edit
if (preg_match('#^/article/(\d+)/edit$#', $requestUri, $matches)) {
    $id = (int)$matches[1];
    $controller = new ArticlesController();
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Обработка отправки формы
        $controller->update($id);
    } else {
        // Показ формы редактирования
        $controller->edit($id);
    }
    exit;
}

// ========== СТАРЫЕ РОУТЫ ==========
// Роут /articles/show/{id}
if (preg_match('#^/articles/show/(\d+)$#', $requestUri, $matches)) {
    $id = (int)$matches[1];
    $controller = new ArticlesController();
    $controller->show($id);
    exit;
}

// Роут / (главная)
if ($requestUri === '/' || $requestUri === '/index.php') {
    $controller = new ArticlesController();
    $controller->index();
    exit;
}

// Роут /about-me
if ($requestUri === '/about-me') {
    $content = '
        <div class="about-page">
            <h2>Обо мне</h2>
            <p>Привет! Я разработчик PHP. Этот блог создан в рамках изучения роутинга и MVC.</p>
            <p>Здесь вы найдёте интересные статьи о программировании и веб-разработке.</p>
            <p><a href="/">← Вернуться на главную</a></p>
        </div>';
    $title = "Обо мне";
    include 'main.php';
    exit;
}

// Роут /bye/{name}
if (preg_match('#^/bye/(.+)$#u', $requestUri, $matches)) {
    $name = htmlspecialchars(trim($matches[1]));
    $content = '
        <div class="bye-message">
            <h2>До свидания!</h2>
            <p>Пока, ' . $name . '!</p>
            <p><a href="/">← Вернуться на главную</a></p>
        </div>';
    $title = "Прощание";
    include 'main.php';
    exit;
}

// Роут /hello/{name}
if (preg_match('#^/hello/(.+)$#u', $requestUri, $matches)) {
    $name = htmlspecialchars(trim($matches[1]));
    $content = '
        <div class="hello-message">
            <h2>Приветствие!</h2>
            <p>Привет, ' . $name . '! Добро пожаловать на мой блог.</p>
            <p><a href="/">← Вернуться на главную</a></p>
        </div>';
    $title = "Страница приветствия";
    include 'main.php';
    exit;
}

// 404
http_response_code(404);
$content = '
    <div class="error-message">
        <h2>404 - Страница не найдена</h2>
        <p>Запрашиваемая страница не существует.</p>
        <p><a href="/">← Вернуться на главную</a></p>
    </div>';
$title = "404";
include 'main.php';
?>