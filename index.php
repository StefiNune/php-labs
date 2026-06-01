<?php
/**
 * Главный файл для запуска всех заданий по ООП
 * 
 * Задания:
 * 1. task1_inheritance.php - Наследование
 * 2. task2_interface.php - Интерфейсы
 * 3. task3_encapsulation.php - Инкапсуляция
 * 4. task4_abstract.php - Абстрактные классы
 */

echo "<!DOCTYPE html>
<html lang='ru'>
<head>
    <meta charset='UTF-8'>
    <title>ООП задания</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            background: #2d2d44;
            color: #e0e0e0;
            padding: 20px;
        }
        .task {
            background: #1e1e2e;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 30px;
            border-left: 4px solid #4ade80;
        }
        .task h2 {
            margin-top: 0;
            color: #4ade80;
        }
        hr {
            border-color: #3a3a4a;
        }
        pre {
            background: #0f0f1a;
            padding: 15px;
            border-radius: 8px;
            overflow-x: auto;
        }
    </style>
</head>
<body>
    <h1>📚 Домашняя работа: ООП в PHP</h1>
    <p>Выполнены 4 задания: Наследование, Интерфейсы, Инкапсуляция, Абстрактные классы</p>
    <hr>";

// Задание 1: Наследование
echo "<div class='task'>
    <h2>📌 Задание 1: Наследование (PaidLesson)</h2>
    <pre>";
ob_start();
include 'task1_inheritance.php';
$output = ob_get_clean();
echo htmlspecialchars($output);
echo "</pre></div>";

// Задание 2: Интерфейсы
echo "<div class='task'>
    <h2>📌 Задание 2: Интерфейсы (CalculateSquare)</h2>
    <pre>";
ob_start();
include 'task2_interface.php';
$output = ob_get_clean();
echo htmlspecialchars($output);
echo "</pre></div>";

// Задание 3: Инкапсуляция
echo "<div class='task'>
    <h2>📌 Задание 3: Инкапсуляция (Cat)</h2>
    <pre>";
ob_start();
include 'task3_encapsulation.php';
$output = ob_get_clean();
echo htmlspecialchars($output);
echo "</pre></div>";

// Задание 4: Абстрактные классы
echo "<div class='task'>
    <h2>📌 Задание 4: Абстрактные классы (Human)</h2>
    <pre>";
ob_start();
include 'task4_abstract.php';
$output = ob_get_clean();
echo htmlspecialchars($output);
echo "</pre></div>";

echo "</body></html>";
?>