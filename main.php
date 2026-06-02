<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title ?? 'Мой блог'); ?></title>
    <link rel="stylesheet" href="/styles/styles.css">
</head>
<body>

<table class="layout">
    <tr>
        <td colspan="2" class="header">
            Мой блог
        </td>
    </tr>
    <tr>
        <td>
            <?php echo $content ?? '<p>Контент не загружен</p>'; ?>
        </td>

        <td width="300px" class="sidebar">
            <div class="sidebarHeader">Меню</div>
            <ul>
                <li><a href="/">Главная страница</a></li>
                <li><a href="/about-me">Обо мне</a></li>
                <li><a href="/hello/Мир">Сказать привет</a></li>
                <li><a href="/bye/Друг">Попрощаться</a></li>
            </ul>
            <hr>
            <div class="sidebarInfo">
                Всего статей: <?php echo getArticlesCount(); ?>
            </div>
         </div>
    </tr>
    <tr>
        <td class="footer" colspan="2">Все права защищены (c) Мой блог</td>
    </tr>

</body>
</html>

<?php
function getArticlesCount() {
    try {
        if (file_exists(__DIR__ . '/database.sqlite')) {
            $db = new SQLite3(__DIR__ . '/database.sqlite');
            $result = $db->query("SELECT COUNT(*) as count FROM articles");
            $row = $result->fetchArray(SQLITE3_ASSOC);
            return $row['count'];
        }
    } catch (Exception $e) {
        return 0;
    }
    return 0;
}
?>