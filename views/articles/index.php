<h2>📖 Последние статьи</h2>
<?php foreach ($articles as $article): ?>
    <div class="article-preview">
        <h2><a href="/article/<?php echo $article['id']; ?>">
            <?php echo htmlspecialchars($article['title']); ?>
        </a></h2>
        <p><?php echo htmlspecialchars(substr($article['content'], 0, 150)) . '...'; ?></p>
        <div class="author">
            ✍️ Автор: <?php echo htmlspecialchars($article['author_name']); ?> | 
            📅 <?php echo date('d.m.Y', strtotime($article['created_at'])); ?>
        </div>
        <hr>
    </div>
<?php endforeach; ?>