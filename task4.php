<?php
declare(strict_types=1);

require_once __DIR__ . '/classes/Loggable.php';
header('Content-Type: text/plain; charset=UTF-8');

trait JsonExporter
{
    public function describe(): string
    {
        return json_encode(['title' => $this->title], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    }
}

trait XmlExporter
{
    public function describe(): string
    {
        $title = htmlspecialchars($this->title, ENT_XML1 | ENT_QUOTES, 'UTF-8');
        return "<report><title>{$title}</title></report>";
    }
}

class Report
{
    use JsonExporter, XmlExporter {
        JsonExporter::describe insteadof XmlExporter;
        XmlExporter::describe as describeAsXml;
    }

    public function __construct(private string $title) {}
}

trait CrudOperations
{
    use Loggable;

    private array $records = [];

    public function create(int $id, string $name): void
    {
        $this->records[$id] = $name;
        $this->log("Создана запись #{$id}");
    }

    public function read(int $id): ?string
    {
        return $this->records[$id] ?? null;
    }

    public function update(int $id, string $name): bool
    {
        if (!isset($this->records[$id])) {
            return false;
        }
        $this->records[$id] = $name;
        $this->log("Обновлена запись #{$id}");
        return true;
    }

    public function delete(int $id): bool
    {
        if (!isset($this->records[$id])) {
            return false;
        }
        unset($this->records[$id]);
        $this->log("Удалена запись #{$id}");
        return true;
    }
}

class Product
{
    use CrudOperations;
}

echo "Задание 4. Конфликт и композиция трейтов\n\n";
$report = new Report('Продажи & заказы');
echo $report->describe() . PHP_EOL;
echo $report->describeAsXml() . PHP_EOL;

$product = new Product();
$product->create(1, 'Книга');
echo "\nЧтение записи: " . $product->read(1) . PHP_EOL;
$product->update(1, 'Учебник');
echo 'После изменения: ' . $product->read(1) . PHP_EOL;
$product->delete(1);
echo 'После удаления: ' . ($product->read(1) ?? 'запись отсутствует') . PHP_EOL;
$product->log('Проверка завершена');
$product->printLogs();
