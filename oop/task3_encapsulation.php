<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Инкапсуляция | ООП</title>
    <link rel="stylesheet" href="/styles.css">
</head>
<body>

<header class="header">
    📝 Курсовой проект: Блог-платформа
</header>

<div class="content-wrapper">
    <table class="layout">
        <tr>
            <td>
                <div class="oop-demo">
                    <h2>🔒 Задание 3: Инкапсуляция (Cat)</h2>
                    <pre>
<?php
class Cat {
    private string $name;
    private string $color;
    public function __construct(string $name, string $color) {
        $this->name = $name;
        $this->color = $color;
    }
    public function getColor(): string {
        return $this->color;
    }
    public function sayHello(): string {
        return "Мяу! Меня зовут {$this->name}. Я {$this->color} цвета.";
    }
}

$cat = new Cat("Мурка", "рыжего");
echo $cat->sayHello() . "\n";
echo "Цвет кошки: " . $cat->getColor() . "\n\n";
var_dump($cat);
?>
                    </pre>
                </div>
             </div>
            <td width="280px" class="sidebar">
                <div class="sidebarHeader">📂 Меню</div>
                <ul>
                    <li><a href="/">🏠 Главная</a></li>
                    <li><a href="/about-me">👤 Обо мне</a></li>
                    <li><a href="/calculator">🧮 Калькулятор</a></li>
                    <li><a href="/hello/Гость">👋 Сказать привет</a></li>
                    <li><a href="/bye/Друг">👋 Попрощаться</a></li>
                </ul>
                <div class="sidebarHeader">🎓 ООП Примеры</div>
                <ul>
                    <li><a href="/oop/task1_inheritance.php">📚 Наследование</a></li>
                    <li><a href="/oop/task2_interface.php">🔌 Интерфейсы</a></li>
                    <li><a href="/oop/task3_encapsulation.php">🔒 Инкапсуляция</a></li>
                    <li><a href="/oop/task4_abstract.php">📐 Абстрактные классы</a></li>
                </ul>
                <hr>
                <div class="sidebarInfo">
                    📊 Всего статей: <?php echo getArticlesCount(); ?>
                </div>
            </div>
         </div>
    </table>
</div>

<footer class="footer">
    © 2026 Акобян Н.А. | Серверная веб-разработка | задание для самостоятельной работы
</footer>

</body>
</html>

<?php
function getArticlesCount() {
    try {
        if (file_exists(__DIR__ . '/../database.sqlite')) {
            $db = new SQLite3(__DIR__ . '/../database.sqlite');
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