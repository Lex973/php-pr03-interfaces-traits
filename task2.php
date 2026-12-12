<?php
declare(strict_types=1);

header('Content-Type: text/plain; charset=UTF-8');

interface Loggable
{
    public function log(string $message): void;
    public function getLogs(): array;
}

interface Storable
{
    public function save(): bool;
    public function load(int $id): mixed;
}

class Article implements Loggable, Storable
{
    private array $logs = [];

    public function __construct(private string $title, private string $text) {}

    public function log(string $message): void { $this->logs[] = $message; }
    public function getLogs(): array { return $this->logs; }

    public function save(): bool
    {
        $this->log('Статья сохранена');
        return true;
    }

    public function load(int $id): mixed
    {
        return ['id' => $id, 'title' => $this->title, 'text' => $this->text];
    }
}

function process(Storable $item): void
{
    echo $item->save() ? "Сохранение выполнено\n" : "Ошибка сохранения\n";
}

echo "Задание 2. Несколько интерфейсов\n\n";
$article = new Article('Мой блог', 'Первая заметка о PHP.');
$article->log('Статья подготовлена');
process($article);
$row = $article->load(42);
echo "Заглушка load(): #{$row['id']} — {$row['title']}. {$row['text']}\n";
echo "Журнал:\n" . implode(PHP_EOL, $article->getLogs()) . PHP_EOL;
