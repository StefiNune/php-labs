<?php
/**
 * Базовый класс Lesson (Урок)
 */
class Lesson
{
    protected string $title;
    protected string $text;
    protected string $homework;
    
    public function __construct(string $title, string $text, string $homework)
    {
        $this->title = $title;
        $this->text = $text;
        $this->homework = $homework;
    }
    
    public function getTitle(): string
    {
        return $this->title;
    }
    
    public function getText(): string
    {
        return $this->text;
    }
    
    public function getHomework(): string
    {
        return $this->homework;
    }
    
    public function setTitle(string $title): void
    {
        $this->title = $title;
    }
    
    public function setText(string $text): void
    {
        $this->text = $text;
    }
    
    public function setHomework(string $homework): void
    {
        $this->homework = $homework;
    }
}

/**
 * Класс PaidLesson (Платный урок) - наследник Lesson
 */
class PaidLesson extends Lesson
{
    private float $price;
    
    public function __construct(string $title, string $text, string $homework, float $price)
    {
        parent::__construct($title, $text, $homework);
        $this->price = $price;
    }
    
    public function getPrice(): float
    {
        return $this->price;
    }
    
    public function setPrice(float $price): void
    {
        $this->price = $price;
    }
}

// Создаем объект
$paidLesson = new PaidLesson(
    "Урок о наследовании в PHP",
    "Лол, кек, чебурек",
    "Ложитесь спать, утро вечера мудренее",
    99.90
);

echo "=== Задание 1: Наследование ===\n\n";
echo "Заголовок: " . $paidLesson->getTitle() . "\n";
echo "Текст: " . $paidLesson->getText() . "\n";
echo "Домашнее задание: " . $paidLesson->getHomework() . "\n";
echo "Цена: " . $paidLesson->getPrice() . " руб.\n\n";

var_dump($paidLesson);
?>