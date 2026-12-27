# DCIT 201 Assignment 2: OOP Principles in PHP

**Name:** Bernard Owusu Frimpong
**Student ID:** 22475387
**Repository:** https://github.com/Bernardfrimps4522/dcit201-assignment2-php-22475387

## How to run
Requires PHP 8.1 or later.

```
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

## Question 1

### Output
```
Student: Ama Mensah (10912345)
Average with no scores: 0

addScore('DCIT 201', 85): added
addScore('DCIT 203', 72.5): added
addScore('MATH 223', 64): added
addScore('DCIT 205', 105): rejected
addScore('DCIT 205', -1): rejected
addScore('DCIT 201', 90): rejected
addScore('dcit201', 50): rejected

Courses: 3
DCIT 201 score: 85
Average: 73.83
Grade for DCIT 201: A
Grade for DCIT 203: B
Grade for MATH 223: C
Grade for STAT 111: N/A

New name: Ama K. Mensah
Caught: Name cannot be empty.
Caught: Student ID must be exactly 8 digits.
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId
```

### Answer
`private` controls **who** can access a property: only code inside the class. `readonly` controls **how often** it can be written: once, after which not even the class can change it.

`$studentId` is public so other code can read it, and readonly so nobody can change it. `$scores` must change as courses are added, so it cannot be readonly. It is private so that every score has to pass the checks in `addScore()`.

## Question 2

### Output
```
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 18.50, expires 2026-11-15
Electric Kettle (EL-001) - GHS 150.00, 12-month warranty
Galaxy A15 (PH-001) - GHS 1,800.00, 24-month warranty, 128GB storage

Checked on 2026-12-22:
FD-001: not expired
FD-002: expired

After 10% discount (price 1620):
Galaxy A15 (PH-001) - GHS 1,620.00, 24-month warranty, 128GB storage
Caught: Discount must be between 0 and 100.
Caught: Expiry date must be a valid Y-m-d date.

SmartPhone instanceof Product: yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Answer
`$name` is `protected`, so the class and all its subclasses, including grandchildren such as `SmartPhone`, can use it. `$sku` is `private` to `Product`, so only code written in `Product` can use it. Subclasses read it through `getSku()`.

Overriding `getSku()` in `FoodItem` gives:
```
PHP Fatal error:  Cannot override final method Product::getSku() in /tmp/override.php on line 41
```
`final` forbids subclasses from overriding a method. PHP detects this when it declares the class, so it is a fatal error that `try/catch` cannot handle. This guarantees that every product returns its SKU the same way.

`getSummary()` is deliberately not final, because the question requires subclasses to extend it.

## Question 3

### Output
```
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50

Rejected 12345: Phone number must be 10 digits starting with 0.
Rejected 2412345678: Phone number must be 10 digits starting with 0.
Rejected 02412345AB: Phone number must be 10 digits starting with 0.
```

### Answer
`checkout()` accepts any `PaymentMethod` and calls `getName()` and `getFee()`. PHP runs the version belonging to the actual object passed in, so the same lines give different results.

To support a gift voucher, I would write a new class, for example `GiftVoucher implements PaymentMethod`, with its own `getName()` and `getFee()`, and create an object of it where needed. `checkout()`, the interface and the existing classes would not change.

## Question 4

### Output
```
ID,Name,Score
10912345,Ama Mensah,85
10923456,Kofi Boateng,72
10934567,Efua Owusu,64
Records: 3. Generated on 2026-12-22

Saved to output/lab-scores.csv

# DCIT 201 Lab Scores

| ID | Name | Score |
| --- | --- | --- |
| 10912345 | Ama Mensah | 85 |
| 10923456 | Kofi Boateng | 72 |
| 10934567 | Efua Owusu | 64 |

Records: 3. Generated on 2026-12-22

Saved to output/lab-scores.md

Caught: Cannot instantiate abstract class ReportExporter
```

### Answer
`export()` is final because the order (header, rows, footer) is the same for every report and no subclass should change it. `formatHeader()` and `formatRow()` are abstract because each format writes them differently, so every subclass must supply them. This is the Template Method pattern.

- The **interface** `Exportable` is the contract: what an exporter can do. `saveReport()` depends only on this.
- The **abstract class** `ReportExporter` holds the shared data and steps, and leaves the formatting to subclasses. It cannot be instantiated.
- The **trait** `Timestampable` is reusable code that any class can include, without needing a parent-child relationship.

## Use of AI tools
I did it by myself and later used AI to correct my mistakes, test programs and draft README answers for all four questions. [Describe what you then checked, changed or rewrote.]
