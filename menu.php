<?php
/**
 * Формирует основное меню сайта
 * @param string $active - активный пункт меню (view, add, edit, delete)
 * @return string HTML-код меню
 */
function getMenu($active = 'view') {
    $items = [
        'view' => 'Просмотр',
        'add' => 'Добавление записи',
        'edit' => 'Редактирование записи',
        'delete' => 'Удаление записи'
    ];
    
    $html = '<div class="menu-buttons">';
    foreach ($items as $key => $title) {
        $activeClass = ($active === $key) ? 'active' : '';
        $html .= "<a href='index.php?action={$key}' class='menu-btn {$activeClass}'>{$title}</a>";
    }
    $html .= '</div>';
    
    return $html;
}

/**
 * Формирует дополнительные пункты меню для сортировки
 * @param string $active - активный тип сортировки (id, surname, birth_date)
 * @return string HTML-код дополнительного меню
 */
function getSubmenu($active = 'id') {
    $items = [
        'id' => 'По порядку добавления',
        'surname' => 'По фамилии',
        'birth_date' => 'По дате рождения'
    ];
    
    $html = '<div class="submenu-buttons">';
    foreach ($items as $key => $title) {
        $activeClass = ($active === $key) ? 'active' : '';
        $html .= "<a href='index.php?action=view&sort={$key}&page=1' class='submenu-btn {$activeClass}'>{$title}</a>";
    }
    $html .= '</div>';
    
    return $html;
}
?>