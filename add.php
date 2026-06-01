<?php
/**
 * Обрабатывает добавление новой записи и возвращает форму
 * @param SQLite3|null $db - подключение к БД (для обработки POST)
 * @param array|null $post - данные POST-запроса
 * @return string HTML-код формы и сообщение о результате
 */
function addContact($db, $post) {
    $surname = $db->escapeString($post['surname'] ?? '');
    $name = $db->escapeString($post['name'] ?? '');
    $lastname = $db->escapeString($post['lastname'] ?? '');
    $gender = $db->escapeString($post['gender'] ?? '');
    $birth_date = $db->escapeString($post['birth_date'] ?? '');
    $phone = $db->escapeString($post['phone'] ?? '');
    $address = $db->escapeString($post['address'] ?? '');
    $email = $db->escapeString($post['email'] ?? '');
    $comment = $db->escapeString($post['comment'] ?? '');
    
    $stmt = $db->prepare("INSERT INTO contacts (surname, name, lastname, gender, birth_date, phone, address, email, comment) 
                          VALUES (:surname, :name, :lastname, :gender, :birth_date, :phone, :address, :email, :comment)");
    $stmt->bindValue(':surname', $surname, SQLITE3_TEXT);
    $stmt->bindValue(':name', $name, SQLITE3_TEXT);
    $stmt->bindValue(':lastname', $lastname, SQLITE3_TEXT);
    $stmt->bindValue(':gender', $gender, SQLITE3_TEXT);
    $stmt->bindValue(':birth_date', $birth_date, SQLITE3_TEXT);
    $stmt->bindValue(':phone', $phone, SQLITE3_TEXT);
    $stmt->bindValue(':address', $address, SQLITE3_TEXT);
    $stmt->bindValue(':email', $email, SQLITE3_TEXT);
    $stmt->bindValue(':comment', $comment, SQLITE3_TEXT);
    
    if ($stmt->execute()) {
        $_SESSION['message'] = '<div class="success-message">✅ Запись добавлена</div>';
    } else {
        $_SESSION['message'] = '<div class="error-message">❌ Ошибка: запись не добавлена</div>';
    }
    
    header('Location: index.php?action=add');
    exit;
}

function getAddForm() {
    $message = isset($_SESSION['message']) ? $_SESSION['message'] : '';
    unset($_SESSION['message']);
    
    $html = '
    <div class="form-container">
        <h2>➕ Добавление новой записи</h2>
        ' . $message . '
        <form method="POST" action="index.php?action=add">
            <div class="form-group">
                <label>Фамилия *</label>
                <input type="text" name="surname" required>
            </div>
            <div class="form-group">
                <label>Имя *</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Отчество</label>
                <input type="text" name="lastname">
            </div>
            <div class="form-group">
                <label>Пол</label>
                <select name="gender">
                    <option value="">— Выберите —</option>
                    <option value="мужской">Мужской</option>
                    <option value="женский">Женский</option>
                </select>
            </div>
            <div class="form-group">
                <label>Дата рождения</label>
                <input type="date" name="birth_date">
            </div>
            <div class="form-group">
                <label>Телефон</label>
                <input type="text" name="phone">
            </div>
            <div class="form-group">
                <label>Адрес</label>
                <input type="text" name="address">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email">
            </div>
            <div class="form-group">
                <label>Комментарий</label>
                <textarea name="comment" rows="3"></textarea>
            </div>
            <button type="submit" name="add_submit" class="submit-btn">Добавить запись</button>
        </form>
    </div>';
    
    return $html;
}
?>