<?php
declare(strict_types=1);
// Name: Bernard Owusu Frimpong | Student ID: 22475387 | Question 4

require __DIR__ . '/exporters.php';

chdir(__DIR__); // so output/ is always created inside this folder

$rows = [
    ['ID' => '10912345', 'Name' => 'Ama Mensah', 'Score' => 85],
    ['ID' => '10923456', 'Name' => 'Kofi Boateng', 'Score' => 72],
    ['ID' => '10934567', 'Name' => 'Efua Owusu', 'Score' => 64],
];

$date = date('Y-m-d');
$exporters = [
    new CsvExporter('DCIT 201 Lab Scores', $date),
    new MarkdownExporter('DCIT 201 Lab Scores', $date),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . "\n";
    echo 'Saved to ' . saveReport($exporter, $rows, 'lab-scores') . "\n\n";
}

try {
    new ReportExporter('Test', $date);
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}
