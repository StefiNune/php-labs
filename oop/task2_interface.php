<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Интерфейсы | ООП</title>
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
                    <h2>🔌 Задание 2: Интерфейсы (CalculateSquare)</h2>
                    <pre>
<?php
interface CalculateSquare {
    public function calculateSquare(): float;
}

class Rectangle implements CalculateSquare {
    private float $width;
    private float $height;
    public function __construct(float $width, float $height) {
        $this->width = $width;
        $this->height = $height;
    }
    public function calculateSquare(): float {
        return $this->width * $this->height;
    }
}

class Square extends Rectangle {
    public function __construct(float $side) {
        parent::__construct($side, $side);
    }
}

class Circle implements CalculateSquare {
    private float $radius;
    private const PI = 3.14159;
    public function __construct(float $radius) {
        $this->radius = $radius;
    }
    public function calculateSquare(): float {
        return self::PI * pow($this->radius, 2);
    }
}

class Triangle {
    private float $base;
    private float $height;
    public function __construct(float $base, float $height) {
        $this->base = $base;
        $this->height = $height;
    }
    public function getArea(): float {
        return 0.5 * $this->base * $this->height;
    }
}

function printSquare($obj): void {
    $className = get_class($obj);
    if ($obj instanceof CalculateSquare) {
        echo "Объект класса {$className} реализует интерфейс CalculateSquare.\n";
        echo "Площадь: " . $obj->calculateSquare() . "\n";
    } else {
        echo "Объект класса {$className} не реализует интерфейс CalculateSquare.\n";
    }
    echo "\n";
}

$rectangle = new Rectangle(5, 10);
$square = new Square(4);
$circle = new Circle(3);
$triangle = new Triangle(6, 8);

printSquare($rectangle);
printSquare($square);
printSquare($circle);
printSquare($triangle);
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