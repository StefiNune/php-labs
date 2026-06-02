<?php
require_once __DIR__ . '/../config/database.php';

class Article
{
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
}
?>