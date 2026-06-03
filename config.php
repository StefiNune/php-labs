<?php
// Подключение файла с тригонометрическими функциями
require_once __DIR__ . '/trigonometry.php';

// Функция для чтения выражения из файла
function getExpressionFromFile() {
    $filePath = __DIR__ . '/Task/expression.txt';
    
    if (file_exists($filePath)) {
        $expression = trim(file_get_contents($filePath));
        return $expression;
    }
    
    return null;
}

// Функция для сохранения результата в файл
function saveResultToFile($expression, $result) {
    $logFile = __DIR__ . '/Task/result.txt';
    $logEntry = date('Y-m-d H:i:s') . " | $expression = $result\n";
    file_put_contents($logFile, $logEntry, FILE_APPEND);
}
?>