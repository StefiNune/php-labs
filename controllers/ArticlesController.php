<?php
require_once __DIR__ . '/../models/Article.php';
require_once __DIR__ . '/../models/User.php';

class ArticlesController
{
    /**
     * Главная страница со списком статей
     */
    public function index(): void
    {
        $articles = Article::getAllWithAuthors();
        
        ob_start();
        ?>
        <h2>Последние статьи</h2>
        <?php foreach ($articles as $article): ?>
            <div class="article-preview">
                <h2>
                    <a href="/articles/show/<?php echo $article['id']; ?>">
                        <?php echo htmlspecialchars($article['title']); ?>
                    </a>
                </h2>
                <p><?php echo htmlspecialchars(substr($article['content'], 0, 150)) . '...'; ?></p>
                <div class="author">
                    Автор: <?php echo htmlspecialchars($article['author_name']); ?> | 
                    <?php echo date('d.m.Y', strtotime($article['created_at'])); ?>
                </div>
                <hr>
            </div>
        <?php endforeach; ?>
        <?php
        $content = ob_get_clean();
        $title = "Главная страница";
        include __DIR__ . '/../main.php';
    }
    
    /**
     * Просмотр одной статьи
     */
    public function show(int $id): void
    {
        $article = Article::getByIdWithAuthor($id);
        
        if (!$article) {
            http_response_code(404);
            $content = '<div class="error-message"><h2>404 - Статья не найдена</h2><p><a href="/">← На главную</a></p></div>';
            $title = "404";
            include __DIR__ . '/../main.php';
            return;
        }
        
        ob_start();
        ?>
        <div class="article-full">
            <h2><?php echo htmlspecialchars($article['title']); ?></h2>
            <div class="author">
                Автор: <?php echo htmlspecialchars($article['author_name']); ?> | 
                <?php echo date('d.m.Y H:i', strtotime($article['created_at'])); ?>
            </div>
            <div class="article-content">
                <p><?php echo nl2br(htmlspecialchars($article['content'])); ?></p>
            </div>
            <hr>
            <a href="/article/<?php echo $id; ?>/edit" class="edit-link">✏️ Редактировать статью</a><br>
            <a href="/" class="back-link">← Назад к списку статей</a>
        </div>
        <?php
        $content = ob_get_clean();
        $title = htmlspecialchars($article['title']);
        include __DIR__ . '/../main.php';
    }
    
    /**
     * Форма редактирования статьи (GET)
     */
    public function edit(int $id): void
    {
        $article = Article::getById($id);
        
        if (!$article) {
            http_response_code(404);
            $content = '<div class="error-message"><h2>404 - Статья не найдена</h2><p><a href="/">← На главную</a></p></div>';
            $title = "404";
            include __DIR__ . '/../main.php';
            return;
        }
        
        ob_start();
        ?>
        <div class="edit-form">
            <h2>Редактирование статьи</h2>
            
            <form method="POST" action="/article/<?php echo $id; ?>/edit">
                <div class="form-group">
                    <label for="title">Заголовок статьи</label>
                    <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($article['title']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="content">Содержание статьи</label>
                    <textarea id="content" name="content" rows="10" required><?php echo htmlspecialchars($article['content']); ?></textarea>
                </div>
                
                <button type="submit" class="submit-btn">Сохранить изменения</button>
                <a href="/articles/show/<?php echo $id; ?>" class="cancel-link">Отмена</a>
            </form>
        </div>
        <?php
        $content = ob_get_clean();
        $title = "Редактирование: " . htmlspecialchars($article['title']);
        include __DIR__ . '/../main.php';
    }
    
    /**
     * Обновление статьи (POST)
     */
    public function update(int $id): void
    {
        $title = $_POST['title'] ?? '';
        $content = $_POST['content'] ?? '';
        
        if (empty($title) || empty($content)) {
            // Ошибка - перенаправляем обратно с сообщением
            header('Location: /article/' . $id . '/edit?error=Заполните все поля');
            exit;
        }
        
        $result = Article::update($id, $title, $content);
        
        if ($result) {
            header('Location: /articles/show/' . $id . '?success=Статья успешно обновлена');
        } else {
            header('Location: /article/' . $id . '/edit?error=Ошибка при обновлении статьи');
        }
        exit;
    }
}
?>