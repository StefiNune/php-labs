<?php
/**
 * Возвращает список записей для удаления
 * @param SQLite3 $db - подключение к БД
 * @return string HTML-код
 */
function getDeleteList($db) {
    $message = isset($_GET['deleted']) ? getDeletedMessage($db, $_GET['deleted']) : '';
    
    $result = $db->query("SELECT id, surname, name, lastname FROM contacts ORDER BY surname ASC, name ASC");
    
    $html = '<div class="delete-container">';
    $html .= '<h2>🗑️ Удаление записи</h2>';
    $html .= $message;
    $html .= '<div class="contact-list">';
    $html .= '<h3>Выберите запись для удаления:</h3>';
    $html .= '<ul>';
    
    while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
        $fullName = htmlspecialchars($row['surname'] . ' ' . substr($row['name'], 0, 1) . '. ' . substr($row['lastname'], 0, 1) . '.');
        $html .= "<li><a href='index.php?action=delete&delete_id={$row['id']}' class='delete-link' onclick='return confirm(\"Удалить запись \\\"{$fullName}\\\"?\")'>{$fullName}</a></li>";
    }
    
    $html .= '</ul></div></div>';
    
    return $html;
}

function deleteContact($db, $id) {
    // Получаем фамилию перед удалением
    $stmt = $db->prepare("SELECT surname FROM contacts WHERE id = :id");
    $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
    $row = $stmt->execute()->fetchArray(SQLITE3_ASSOC);
    $surname = $row['surname'];
    
    $stmt = $db->prepare("DELETE FROM contacts WHERE id = :id");
    $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
    $stmt->execute();
    
    $_SESSION['delete_surname'] = $surname;
}

function getDeletedMessage($db, $deletedId) {
    $surname = isset($_SESSION['delete_surname']) ? $_SESSION['delete_surname'] : '';
    unset($_SESSION['delete_surname']);
    
    if ($surname) {
        return '<div class="success-message">🗑️ Запись с фамилией "' . htmlspecialchars($surname) . '" удалена</div>';
    }
    return '';
}
?>