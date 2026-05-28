<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Решение уравнения</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .header {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px 32px;
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: relative;
        }
        .logo {
            position: absolute;
            left: 32px;
            width: 100px;
        }
        .header-title {
            color: #333;
            font-size: 1.3rem;
            font-weight: 500;
        }
        .main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
        }
        .card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            padding: 40px;
            width: 100%;
            max-width: 550px;
            text-align: center;
        }
        .card h2 {
            margin-bottom: 24px;
            color: #333;
            border-bottom: 2px solid #667eea;
            display: inline-block;
            padding-bottom: 10px;
        }
        .equation {
            font-size: 2rem;
            font-weight: bold;
            margin: 30px 0;
            padding: 20px;
            background: #f0f0f0;
            border-radius: 16px;
            color: #333;
        }
        .result {
            font-size: 1.5rem;
            margin: 20px 0;
            padding: 15px;
            background: #e8f5e9;
            border-radius: 12px;
            color: #2e7d32;
        }
        .solution-steps {
            text-align: left;
            margin: 20px 0;
            padding: 15px;
            background: #f5f5f5;
            border-radius: 12px;
            font-family: monospace;
        }
        .solution-steps p {
            margin: 8px 0;
        }
        .footer {
            background: rgba(255, 255, 255, 0.95);
            text-align: center;
            padding: 16px;
            color: #555;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

<header class="header">
    <img class="logo" src="logo.png" alt="Московский Политех">
    <h2 class="header-title">Лабораторная работа - "Solve the equation"</h2>
</header>

<main class="main">
    <div class="card">
        <h2>📐 Решение линейного уравнения</h2>
        
        <div class="equation">
            X + 67 = 129
        </div>

        <?php
        // ========== АЛГОРИТМ РЕШЕНИЯ ==========
        
        // Исходные данные
        $right_side = 129;
        $number = 67;
        
        // РЕШЕНИЕ: X = Правая часть - Число
        $result = $right_side - $number;
        
        // ПРОВЕРКА
        $check = $result + $number;
        ?>

        <div class="solution-steps">
            <p><strong>📝 Решение:</strong></p>
            <p>1. Уравнение: X + 67 = 129</p>
            <p>2. Переносим число 67 в правую часть:</p>
            <p>   X = 129 - 67</p>
            <p>3. Вычисляем: X = <?php echo $right_side - $number; ?></p>
            <p>4. Проверка: <?php echo $result; ?> + 67 = <?php echo $check; ?> ✓</p>
        </div>

        <div class="result">
            ✅ Ответ: X = <?php echo $result; ?>
        </div>
    </div>
</main>

<footer class="footer">
    <p>задание для самостоятельной работы | Серверная веб-разработка</p>
</footer>

</body>
</html>