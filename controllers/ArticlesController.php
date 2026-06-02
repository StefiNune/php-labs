<?php
require_once __DIR__ . '/../models/Article.php';

class ArticlesController
{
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
            <a href="/" class="back-link">← Назад к списку статей</a>
        </div>
        <?php
        $content = ob_get_clean();
        $title = htmlspecialchars($article['title']);
        include __DIR__ . '/../main.php';
    }
}
?>