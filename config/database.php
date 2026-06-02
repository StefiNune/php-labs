<?php
class Database
{
    private static ?SQLite3 $connection = null;
    
    public static function getConnection(): SQLite3
    {
        if (self::$connection === null) {
            $dbPath = __DIR__ . '/../database.sqlite';
            
            try {
                self::$connection = new SQLite3($dbPath);
                self::$connection->exec("PRAGMA foreign_keys = ON");
                self::initTables();
            } catch (Exception $e) {
                die("Ошибка подключения к БД: " . $e->getMessage());
            }
        }
        
        return self::$connection;
    }
    
    private static function initTables(): void
    {
        $db = self::$connection;
        
        $db->exec("CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nickname TEXT NOT NULL,
            email TEXT NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )");
        
        $db->exec("CREATE TABLE IF NOT EXISTS articles (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            content TEXT NOT NULL,
            user_id INTEGER NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )");
        
        $result = $db->query("SELECT COUNT(*) as count FROM users");
        $count = $result->fetchArray(SQLITE3_ASSOC)['count'];
        
        if ($count == 0) {
            $db->exec("INSERT INTO users (nickname, email) VALUES 
                ('admin', 'admin@blog.com'),
                ('anna_writer', 'anna@blog.com'),
                ('petr_author', 'petr@blog.com')");
            
            $db->exec("INSERT INTO articles (title, content, user_id) VALUES 
                ('Статья 1: Введение в PHP', 'Всем привет, это текст первой статьи. Здесь мы изучаем основы PHP и роутинга.', 1),
                ('Статья 2: Работа с базами данных', 'Всем привет, это текст второй статьи. Учимся работать с SQLite в PHP.', 2),
                ('Статья 3: MVC паттерн', 'Это третья статья, добавленная через PHP. Рассказываем про Model-View-Controller.', 3)");
        }
    }
}
?>