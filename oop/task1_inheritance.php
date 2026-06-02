<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Наследование | ООП</title>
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
                    <h2>📚 Задание 1: Наследование (PaidLesson)</h2>
                    <pre>
<?php
class Lesson {
    protected string $title;
    protected string $text;
    protected string $homework;
    public function __construct(string $title, string $text, string $homework) {
        $this->title = $title;
        $this->text = $text;
        $this->homework = $homework;
    }
    public function getTitle(): string { return $this->title; }
    public function getText(): string { return $this->text; }
    public function getHomework(): string { return $this->homework; }
}

class PaidLesson extends Lesson {
    private float $price;
    public function __construct(string $title, string $text, string $homework, float $price) {
        parent::__construct($title, $text, $homework);
        $this->price = $price;
    }
    public function getPrice(): float { return $this->price; }
}

$lesson = new PaidLesson("Урок о наследовании в PHP", "Лол, кек, чебурек", "Ложитесь спать, утро вечера мудренее", 99.90);
echo "Заголовок: " . $lesson->getTitle() . "\n";
echo "Текст: " . $lesson->getText() . "\n";
echo "Домашнее задание: " . $lesson->getHomework() . "\n";
echo "Цена: " . $lesson->getPrice() . " руб.\n\n";
var_dump($lesson);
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