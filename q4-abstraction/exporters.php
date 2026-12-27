<?php
declare(strict_types=1);
// Name: Bernard Owusu Frimpong | Student ID: 22475387 | Question 4

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(protected string $title, protected string $date)
    {
    }

    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: $count. " . $this->stamp($this->date);
    }

    // The fixed steps; subclasses only decide how each part looks
    final public function export(array $rows): string
    {
        if ($rows === []) {
            throw new InvalidArgumentException('There are no rows to export.');
        }

        $lines = [$this->formatHeader(array_keys($rows[array_key_first($rows)]))];
        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }
        $lines[] = $this->formatFooter(count($rows));

        return implode("\n", $lines) . "\n";
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return $this->formatRow($columns);
    }

    protected function formatRow(array $row): string
    {
        $cells = [];
        foreach ($row as $value) {
            $value = (string) $value;
            // Quote values that would otherwise break the columns
            if (strpbrk($value, ",\"\r\n") !== false) {
                $value = '"' . str_replace('"', '""', $value) . '"';
            }
            $cells[] = $value;
        }
        return implode(',', $cells);
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $divider = str_repeat('| --- ', count($columns)) . '|';
        return "# {$this->title}\n\n" . $this->formatRow($columns) . "\n" . $divider;
    }

    protected function formatRow(array $row): string
    {
        $cells = [];
        foreach ($row as $value) {
            $cells[] = str_replace('|', '\|', (string) $value); // | would start a new cell
        }
        return '| ' . implode(' | ', $cells) . ' |';
    }

    // The blank line keeps the footer out of the table
    protected function formatFooter(int $count): string
    {
        return "\n" . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (!is_dir('output')) {
        mkdir('output');
    }
    $path = "output/$basename." . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));
    return $path;
}
