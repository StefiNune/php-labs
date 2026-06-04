<?php
// setup.php - запустить один раз для создания БД
$dbPath = __DIR__ . '/database.sqlite';

try {
    // Удаляем старую БД, если есть
    if (file_exists($dbPath)) {
        unlink($dbPath);
        echo "Старая база данных удалена\n";
    }
    
    // Создаём новое подключение
    $pdo = new PDO("sqlite:$dbPath");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("PRAGMA foreign_keys = ON");
    
    echo "База данных создана: " . $dbPath . "\n\n";
    
    // ========== СОЗДАНИЕ ТАБЛИЦ ==========
    
    $pdo->exec("CREATE TABLE users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        email TEXT NOT NULL UNIQUE,
        password TEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    echo "✓ Таблица users создана\n";
    
    $pdo->exec("CREATE TABLE channels (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        description TEXT,
        likes INTEGER DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    echo "✓ Таблица channels создана\n";
    
    $pdo->exec("CREATE TABLE fields (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        description TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    echo "✓ Таблица fields создана\n";
    
    $pdo->exec("CREATE TABLE hashtags (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL UNIQUE,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    echo "✓ Таблица hashtags создана\n";
    
    $pdo->exec("CREATE TABLE hashtag_field (
        hashtag_id INTEGER NOT NULL,
        field_id INTEGER NOT NULL,
        PRIMARY KEY (hashtag_id, field_id),
        FOREIGN KEY (hashtag_id) REFERENCES hashtags(id) ON DELETE CASCADE,
        FOREIGN KEY (field_id) REFERENCES fields(id) ON DELETE CASCADE
    )");
    echo "✓ Таблица hashtag_field создана\n";
    
    $pdo->exec("CREATE TABLE messages (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        hashtag_id INTEGER NOT NULL,
        user_id INTEGER NOT NULL,
        channel_id INTEGER,
        description TEXT NOT NULL,
        is_saved BOOLEAN DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (hashtag_id) REFERENCES hashtags(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (channel_id) REFERENCES channels(id) ON DELETE SET NULL
    )");
    echo "✓ Таблица messages создана\n";
    
    // ========== ВСТАВКА НАЧАЛЬНЫХ ДАННЫХ ==========
    
    $pdo->exec("INSERT INTO fields (id, name, description) VALUES 
        (1, 'Кулинария', 'Рецепты, приготовление пищи, кулинарные советы'),
        (2, 'Программирование', 'Код, алгоритмы, языки программирования'),
        (3, 'Спорт', 'Тренировки, упражнения, спортивные новости'),
        (4, 'Музыка', 'Ноты, инструменты, музыкальная теория'),
        (5, 'Искусство', 'Рисование, живопись, творчество')");
    echo "✓ Добавлены области знаний\n";
    
    $pdo->exec("INSERT INTO hashtags (id, name) VALUES 
        (1, 'cake'),
        (2, 'recipe'),
        (3, 'coding'),
        (4, 'php'),
        (5, 'gym'),
        (6, 'running'),
        (7, 'guitar'),
        (8, 'drawing')");
    echo "✓ Добавлены хэштеги\n";
    
    $pdo->exec("INSERT INTO hashtag_field (hashtag_id, field_id) VALUES
        (1, 1), (2, 1), (3, 2), (4, 2), (5, 3), (6, 3), (7, 4), (8, 5)");
    echo "✓ Добавлены связи хэштегов и областей знаний\n";
    
    $pdo->exec("INSERT INTO users (id, name, email, password) VALUES 
        (1, 'Администратор', 'admin@example.com', 'password123')");
    echo "✓ Добавлен тестовый пользователь\n";
    
    echo "\n✅ База данных успешно создана и заполнена!\n";
    echo "Файл БД: " . realpath($dbPath) . "\n";
    
} catch (PDOException $e) {
    echo "❌ Ошибка: " . $e->getMessage() . "\n";
}
?>