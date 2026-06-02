<?php
require_once __DIR__ . '/../models/Article.php';

class ArticlesController
{
    public function index(): void
    {
        $articles = Article::getAllWithAuthors();
        $title = "Главная страница";
        ob_start();
        include __DIR__ . '/../views/articles/index.php';
        $content = ob_get_clean();
        include __DIR__ . '/../main.php';
    }
    
    public function show(int $id): void
    {
        $article = Article::getByIdWithAuthor($id);
        if (!$article) {
            http_response_code(404);
            $title = "404";
            ob_start();
            echo '<div class="error-message"><h2>404 - Статья не найдена</h2><a href="/">← На главную</a></div>';
            $content = ob_get_clean();
            include __DIR__ . '/../main.php';
            return;
        }
        $title = htmlspecialchars($article['title']);
        ob_start();
        include __DIR__ . '/../views/articles/show.php';
        $content = ob_get_clean();
        include __DIR__ . '/../main.php';
    }
    
    public function edit(int $id): void
    {
        $article = Article::getById($id);
        if (!$article) {
            http_response_code(404);
            $title = "404";
            ob_start();
            echo '<div class="error-message"><h2>404 - Статья не найдена</h2><a href="/">← На главную</a></div>';
            $content = ob_get_clean();
            include __DIR__ . '/../main.php';
            return;
        }
        $title = "Редактирование: " . htmlspecialchars($article['title']);
        ob_start();
        include __DIR__ . '/../views/articles/edit.php';
        $content = ob_get_clean();
        include __DIR__ . '/../main.php';
    }
    
    public function update(int $id): void
    {
        $title = $_POST['title'] ?? '';
        $content = $_POST['content'] ?? '';
        
        if (empty($title) || empty($content)) {
            header('Location: /article/' . $id . '/edit?error=Заполните все поля');
            exit;
        }
        
        $result = Article::update($id, $title, $content);
        
        if ($result) {
            header('Location: /article/' . $id . '?success=Статья обновлена');
        } else {
            header('Location: /article/' . $id . '/edit?error=Ошибка при обновлении');
        }
        exit;
    }
}
?>