<?php
declare(strict_types=1);

/**
 * Итератор, который возвращает квадраты целых чисел заданного диапазона.
 */
final class NumbersSquared implements Iterator
{
    /** Первое число диапазона. */
    private int $start;

    /** Последнее число диапазона. */
    private int $end;

    /** Число, обрабатываемое в данный момент. */
    private int $current;

    /**
     * Создаёт итератор для последовательности от start до end включительно.
     */
    public function __construct(int $start, int $end)
    {
        $this->start = $start;
        $this->end = $end;
        $this->current = $start;
    }

    /** Перемещает итератор в начало диапазона. */
    public function rewind(): void
    {
        $this->current = $this->start;
    }

    /** Проверяет, не завершилась ли последовательность. */
    public function valid(): bool
    {
        return $this->current <= $this->end;
    }

    /** Переходит к следующему числу. */
    public function next(): void
    {
        $this->current++;
    }

    /** Возвращает исходное число как ключ итерации. */
    public function key(): int
    {
        return $this->current;
    }

    /** Возвращает квадрат текущего числа. */
    public function current(): int
    {
        return $this->current ** 2;
    }
}

$obj = new NumbersSquared(3, 7);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Лабораторная работа № 4 — NumbersSquared</title>
    <style>
        body { margin: 0; padding: 38px 18px; background: #f3f5f9; color: #172033; font: 16px/1.6 Arial, sans-serif; }
        main { width: min(760px, 100%); margin: auto; padding: 28px; background: white; border: 1px solid #e3e8f0; border-radius: 15px; }
        pre { overflow-x: auto; padding: 18px; color: #e8edf8; background: #182235; border-radius: 10px; }
        a { color: #3156ac; }
        img { width: 100%; height: auto; border: 1px solid #e3e8f0; border-radius: 10px; }
    </style>
</head>
<body>
<main>
    <h1>Итератор NumbersSquared</h1>
    <p>Объект проходит по целым числам от 3 до 7 включительно и возвращает квадрат каждого числа.</p>
    <pre><?php
foreach ($obj as $num => $square) {
    echo 'Квадрат числа ' . $num . ' = ' . $square . PHP_EOL;
}
?></pre>
    <h2>Диаграмма класса</h2>
    <img src="numbers_squared.svg" alt="Диаграмма класса NumbersSquared">
    <p><a href="numbers_squared.puml">Исходная диаграмма PlantUML</a></p>
    <p><a href="news/news.php">Открыть новостную ленту из лабораторной № 4</a></p>
    <p><a href="../index.html">← Все лабораторные работы</a></p>
</main>
</body>
</html>
