<?php
session_start();
require_once 'menu.php';
require_once 'viewer.php';
require_once 'add.php';
require_once 'edit.php';
require_once 'delete.php';

// Подключение к базе данных
$db = new SQLite3('notebook.db');

// Создание таблицы, если не существует
$db->exec("CREATE TABLE IF NOT EXISTS contacts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    surname TEXT NOT NULL,
    name TEXT NOT NULL,
    lastname TEXT,
    gender TEXT,
    birth_date TEXT,
    phone TEXT,
    address TEXT,
    email TEXT,
    comment TEXT
)");

// Определяем действие из GET-параметра
$action = isset($_GET['action']) ? $_GET['action'] : 'view';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'id';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$edit_id = isset($_GET['edit_id']) ? (int)$_GET['edit_id'] : 0;
$delete_id = isset($_GET['delete_id']) ? (int)$_GET['delete_id'] : 0;

// Обработка POST-запросов
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_submit'])) {
        addContact($db, $_POST);
    } elseif (isset($_POST['edit_submit'])) {
        editContact($db, $_POST);
    }
}

// Обработка удаления через GET
if ($delete_id > 0) {
    deleteContact($db, $delete_id);
    header('Location: index.php?action=delete&deleted=' . $delete_id);
    exit;
}

// Получаем HTML-контент в зависимости от действия
$content = '';
switch ($action) {
    case 'view':
        $content = getViewerContent($db, $sort, $page);
        break;
    case 'add':
        $content = getAddForm();
        break;
    case 'edit':
        $content = getEditForm($db, $edit_id);
        break;
    case 'delete':
        $content = getDeleteList($db);
        break;
    default:
        $content = getViewerContent($db, $sort, $page);
}

// Получаем меню
$menuHtml = getMenu($action);
$submenuHtml = ($action === 'view') ? getSubmenu($sort) : '';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Записная книжка | Лабораторная работа</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="header">
    <img class="logo" src="logo.png" alt="Московский Политех">
    <h1 class="header-title">Лабораторная работа - "Notebook"</h1>
</header>

<nav class="main-nav">
    <?php echo $menuHtml; ?>
</nav>

<?php if ($submenuHtml): ?>
<nav class="submenu">
    <?php echo $submenuHtml; ?>
</nav>
<?php endif; ?>

<main class="main">
    <?php echo $content; ?>
</main>

<footer class="footer">
    задание для самостоятельной работы | Серверная веб-разработка
</footer>

</body>
</html>