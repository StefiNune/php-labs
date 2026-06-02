<?php
require_once __DIR__ . '/../config/database.php';

class User
{
    public static function getById(int $id)
    {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT id, nickname, email FROM users WHERE id = :id");
        $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
        $result = $stmt->execute();
        
        return $result->fetchArray(SQLITE3_ASSOC);
    }
}
?>