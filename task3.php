<?php
declare(strict_types=1);

require_once __DIR__ . '/classes/Loggable.php';
header('Content-Type: text/plain; charset=UTF-8');

trait Timestampable
{
    private DateTimeImmutable $createdAt;

    public function setCreatedAt(): void
    {
        $this->createdAt = new DateTimeImmutable();
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }
}

class Order
{
    use Loggable, Timestampable;

    public function __construct(private string $item)
    {
        $this->setCreatedAt();
        $this->log("Создан заказ: {$this->item}");
    }
}

class User
{
    use Loggable;

    public function __construct(string $name)
    {
        $this->log("Создан пользователь: {$name}");
    }
}

echo "Задание 3. Логирование и временные метки\n\n";
$order = new Order('Книга');
$user = new User('Анна');
echo 'Время создания заказа: ' . $order->getCreatedAt()->format('Y-m-d H:i:s') . PHP_EOL;
$order->log('Заказ принят');
echo "Журнал заказа:\n";
$order->printLogs();
echo "\nЖурнал пользователя:\n";
$user->printLogs();
