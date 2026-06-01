<?php
function calc_add(float $a, float $b): float
{
  return $a + $b;
}
function calc_sub(float $a, float $b): float
{
  return $a - $b;
}
function calc_mul(float $a, float $b): float
{
  return $a * $b;
}
function calc_div(float $a, float $b): float
{
  if ($b == 0)
    throw new Exception("Деление на ноль");
  return $a / $b;
}
function calc_pow(float $a, float $b): float
{
  return pow($a, $b);
}
function calc_root(float $a): float
{
  if ($a < 0)
    throw new Exception("Корень из отрицательного числа");
  return sqrt($a);
}
function calc_ln(float $a): float
{
  if ($a <= 0)
    throw new Exception("ln определён только для положительных чисел");
  return log($a);
}
function calc_log(float $a): float
{
  if ($a <= 0)
    throw new Exception("log определён только для положительных чисел");
  return log10($a);
}
function calc_factorial(float $n): float
{
  if ($n < 0 || floor($n) != $n)
    throw new Exception("Факториал определён только для неотрицательных целых чисел");
  if ($n == 0 || $n == 1)
    return 1;
  return calc_mul($n, calc_factorial($n - 1));
}

function tokenize(string $expr): array
{
  $tokens = [];
  $i = 0;
  $len = strlen($expr);

  while ($i < $len) {
    $ch = $expr[$i];

    if ($ch === ' ') {
      $i++;
      continue;
    }

    // Числа (включая дробные)
    if (ctype_digit($ch) || $ch === '.') {
      $num = '';
      while ($i < $len && (ctype_digit($expr[$i]) || $expr[$i] === '.')) {
        $num .= $expr[$i];
        $i++;
      }
      $tokens[] = ['type' => 'num', 'val' => (float) $num];
      continue;
    }

    // функции: sqrt, ln, log, fact, константы: pi, e
    if (ctype_alpha($ch)) {
      $word = '';
      while ($i < $len && ctype_alpha($expr[$i])) {
        $word .= $expr[$i++];
      }
      $word = strtolower($word);
      if (!in_array($word, ['sqrt', 'ln', 'log', 'fact', 'pi', 'e'])) {
        throw new Exception("Неизвестная функция/константа: $word");
      }
      $tokens[] = ['type' => 'func', 'val' => $word];
      continue;
    }

    // Операторы и скобки
    if (in_array($ch, ['+', '-', '*', '/', '^', '(', ')'])) {
      $tokens[] = ['type' => 'op', 'val' => $ch];
      $i++;
      continue;
    }

    throw new Exception("Неизвестный символ: $ch");
  }

  return $tokens;
}

//  парсер — рекурсивный спуск
class Parser
{
  private array $tokens;
  private int $pos = 0;

  public function __construct(array $tokens)
  {
    $this->tokens = $tokens;
  }

  private function peek(): ?array
  {
    return $this->tokens[$this->pos] ?? null;
  }

  private function consume(): array
  {
    return $this->tokens[$this->pos++];
  }

  private function expect(string $type, string $val): array
  {
    $t = $this->peek();
    if (!$t || $t['type'] !== $type || $t['val'] !== $val) {
      throw new Exception("Ожидалось '$val', получено: " . ($t ? $t['val'] : 'конец'));
    }
    return $this->consume();
  }

  public function parse(): float
  {
    $result = $this->parseExpr();
    if ($this->peek() !== null) {
      throw new Exception("Неожиданный токен: " . $this->peek()['val']);
    }
    return $result;
  }

  private function parseExpr(): float
  {
    $val = $this->parseTerm();
    while (($t = $this->peek()) && $t['type'] === 'op' && in_array($t['val'], ['+', '-'])) {
      $op = $this->consume()['val'];
      $right = $this->parseTerm();
      $val = $op === '+' ? calc_add($val, $right) : calc_sub($val, $right);
    }
    return $val;
  }

  private function parseTerm(): float
  {
    $val = $this->parseFactor();
    while (($t = $this->peek()) && $t['type'] === 'op' && in_array($t['val'], ['*', '/'])) {
      $op = $this->consume()['val'];
      $right = $this->parseFactor();
      $val = $op === '*' ? calc_mul($val, $right) : calc_div($val, $right);
    }
    return $val;
  }

  private function parseFactor(): float
  {
    $base = $this->parseBase();
    if (($t = $this->peek()) && $t['type'] === 'op' && $t['val'] === '^') {
      $this->consume();
      $exp = $this->parseFactor();
      return calc_pow($base, $exp);
    }
    return $base;
  }

  private function parseBase(): float
  {
    $t = $this->peek();
    if (!$t)
      throw new Exception("Неожиданный конец выражения");

    // Унарный минус
    if ($t['type'] === 'op' && $t['val'] === '-') {
      $this->consume();
      return calc_mul(-1, $this->parseFactor());
    }

    // Функции с одним аргументом
    if ($t['type'] === 'func' && in_array($t['val'], ['sqrt', 'ln', 'log', 'fact'])) {
      $fn = $this->consume()['val'];
      $this->expect('op', '(');
      $arg = $this->parseExpr();
      $this->expect('op', ')');
      return match ($fn) {
        'sqrt' => calc_root($arg),
        'ln' => calc_ln($arg),
        'log' => calc_log($arg),
        'fact' => calc_factorial($arg),
      };
    }

    // Константы
    if ($t['type'] === 'func' && $t['val'] === 'pi') {
      $this->consume();
      return M_PI;
    }
    if ($t['type'] === 'func' && $t['val'] === 'e') {
      $this->consume();
      return M_E;
    }

    // Скобки
    if ($t['type'] === 'op' && $t['val'] === '(') {
      $this->consume();
      $val = $this->parseExpr();
      $this->expect('op', ')');
      return $val;
    }

    // Число
    if ($t['type'] === 'num') {
      return $this->consume()['val'];
    }

    throw new Exception("Неожиданный токен: {$t['val']}");
  }
}

function validate(string $expr): void
{
  if (strlen($expr) > 500) {
    throw new Exception("Выражение слишком длинное");
  }
  if (!preg_match('/^[\d\s\+\-\*\/\^\(\)sqrtlnogfacipe\.]+$/i', $expr)) {
    throw new Exception("Выражение содержит недопустимые символы");
  }
  // проверка баланса скобок
  $depth = 0;
  for ($i = 0; $i < strlen($expr); $i++) {
    if ($expr[$i] === '(')
      $depth++;
    if ($expr[$i] === ')')
      $depth--;
    if ($depth < 0)
      throw new Exception("Несбалансированные скобки");
  }
  if ($depth !== 0)
    throw new Exception("Несбалансированные скобки");
}


header('Content-Type: text/html; charset=utf-8');

$result = null;
$error = null;
$expr = null;

// POST -> вычислить и редиректнуть с GET-параметром
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $expr = trim($_POST['expression'] ?? '');
  try {
    if ($expr === '')
      throw new Exception("Введите выражение");
    validate($expr);
    $tokens = tokenize($expr);
    $parser = new Parser($tokens);
    $value = $parser->parse();

    // Форматирование: убираем лишние нули у целых
    $formatted = (floor($value) == $value && abs($value) < 1e15)
      ? number_format($value, 0, '.', '')
      : rtrim(number_format($value, 10, '.', ''), '0');
    $formatted = rtrim($formatted, '.');

    header("Location: ?expr=" . urlencode($expr) . "&result=" . urlencode($formatted));
    exit;
  } catch (Exception $e) {
    header("Location: ?expr=" . urlencode($expr) . "&error=" . urlencode($e->getMessage()));
    exit;
  }
}

// GET → показать результат или ошибку
if (isset($_GET['result'])) {
  $result = htmlspecialchars($_GET['result']);
  $expr = htmlspecialchars($_GET['expr'] ?? '');
}
if (isset($_GET['error'])) {
  $error = htmlspecialchars($_GET['error']);
  $expr = htmlspecialchars($_GET['expr'] ?? '');
}
?>

<?php
readfile('index.html')
  ?>