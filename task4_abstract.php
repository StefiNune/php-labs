<?php
/**
 * Абстрактный класс Human
 */
abstract class HumanAbstract
{
    private string $name;
    
    public function __construct(string $name)
    {
        $this->name = $name;
    }
    
    public function getName(): string
    {
        return $this->name;
    }
    
    abstract public function getGreetings(): string;
    abstract public function getMyNameIs(): string;
    
    public function introduceYourself(): string
    {
        return $this->getGreetings() . '! ' . $this->getMyNameIs() . ' ' . $this->getName() . '.';
    }
}

/**
 * Русский человек
 */
class RussianHuman extends HumanAbstract
{
    public function getGreetings(): string
    {
        return "Привет";
    }
    
    public function getMyNameIs(): string
    {
        return "Меня зовут";
    }
}

/**
 * Английский человек
 */
class EnglishHuman extends HumanAbstract
{
    public function getGreetings(): string
    {
        return "Hello";
    }
    
    public function getMyNameIs(): string
    {
        return "My name is";
    }
}

echo "=== Задание 4: Абстрактные классы ===\n\n";

// Создаем объекты
$russian = new RussianHuman("Иван");
$english = new EnglishHuman("John");

echo "Русский: " . $russian->introduceYourself() . "\n";
echo "English: " . $english->introduceYourself() . "\n\n";

echo "=== var_dump объектов ===\n\n";
var_dump($russian);
echo "\n";
var_dump($english);
?>