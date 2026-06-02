<?php
require_once __DIR__ . '/../config/database.php';

class Article
{
    /**
     * Получить все статьи с авторами
     */
    public static function getAllWithAuthors(): array
    {
        $db = Database::getConnection();
        $result = $db->query("
            SELECT articles.*, users.nickname as author_name 
            FROM articles 
            JOIN users ON articles.user_id = users.id 
            ORDER BY articles.created_at DESC
        ");
        
        $articles = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $articles[] = $row;
        }
        return $articles;
    }
    
    /**
     * Получить статью по ID с автором
     */
    public static function getByIdWithAuthor(int $id)
    {
        $db = Database::getConnection();
        $stmt = $db->prepare("
            SELECT articles.*, users.nickname as author_name 
            FROM articles 
            JOIN users ON articles.user_id = users.id 
            WHERE articles.id = :id
        ");
        $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
        $result = $stmt->execute();
        
        return $result->fetchArray(SQLITE3_ASSOC);
    }
    
    /**
     * Получить статью по ID (без автора)
     */
    public static function getById(int $id)
    {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM articles WHERE id = :id");
        $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
        $result = $stmt->execute();
        
        return $result->fetchArray(SQLITE3_ASSOC);
    }
    
    /**
     * Обновить статью
     */
    public static function update(int $id, string $title, string $content): bool
    {
        $db = Database::getConnection();
        $stmt = $db->prepare("UPDATE articles SET title = :title, content = :content WHERE id = :id");
        $stmt->bindValue(':title', $title, SQLITE3_TEXT);
        $stmt->bindValue(':content', $content, SQLITE3_TEXT);
        $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
        
        return $stmt->execute() !== false;
    }
}
?>