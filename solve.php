<?php

function solveEquation(string $equation): array
{
    $equation = str_replace(' ', '', $equation);
    $parts = explode('=', $equation);
    $leftPart = $parts[0];
    $rightPart = $parts[1];

    preg_match('/[\+\-\*\/]/', $leftPart, $opMatch);
    $operator = $opMatch[0];

    $operands = preg_split('/[\+\-\*\/]/', $leftPart);
    $leftOperand = $operands[0];
    $rightOperand = $operands[1];
    
    $result = (float) $rightPart;
    $xPosition = is_numeric($leftOperand) ? 'right' : 'left';
    $known = $xPosition === 'left' ? (float) $rightOperand : (float) $leftOperand;

    switch ($operator) {
        case '+': $x = $result - $known; break;
        case '-': $x = ($xPosition === 'left') ? $result + $known : $known - $result; break;
        case '*': $x = $result / $known; break;
        case '/': $x = ($xPosition === 'left') ? $result * $known : $known / $result; break;
        default: $x = null;
    }

    return [
        'operator' => $operator,
        'known' => $known,
        'result' => $result,
        'x' => $x
    ];
}

$equation = "X + 67 = 129";
$data = solveEquation($equation);
$operatorNames = ['+' => 'сложение', '-' => 'вычитание', '*' => 'умножение', '/' => 'деление'];
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Solve the equation</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background: #f3f4f6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Header */
        .header {
            background: white;
            padding: 16px 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            border-bottom: 1px solid #e5e7eb;
        }

        .logo {
            position: absolute;
            left: 24px;
            height: 40px;
            width: auto;
        }

        .header-title {
            font-size: 1rem;
            font-weight: 500;
            color: #374151;
        }

        /* Main */
        .main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 32px;
        }

        /* Card */
        .card {
            background: white;
            border-radius: 16px;
            padding: 32px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .card h1 {
            font-size: 1.25rem;
            font-weight: 600;
            color: #111827;
            text-align: center;
            margin-bottom: 24px;
        }

        /* Уравнение */
        .equation {
            background: #f9fafb;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            margin-bottom: 24px;
            border: 1px solid #e5e7eb;
        }

        .equation-text {
            font-size: 1.5rem;
            font-weight: 600;
            color: #111827;
        }

        /* Анализ */
        .info {
            background: #f9fafb;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 24px;
            border: 1px solid #e5e7eb;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            color: #6b7280;
            font-size: 0.85rem;
        }

        .info-value {
            font-weight: 500;
            color: #111827;
        }

        /* Решение */
        .solution {
            background: #f9fafb;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 24px;
            border: 1px solid #e5e7eb;
        }

        .solution-step {
            font-family: monospace;
            padding: 6px 0;
            color: #374151;
        }

        /* Ответ */
        .answer {
            background: #ecfdf5;
            border-radius: 12px;
            padding: 16px;
            text-align: center;
            border: 1px solid #a7f3d0;
        }

        .answer-text {
            font-size: 1.5rem;
            font-weight: 700;
            color: #059669;
        }

        /* Footer */
        .footer {
            background: white;
            text-align: center;
            padding: 12px;
            font-size: 0.75rem;
            color: #9ca3af;
            border-top: 1px solid #e5e7eb;
        }
    </style>
</head>
<body>

<header class="header">
    <img class="logo" src="logo.png" alt="Московский Политех">
    <span class="header-title">Solve the equation</span>
</header>

<main class="main">
    <div class="card">
        <h1>📐 Решение уравнения</h1>

        <div class="equation">
            <div class="equation-text"><?php echo $equation; ?></div>
        </div>

        <div class="info">
            <div class="info-row">
                <span class="info-label">Оператор</span>
                <span class="info-value"><?php echo $data['operator']; ?> (<?php echo $operatorNames[$data['operator']]; ?>)</span>
            </div>
            <div class="info-row">
                <span class="info-label">Позиция X</span>
                <span class="info-value">левая часть</span>
            </div>
            <div class="info-row">
                <span class="info-label">Известное число</span>
                <span class="info-value"><?php echo $data['known']; ?></span>
            </div>
        </div>

        <div class="solution">
            <div class="solution-step">1. X + <?php echo $data['known']; ?> = <?php echo $data['result']; ?></div>
            <div class="solution-step">2. X = <?php echo $data['result']; ?> - <?php echo $data['known']; ?></div>
            <div class="solution-step">3. X = <?php echo $data['x']; ?></div>
            <div class="solution-step">4. Проверка: <?php echo $data['x']; ?> + <?php echo $data['known']; ?> = <?php echo $data['result']; ?> ✓</div>
        </div>

        <div class="answer">
            <div class="answer-text">X = <?php echo $data['x']; ?></div>
        </div>
    </div>
</main>

<footer class="footer">
    задание для самостоятельной работы
</footer>

</body>
</html>