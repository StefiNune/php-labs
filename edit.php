<?php
/**
 * Возвращает список записей для выбора и форму редактирования
 * @param SQLite3 $db - подключение к БД
 * @param int $selectedId - ID выбранной записи
 * @return string HTML-код
 */
function getEditForm($db, $selectedId = 0) {
    $message = isset($_SESSION['edit_message']) ? $_SESSION['edit_message'] : '';
    unset($_SESSION['edit_message']);
    
    // Получаем список всех записей
    $result = $db->query("SELECT id, surname, name, lastname FROM contacts ORDER BY surname ASC, name ASC");
    
    // Если нет выбранной записи, берем первую
    if ($selectedId == 0 && $result) {
        $first = $result->fetchArray(SQLITE3_ASSOC);
        if ($first) {
            $selectedId = $first['id'];
        }
        $result->reset();
    }
    
    // Формируем список ссылок
    $html = '<div class="edit-container">';
    $html .= '<div class="contact-list">';
    $html .= '<h3>Выберите запись для редактирования:</h3>';
    $html .= '<ul>';
    
    while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
        $activeClass = ($row['id'] == $selectedId) ? 'current' : '';
        $fullName = htmlspecialchars($row['surname'] . ' ' . $row['name'] . ' ' . $row['lastname']);
        $html .= "<li><a href='index.php?action=edit&edit_id={$row['id']}' class='contact-link {$activeClass}'>{$fullName}</a></li>";
    }
    
    $html .= '</ul></div>';
    
    // Получаем данные выбранной записи
    $stmt = $db->prepare("SELECT * FROM contacts WHERE id = :id");
    $stmt->bindValue(':id', $selectedId, SQLITE3_INTEGER);
    $selectedRow = $stmt->execute()->fetchArray(SQLITE3_ASSOC);
    
    // Форма редактирования
    $html .= '<div class="edit-form">';
    $html .= '<h2>✏️ Редактирование записи</h2>';
    $html .= $message;
    $html .= '<form method="POST" action="index.php?action=edit">';
    $html .= '<input type="hidden" name="edit_id" value="' . $selectedId . '">';
    $html .= '<div class="form-group"><label>Фамилия *</label><input type="text" name="surname" value="' . htmlspecialchars($selectedRow['surname']) . '" required></div>';
    $html .= '<div class="form-group"><label>Имя *</label><input type="text" name="name" value="' . htmlspecialchars($selectedRow['name']) . '" required></div>';
    $html .= '<div class="form-group"><label>Отчество</label><input type="text" name="lastname" value="' . htmlspecialchars($selectedRow['lastname']) . '"></div>';
    $html .= '<div class="form-group"><label>Пол</label><select name="gender"><option value="' . $selectedRow['gender'] . '">' . $selectedRow['gender'] . '</option><option value="мужской">Мужской</option><option value="женский">Женский</option></select></div>';
    $html .= '<div class="form-group"><label>Дата рождения</label><input type="date" name="birth_date" value="' . $selectedRow['birth_date'] . '"></div>';
    $html .= '<div class="form-group"><label>Телефон</label><input type="text" name="phone" value="' . htmlspecialchars($selectedRow['phone']) . '"></div>';
    $html .= '<div class="form-group"><label>Адрес</label><input type="text" name="address" value="' . htmlspecialchars($selectedRow['address']) . '"></div>';
    $html .= '<div class="form-group"><label>Email</label><input type="email" name="email" value="' . htmlspecialchars($selectedRow['email']) . '"></div>';
    $html .= '<div class="form-group"><label>Комментарий</label><textarea name="comment" rows="3">' . htmlspecialchars($selectedRow['comment']) . '</textarea></div>';
    $html .= '<button type="submit" name="edit_submit" class="submit-btn">Сохранить изменения</button>';
    $html .= '</form></div></div>';
    
    return $html;
}

function editContact($db, $post) {
    $id = (int)$post['edit_id'];
    $surname = $db->escapeString($post['surname'] ?? '');
    $name = $db->escapeString($post['name'] ?? '');
    $lastname = $db->escapeString($post['lastname'] ?? '');
    $gender = $db->escapeString($post['gender'] ?? '');
    $birth_date = $db->escapeString($post['birth_date'] ?? '');
    $phone = $db->escapeString($post['phone'] ?? '');
    $address = $db->escapeString($post['address'] ?? '');
    $email = $db->escapeString($post['email'] ?? '');
    $comment = $db->escapeString($post['comment'] ?? '');
    
    $stmt = $db->prepare("UPDATE contacts SET surname=:surname, name=:name, lastname=:lastname, gender=:gender, birth_date=:birth_date, phone=:phone, address=:address, email=:email, comment=:comment WHERE id=:id");
    $stmt->bindValue(':surname', $surname, SQLITE3_TEXT);
    $stmt->bindValue(':name', $name, SQLITE3_TEXT);
    $stmt->bindValue(':lastname', $lastname, SQLITE3_TEXT);
    $stmt->bindValue(':gender', $gender, SQLITE3_TEXT);
    $stmt->bindValue(':birth_date', $birth_date, SQLITE3_TEXT);
    $stmt->bindValue(':phone', $phone, SQLITE3_TEXT);
    $stmt->bindValue(':address', $address, SQLITE3_TEXT);
    $stmt->bindValue(':email', $email, SQLITE3_TEXT);
    $stmt->bindValue(':comment', $comment, SQLITE3_TEXT);
    $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
    
    if ($stmt->execute()) {
        $_SESSION['edit_message'] = '<div class="success-message">✅ Запись успешно обновлена</div>';
    } else {
        $_SESSION['edit_message'] = '<div class="error-message">❌ Ошибка при обновлении</div>';
    }
    
    header('Location: index.php?action=edit&edit_id=' . $id);
    exit;
}
?>