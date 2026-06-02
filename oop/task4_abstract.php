<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Абстрактные классы | ООП</title>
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
                    <h2>📐 Задание 4: Абстрактные классы (Human)</h2>
                    <pre>
<?php
abstract class HumanAbstract {
    private string $name;
    public function __construct(string $name) {
        $this->name = $name;
    }
    public function getName(): string {
        return $this->name;
    }
    abstract public function getGreetings(): string;
    abstract public function getMyNameIs(): string;
    public function introduceYourself(): string {
        return $this->getGreetings() . '! ' . $this->getMyNameIs() . ' ' . $this->getName() . '.';
    }
}

class RussianHuman extends HumanAbstract {
    public function getGreetings(): string {
        return "Привет";
    }
    public function getMyNameIs(): string {
        return "Меня зовут";
    }
}

class EnglishHuman extends HumanAbstract {
    public function getGreetings(): string {
        return "Hello";
    }
    public function getMyNameIs(): string {
        return "My name is";
    }
}

class GermanHuman extends HumanAbstract {
    public function getGreetings(): string {
        return "Hallo";
    }
    public function getMyNameIs(): string {
        return "Ich heiße";
    }
}

$russian = new RussianHuman("Иван");
$english = new EnglishHuman("John");
$german = new GermanHuman("Hans");

echo "Русский: " . $russian->introduceYourself() . "\n";
echo "English: " . $english->introduceYourself() . "\n";
echo "Deutsch: " . $german->introduceYourself() . "\n\n";
var_dump($russian);
echo "\n";
var_dump($english);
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