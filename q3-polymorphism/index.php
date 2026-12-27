<?php
declare(strict_types=1);
// Name: Bernard Owusu Frimpong | Student ID: 22475387 | Question 3

require __DIR__ . '/payments.php';

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111111111111234'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$amount = 200.0;
$totalFees = 0.0;
foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}
printf("Total fees: GHS %.2f\n\n", $totalFees);

foreach (['12345', '2412345678', '02412345AB'] as $badNumber) {
    try {
        new MobileMoney(Network::Telecel, $badNumber);
    } catch (InvalidArgumentException $e) {
        echo "Rejected $badNumber: {$e->getMessage()}\n";
    }
}
