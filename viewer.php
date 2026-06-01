<?php
/**
 * Выводит содержимое базы данных с пагинацией и сортировкой
 * @param SQLite3 $db - подключение к БД
 * @param string $sort - тип сортировки (id, surname, birth_date)
 * @param int $page - номер страницы
 * @return string HTML-код таблицы и пагинации
 */
function getViewerContent($db, $sort = 'id', $page = 1) {
    $recordsPerPage = 10;
    $offset = ($page - 1) * $recordsPerPage;
    
    // Определяем поле сортировки
    switch ($sort) {
        case 'surname':
            $orderBy = 'surname ASC, name ASC';
            break;
        case 'birth_date':
            $orderBy = 'birth_date ASC';
            break;
        default:
            $orderBy = 'id ASC';
    }
    
    // Подсчёт общего количества записей
    $countResult = $db->query("SELECT COUNT(*) as count FROM contacts");
    $totalRecords = $countResult->fetchArray(SQLITE3_ASSOC)['count'];
    $totalPages = ceil($totalRecords / $recordsPerPage);
    
    // Получение записей для текущей страницы
    $stmt = $db->prepare("SELECT * FROM contacts ORDER BY {$orderBy} LIMIT :limit OFFSET :offset");
    $stmt->bindValue(':limit', $recordsPerPage, SQLITE3_INTEGER);
    $stmt->bindValue(':offset', $offset, SQLITE3_INTEGER);
    $result = $stmt->execute();
    
    // Построение таблицы
    $html = '<div class="table-container">';
    $html .= '<table class="contacts-table">';
    $html .= '<thead>';
    $html .= '<tr><th>№</th><th>Фамилия</th><th>Имя</th><th>Отчество</th><th>Пол</th><th>Дата рождения</th><th>Телефон</th><th>Адрес</th><th>Email</th><th>Комментарий</th></tr>';
    $html .= '</thead><tbody>';
    
    $rowNum = $offset + 1;
    while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
        $html .= '<tr>';
        $html .= "<td>{$rowNum}</td>";
        $html .= "<td>" . htmlspecialchars($row['surname']) . "</td>";
        $html .= "<td>" . htmlspecialchars($row['name']) . "</td>";
        $html .= "<td>" . htmlspecialchars($row['lastname']) . "</td>";
        $html .= "<td>" . htmlspecialchars($row['gender']) . "</td>";
        $html .= "<td>" . htmlspecialchars($row['birth_date']) . "</td>";
        $html .= "<td>" . htmlspecialchars($row['phone']) . "</td>";
        $html .= "<td>" . htmlspecialchars($row['address']) . "</td>";
        $html .= "<td>" . htmlspecialchars($row['email']) . "</td>";
        $html .= "<td>" . htmlspecialchars($row['comment']) . "</td>";
        $html .= '</tr>';
        $rowNum++;
    }
    
    $html .= '</tbody></table></div>';
    
    // Пагинация
    if ($totalPages > 1) {
        $html .= '<div class="pagination">';
        for ($i = 1; $i <= $totalPages; $i++) {
            $activeClass = ($i == $page) ? 'active' : '';
            $html .= "<a href='index.php?action=view&sort={$sort}&page={$i}' class='pagination-btn {$activeClass}'>{$i}</a>";
        }
        $html .= '</div>';
    }
    
    return $html;
}
?>