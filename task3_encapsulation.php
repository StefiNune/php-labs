<?php
/**
 * Класс Cat (Кошка) с инкапсуляцией
 */
class Cat
{
    private string $name;
    private string $color;
    
    public function __construct(string $name, string $color)
    {
        $this->name = $name;
        $this->color = $color;
    }
    
    public function getColor(): string
    {
        return $this->color;
    }
    
    public function sayHello(): string
    {
        return "Мяу! Меня зовут {$this->name}. Я {$this->color} цвета.";
    }
}

echo "=== Задание 3: Инкапсуляция ===\n\n";

// Создаем объект кошки
$cat = new Cat("Мурка", "рыжего");

echo $cat->sayHello() . "\n";
echo "Цвет кошки: " . $cat->getColor() . "\n\n";

var_dump($cat);
?>