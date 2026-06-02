<div class="edit-form">
    <h2>✏️ Редактирование статьи</h2>
    
    <?php if (isset($_GET['error'])): ?>
        <div class="error-message">❌ <?php echo htmlspecialchars($_GET['error']); ?></div>
    <?php endif; ?>
    
    <form method="POST">
        <div class="form-group">
            <label for="title">Заголовок</label>
            <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($article['title']); ?>" required>
        </div>
        <div class="form-group">
            <label for="content">Содержание</label>
            <textarea id="content" name="content" rows="12" required><?php echo htmlspecialchars($article['content']); ?></textarea>
        </div>
        <button type="submit" class="submit-btn">💾 Сохранить</button>
        <a href="/article/<?php echo $article['id']; ?>" class="cancel-link">Отмена</a>
    </form>
</div>