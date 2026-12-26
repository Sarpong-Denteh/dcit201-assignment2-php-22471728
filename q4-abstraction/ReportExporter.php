<?php
declare(strict_types=1);

// Name: DENTEH SARPONG | Student ID: 22471728 | Question: Q4 Abstraction

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on {$date}";
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract public function formatHeader(array $columns): string;
    abstract public function formatRow(array $row): string;

    public function formatFooter(int $count): string
    {
        return "Records: {$count}\n" . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        if ($rows === []) {
            return $this->formatHeader([])
                . "\n"
                . $this->formatFooter(0);
        }

        $columns = array_keys($rows[0]);
        $lines = [$this->formatHeader($columns)];

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        $lines[] = $this->formatFooter(count($rows));
        return implode("\n", $lines);
    }
}

class CsvExporter extends ReportExporter
{
    public function formatHeader(array $columns): string
    {
        return implode(',', $columns);
    }

    public function formatRow(array $row): string
    {
        $values = array_map(
            static fn (mixed $value): string => str_replace(
                ['"', "\n", "\r"],
                ['""', ' ', ' '],
                (string) $value
            ),
            array_values($row)
        );

        return implode(',', array_map(
            static fn (string $value): string => str_contains($value, ',')
                || str_contains($value, '"')
                || str_contains($value, "\n")
                    ? '"' . str_replace('"', '""', $value) . '"'
                    : $value,
            $values
        ));
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}

class MarkdownExporter extends ReportExporter
{
    public function formatHeader(array $columns): string
    {
        $heading = '# ' . $this->title;
        $header = '| ' . implode(' | ', $columns) . ' |';
        $separator = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';
        return "{$heading}\n{$header}\n{$separator}";
    }

    public function formatRow(array $row): string
    {
        $values = array_map(
            static fn (mixed $value): string => str_replace(
                ['|', "\n", "\r"],
                ['\\|', ' ', ' '],
                (string) $value
            ),
            array_values($row)
        );
        return '| ' . implode(' | ', $values) . ' |';
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $projectRoot = dirname(__DIR__);
    $outputDirectory = $projectRoot . '/output';
    if (!is_dir($outputDirectory)) {
        mkdir($outputDirectory, 0777, true);
    }

    $relativePath = "output/{$basename}.{$e->getFileExtension()}";
    file_put_contents($projectRoot . '/' . $relativePath, $e->export($rows));
    return $relativePath;
}
