<?php
// Подключаем конфигурацию
require_once __DIR__ . '/config.php';

// Читаем выражение из файла
$expression = getExpressionFromFile();

// Если выражение не найдено, используем значение по умолчанию
if (!$expression) {
    $expression = "4/3*sin(30)";
}

// Вычисляем тригонометрическое выражение
$result = parseTrigonometricExpression($expression);

// Сохраняем результат в файл
saveResultToFile($expression, $result);

// Формула: 4/3 * sin(30°)
// sin(30°) = 0.5
// 4/3 * 0.5 = 4/6 = 2/3 ≈ 0.666667
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Калькулятор тригонометрических выражений</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #e8e4f0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container {
            background: white;
            border-radius: 20px;
            padding: 30px;
            max-width: 500px;
            width: 100%;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        h1 {
            color: #6b5a7e;
            margin-bottom: 20px;
            text-align: center;
        }
        .expression-box {
            background: #f0eaf5;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            margin-bottom: 20px;
        }
        .expression {
            font-size: 24px;
            font-weight: bold;
            color: #6b5a7e;
            font-family: monospace;
        }
        .result-box {
            background: #e8f5e9;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            margin-bottom: 20px;
        }
        .result {
            font-size: 28px;
            font-weight: bold;
            color: #2e7d32;
        }
        .info {
            background: #f5f5f5;
            padding: 15px;
            border-radius: 12px;
            font-size: 14px;
            color: #666;
        }
        .info p {
            margin: 5px 0;
        }
        .formula {
            font-family: monospace;
            font-size: 16px;
            background: #fff3e0;
            padding: 10px;
            border-radius: 8px;
            text-align: center;
            margin-top: 10px;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>🧮 Тригонометрический калькулятор</h1>
    
    <div class="expression-box">
        <div class="expression"><?php echo htmlspecialchars($expression); ?></div>
        <div class="formula">
            sin(30°) = 0.5<br>
            4/3 × 0.5 = 4/6 = 2/3 ≈ 0.666667
        </div>
    </div>
    
    <div class="result-box">
        <div class="result">= <?php echo $result; ?></div>
    </div>
    
    <div class="info">
        <p><strong>📐 Математическое пояснение:</strong></p>
        <p>sin(30°) = 1/2 = 0.5</p>
        <p>(4/3) × (1/2) = 4/6 = 2/3 ≈ 0.6666666667</p>
        <p><strong>⚡ Результат округлён до 6 знаков после запятой.</strong></p>
        <p><strong>📁 Выражение загружено из файла:</strong> Task/expression.txt</p>
        <p><strong>📝 Результат сохранён в:</strong> Task/result.txt</p>
    </div>
</div>
</body>
</html>