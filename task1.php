<?php
declare(strict_types=1);

header('Content-Type: text/plain; charset=UTF-8');

interface Shape
{
    public function area(): float;
    public function perimeter(): float;
}

class Rectangle implements Shape
{
    public function __construct(private float $width, private float $height) {}

    public function area(): float { return $this->width * $this->height; }
    public function perimeter(): float { return 2 * ($this->width + $this->height); }
}

class Circle implements Shape
{
    public function __construct(private float $radius) {}

    public function area(): float { return M_PI * $this->radius ** 2; }
    public function perimeter(): float { return 2 * M_PI * $this->radius; }
}

echo "Задание 1. Геометрические фигуры\n\n";
$figures = [new Rectangle(3, 4), new Circle(2), new Rectangle(5, 6), new Circle(4)];
foreach ($figures as $figure) {
    printf("%s: площадь %.2f, периметр %.2f\n", $figure::class, $figure->area(), $figure->perimeter());
}
