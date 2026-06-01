<?php
/**
 * Фронт-контроллер
 * Обрабатывает все запросы и маршрутизирует их к соответствующим экшнам
 */

// Устанавливаем кодировку для работы с UTF-8
header('Content-Type: text/html; charset=utf-8');

// Получаем URI из запроса
$requestUri = $_SERVER['REQUEST_URI'];

// Убираем GET-параметры, если они есть
$requestUri = strtok($requestUri, '?');

// Декодируем URL (для кириллицы)
$requestUri = urldecode($requestUri);

// Определяем роуты
$routes = [
    '/' => ['controller' => 'BlogController', 'action' => 'index'],
    '/about-me' => ['controller' => 'BlogController', 'action' => 'about'],
];

// Обработка динамического роута /bye/$name (поддержка кириллицы и латиницы)
if (preg_match('#^/bye/(.+)$#u', $requestUri, $matches)) {
    $name = trim($matches[1]);
    if (!empty($name)) {
        $controller = new BlogController();
        $controller->sayBye($name);
        exit;
    }
}

// Проверяем, есть ли такой роут в статических маршрутах
if (isset($routes[$requestUri])) {
    $route = $routes[$requestUri];
    $controllerName = $route['controller'];
    $actionName = $route['action'];
    
    $controller = new $controllerName();
    $controller->$actionName();
} else {
    // Страница не найдена
    http_response_code(404);
    echo "404 - Страница не найдена";
}

/**
 * Контроллер блога
 */
class BlogController
{
    /**
     * Главная страница со списком статей
     */
    public function index(): void
    {
        $articles = [
            ['title' => 'Статья 1', 'content' => 'Всем привет, это текст первой статьи'],
            ['title' => 'Статья 2', 'content' => 'Всем привет, это текст второй статьи'],
            ['title' => 'Статья 3', 'content' => 'Это третья статья, добавленная через PHP'],
        ];
        
        $this->render('index', ['articles' => $articles]);
    }
    
    /**
     * Страница "Обо мне"
     */
    public function about(): void
    {
        $aboutText = "Привет! Я разработчик PHP. Этот блог создан в рамках изучения роутинга и MVC.";
        
        $this->render('about', ['aboutText' => $aboutText]);
    }
    
    /**
     * Экшн для прощания
     * @param string $name - имя пользователя
     */
    public function sayBye(string $name): void
    {
        $message = "Пока, {$name}!";
        $this->render('bye', ['message' => $message, 'name' => $name]);
    }
    
    /**
     * Рендеринг страницы с использованием шаблона main.php
     * @param string $view - имя вьюхи
     * @param array $data - данные для передачи во вьюху
     */
    private function render(string $view, array $data = []): void
    {
        // Извлекаем данные в переменные
        extract($data);
        
        // Буферизация вывода контента
        ob_start();
        
        switch ($view) {
            case 'index':
                ?>
                <h2>Последние статьи</h2>
                <?php foreach ($articles as $article): ?>
                    <h2><?php echo htmlspecialchars($article['title']); ?></h2>
                    <p><?php echo htmlspecialchars($article['content']); ?></p>
                    <hr>
                <?php endforeach; ?>
                <?php
                break;
                
            case 'about':
                ?>
                <h2>Обо мне</h2>
                <p><?php echo htmlspecialchars($aboutText); ?></p>
                <p>Я изучаю PHP и создаю веб-приложения с использованием роутинга и MVC.</p>
                <?php
                break;
                
            case 'bye':
                ?>
                <h2>До свидания!</h2>
                <p style="font-size: 28px; font-weight: bold; color: #4a7c5c;"><?php echo htmlspecialchars($message); ?></p>
                <p>Приходите ещё на <a href="/">главную страницу</a>!</p>
                <?php
                break;
        }
        
        $content = ob_get_clean();
        
        // Подключаем основной шаблон
        include 'main.php';
    }
}
?>