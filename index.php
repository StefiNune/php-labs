<?php
require_once __DIR__ . '/database.php';

// Инициализация сессии для хранения использованных hashtag-ов
if (!isset($_SESSION['used_hashtags'])) {
    $_SESSION['used_hashtags'] = [];
}

// Получаем список всех hashtag-ов из БД для выпадающего списка
$stmt = $pdo->query("SELECT id, name FROM hashtags ORDER BY name");
$allHashtags = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Получаем сохранённые сообщения (для отображения истории)
$stmt = $pdo->prepare("
    SELECT m.*, h.name as hashtag_name, u.name as user_name 
    FROM messages m
    JOIN hashtags h ON m.hashtag_id = h.id
    JOIN users u ON m.user_id = u.id
    ORDER BY m.created_at DESC
    LIMIT 20
");
$stmt->execute();
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Обработка формы добавления сообщения
$success = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_message'])) {
    $hashtag_id = (int)$_POST['hashtag_id'];
    $description = trim($_POST['description']);
    $is_saved = isset($_POST['is_saved']) ? 1 : 0;
    $user_id = 1; // Временный пользователь
    
    if (empty($description)) {
        $error = "Введите описание сообщения";
    } else {
        try {
            // Получаем имя hashtag-а
            $stmt = $pdo->prepare("SELECT name FROM hashtags WHERE id = ?");
            $stmt->execute([$hashtag_id]);
            $hashtag = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Сохраняем hashtag в сессию (для выпадающего списка в следующий раз)
            if (!in_array($hashtag['name'], $_SESSION['used_hashtags'])) {
                $_SESSION['used_hashtags'][] = $hashtag['name'];
            }
            
            // Сохраняем сообщение в БД
            $stmt = $pdo->prepare("
                INSERT INTO messages (hashtag_id, user_id, description, is_saved, created_at)
                VALUES (?, ?, ?, ?, DATETIME('now'))
            ");
            $stmt->execute([$hashtag_id, $user_id, $description, $is_saved]);
            
            $success = "Сообщение успешно добавлено!";
            
            // Обновляем список сообщений
            $stmt = $pdo->prepare("
                SELECT m.*, h.name as hashtag_name, u.name as user_name 
                FROM messages m
                JOIN hashtags h ON m.hashtag_id = h.id
                JOIN users u ON m.user_id = u.id
                ORDER BY m.created_at DESC
                LIMIT 20
            ");
            $stmt->execute();
            $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            $error = "Ошибка при добавлении сообщения: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>#сортер - Хэштег сортер</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="header">
    <img class="logo" src="logo.png" alt="Московский Политех">
    <span>#сортер — Хэштег сортер</span>
</header>

<main class="main">
    <div class="card">
        <h1>📝 Добавить новое сообщение</h1>
        
        <?php if ($success): ?>
            <div class="success-message">✅ <?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="error-message">❌ <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>🔖 Выберите хэштег</label>
                <select name="hashtag_id" id="hashtag_select" required>
                    <option value="">-- Выберите хэштег --</option>
                    <?php foreach ($allHashtags as $hashtag): ?>
                        <option value="<?php echo $hashtag['id']; ?>">
                            #<?php echo htmlspecialchars($hashtag['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>📚 Область знаний</label>
                <div id="field_display" style="padding: 10px; background: #f0eaf5; border-radius: 12px; color: #6b5a7e;">
                    Выберите хэштег
                </div>
            </div>
            
            <div class="form-group">
                <label>💬 Текст сообщения</label>
                <textarea name="description" rows="5" placeholder="Введите ваше сообщение..." required></textarea>
            </div>
            
            <div class="form-group">
                <label>
                    <input type="checkbox" name="is_saved" value="1">
                    🔒 Сохранить как личное (не показывать другим)
                </label>
            </div>
            
            <button type="submit" name="add_message" class="submit-btn">📤 Отправить сообщение</button>
        </form>
        
        <div class="messages-list">
            <h3>📋 Последние сообщения</h3>
            <?php if (empty($messages)): ?>
                <p style="color: #9a8aaa; text-align: center;">Нет добавленных сообщений</p>
            <?php else: ?>
                <?php foreach ($messages as $msg): ?>
                    <div class="message-item">
                        <strong>#<?php echo htmlspecialchars($msg['hashtag_name']); ?></strong>
                        <?php if ($msg['is_saved']): ?>
                            <span style="color: #2e7d32;">🔒 Личное</span>
                        <?php endif; ?>
                        <p><?php echo nl2br(htmlspecialchars($msg['description'])); ?></p>
                        <div class="message-meta">
                            👤 <?php echo htmlspecialchars($msg['user_name']); ?> | 
                            📅 <?php echo date('d.m.Y H:i', strtotime($msg['created_at'])); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</main>

<footer class="footer">
    © 2026 #сортер | Хэштег сортер | задание для самостоятельной работы
</footer>

<script>
    // Массив связей hashtag -> область знаний
    const hashtagFields = {
        <?php
        $stmt = $pdo->query("
            SELECT h.name as hashtag, f.name as field 
            FROM hashtag_field hf
            JOIN hashtags h ON hf.hashtag_id = h.id
            JOIN fields f ON hf.field_id = f.id
        ");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo '"' . $row['hashtag'] . '": "' . $row['field'] . '",';
        }
        ?>
    };
    
    const hashtagSelect = document.getElementById('hashtag_select');
    const fieldDisplay = document.getElementById('field_display');
    
    function updateFieldDisplay() {
        const selectedOption = hashtagSelect.options[hashtagSelect.selectedIndex];
        const hashtagName = selectedOption.text.replace('#', '');
        
        if (hashtagSelect.value && hashtagFields[hashtagName]) {
            fieldDisplay.innerHTML = '📖 ' + hashtagFields[hashtagName];
            fieldDisplay.style.background = '#e8f5e9';
            fieldDisplay.style.color = '#2e7d32';
        } else if (hashtagSelect.value) {
            fieldDisplay.innerHTML = '❓ Область знаний не определена';
            fieldDisplay.style.background = '#ffebee';
            fieldDisplay.style.color = '#c62828';
        } else {
            fieldDisplay.innerHTML = 'Выберите хэштег';
            fieldDisplay.style.background = '#f0eaf5';
            fieldDisplay.style.color = '#6b5a7e';
        }
    }
    
    hashtagSelect.addEventListener('change', updateFieldDisplay);
</script>

</body>
</html>