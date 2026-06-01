<?php
/**
 * Интерфейс CalculateSquare
 */
interface CalculateSquare
{
    public function calculateSquare(): float;
}

/**
 * Класс Rectangle (Прямоугольник)
 */
class Rectangle implements CalculateSquare
{
    private float $width;
    private float $height;
    
    public function __construct(float $width, float $height)
    {
        $this->width = $width;
        $this->height = $height;
    }
    
    public function calculateSquare(): float
    {
        return $this->width * $this->height;
    }
}

/**
 * Класс Square (Квадрат)
 */
class Square extends Rectangle
{
    public function __construct(float $side)
    {
        parent::__construct($side, $side);
    }
}

/**
 * Класс Circle (Круг)
 */
class Circle implements CalculateSquare
{
    private float $radius;
    private const PI = 3.14159;
    
    public function __construct(float $radius)
    {
        $this->radius = $radius;
    }
    
    public function calculateSquare(): float
    {
        return self::PI * pow($this->radius, 2);
    }
}

/**
 * Класс Triangle (Треугольник) - не реализует интерфейс
 */
class Triangle
{
    private float $base;
    private float $height;
    
    public function __construct(float $base, float $height)
    {
        $this->base = $base;
        $this->height = $height;
    }
    
    public function getArea(): float
    {
        return 0.5 * $this->base * $this->height;
    }
}

/**
 * Функция для вывода информации о площади
 */
function printSquare($obj): void
{
    $className = get_class($obj);
    
    if ($obj instanceof CalculateSquare) {
        echo "Объект класса {$className} реализует интерфейс CalculateSquare.\n";
        echo "Площадь: " . $obj->calculateSquare() . "\n";
    } else {
        echo "Объект класса {$className} не реализует интерфейс CalculateSquare.\n";
    }
    echo "\n";
}

// Создаем объекты
$rectangle = new Rectangle(5, 10);
$square = new Square(4);
$circle = new Circle(3);
$triangle = new Triangle(6, 8);

echo "=== Задание 2: Интерфейсы ===\n\n";

printSquare($rectangle);
printSquare($square);
printSquare($circle);
printSquare($triangle);

echo "=== var_dump объектов ===\n\n";
var_dump($rectangle);
echo "\n";
var_dump($square);
echo "\n";
var_dump($circle);
echo "\n";
var_dump($triangle);
?>