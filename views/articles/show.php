<div class="article-full">
    <h2><?php echo htmlspecialchars($article['title']); ?></h2>
    <div class="author">
        ✍️ Автор: <?php echo htmlspecialchars($article['author_name']); ?> | 
        📅 <?php echo date('d.m.Y H:i', strtotime($article['created_at'])); ?>
    </div>
    <div class="article-content">
        <p><?php echo nl2br(htmlspecialchars($article['content'])); ?></p>
    </div>
    <hr>
    <a href="/article/<?php echo $article['id']; ?>/edit" class="edit-link">✏️ Редактировать статью</a><br>
    <a href="/" class="back-link">← Назад к списку</a>
</div>