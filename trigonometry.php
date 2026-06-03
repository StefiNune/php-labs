<?php
/**
 * Функция для вычисления тригонометрических выражений
 * Использует символическую ссылку (call_user_func) для вызова нужной функции
 * 
 * @param string $funcName - название тригонометрической функции (sin, cos, tan, asin, acos, atan)
 * @param float $value - значение в градусах
 * @return float - результат вычисления
 */

function calculateTrigonometry($funcName, $value) {
    // Преобразуем градусы в радианы (PHP работает с радианами)
    $radians = deg2rad($value);
    
    // Массив доступных тригонометрических функций
    $availableFunctions = [
        'sin' => 'sin',
        'cos' => 'cos',
        'tan' => 'tan',
        'tg' => 'tan',
        'asin' => 'asin',
        'acos' => 'acos',
        'atan' => 'atan',
        'cot' => function($x) { return 1 / tan($x); },
        'sec' => function($x) { return 1 / cos($x); },
        'csc' => function($x) { return 1 / sin($x); }
    ];
    
    // Проверяем, существует ли такая функция
    if (isset($availableFunctions[$funcName])) {
        if (is_callable($availableFunctions[$funcName])) {
            // Символическая ссылка: вызываем функцию по имени
            return call_user_func($availableFunctions[$funcName], $radians);
        }
    }
    
    // Если функция не найдена, возвращаем null
    return null;
}

/**
 * Функция для парсинга и вычисления тригонометрических выражений в строке
 * @param string $expression - выражение вида "4/3*sin(30)"
 * @return float|string - результат или сообщение об ошибке
 */
function parseTrigonometricExpression($expression) {
    // Находим все тригонометрические функции в выражении
    preg_match_all('/(sin|cos|tan|tg|asin|acos|atan|cot|sec|csc)\((\d+(?:\.\d+)?)\)/', $expression, $matches);
    
    $resultExpr = $expression;
    
    // Вычисляем каждую тригонометрическую функцию
    for ($i = 0; $i < count($matches[0]); $i++) {
        $funcName = $matches[1][$i];
        $value = (float)$matches[2][$i];
        
        $trigResult = calculateTrigonometry($funcName, $value);
        
        if ($trigResult !== null) {
            // Заменяем sin(30) на вычисленное значение
            $resultExpr = str_replace($matches[0][$i], $trigResult, $resultExpr);
        }
    }
    
    // Вычисляем полученное арифметическое выражение
    try {
        $result = eval('return ' . $resultExpr . ';');
        return round($result, 6);
    } catch (Throwable $e) {
        return "Ошибка вычисления";
    }
}
?>