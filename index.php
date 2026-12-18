<?php
$file = 'history.txt';
$num1 = $_POST['num1'] ?? '0';
$num2 = $_POST['num2'] ?? '0';
$op   = $_POST['op'] ?? '+';
$result = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!is_numeric($num1) || !is_numeric($num2)) {
        $result = 'Введіть коректні числа';
    } else {
        $a = (float)$num1;
        $b = (float)$num2;

        if ($op === '+') $result = $a + $b;
        elseif ($op === '-') $result = $a - $b;
        elseif ($op === '*') $result = $a * $b;
        elseif ($op === '/') $result = ($b != 0) ? $a / $b : 'Ділення на нуль';

        if (is_numeric($result)) {
            file_put_contents($file, "$a $op $b = $result\n", FILE_APPEND);
        }
    }
}

$history = file_exists($file) ? file($file, FILE_IGNORE_NEW_LINES) : [];
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Калькулятор</title>
    <style>
        .calc { display: flex; align-items: center; gap: 8px; }
        .ops { display: flex; flex-direction: column; }
    </style>
</head>
<body>
    <p>Калькулятор</p>

    <form method="post" class="calc">
        <input type="text" name="num1" value="<?= htmlspecialchars($num1) ?>">

        <div class="ops">
            <label><input type="radio" name="op" value="+" <?= $op === '+' ? 'checked' : '' ?>> +</label>
            <label><input type="radio" name="op" value="-" <?= $op === '-' ? 'checked' : '' ?>> -</label>
            <label><input type="radio" name="op" value="/" <?= $op === '/' ? 'checked' : '' ?>> /</label>
            <label><input type="radio" name="op" value="*" <?= $op === '*' ? 'checked' : '' ?>> *</label>
        </div>

        <input type="text" name="num2" value="<?= htmlspecialchars($num2) ?>">

        <button type="submit">Обчислити</button>
    </form>

    <?php if ($result !== ''): ?>
        <p>Результат: <?= $result ?></p>
    <?php endif; ?>

    <h3>Історія</h3>
    <ul>
        <?php foreach ($history as $line): ?>
            <li><?= htmlspecialchars($line) ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>