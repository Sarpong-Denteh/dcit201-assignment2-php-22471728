# DCIT 201 Assignment 2 - PHP

**Full name:** DENTEH SARPONG  
**Student ID:** 22471728  
**Public repository:** https://github.com/Sarpong-Denteh/dcit201-assignment2-php-22471728

## How to run

From the repository root:

```bash
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

## Question 1: Encapsulation

### README answer

`private` prevents access to a property outside the class, but a private property can still be changed by methods inside the class. `readonly` prevents a property from being changed after it is initialized, but it does not make the property private. `$studentId` is public and readonly so it can be read by client code while remaining permanently fixed after construction. `$scores` is private because external code must not modify or access the score data directly; scores must pass through `addScore()`.

### Output

```text
Name: Ama Mensah
Valid DCIT 201 score: added
Valid MATH 101 score: added
Above 100 score: rejected
Below 0 score: rejected
Duplicate course: rejected
Bad course code: rejected
Course count: 2
Average: 79.25
DCIT 201 grade: A
MATH 101 grade: B+
Missing course grade: N/A
Empty-name test: Name cannot be empty.
Invalid student-ID test: Student ID must be exactly 8 digits.
Private scores test: Cannot access private property StudentRecord::$scores
Readonly studentId test: Cannot modify readonly property StudentRecord::$studentId
```

## Question 2: Inheritance

### README answer

`SmartPhone` can use `$this->name` because `name` is `protected` in `Product`, so it is accessible to `Product` and every subclass. It cannot use `$this->sku` because `sku` is `private` in `Product` and private members belong only to `Product`, even though subclasses inherit the object.

Trying to override `getSku()` in `FoodItem` with this class definition would produce:

```text
Cannot override final method Product::getSku()
```

This happens because `getSku()` is declared `final` in `Product`, and PHP intentionally prevents subclasses from replacing it.

### Output

```text
Expired food: Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry: 2026-10-01 | isExpired: yes
Fresh food: Fresh Milk (FD-002) - GHS 18.50 | Expiry: 2027-02-20 | isExpired: no
Electronic: Laptop (EL-001) - GHS 3,500.00 | Warranty: 24 months
Phone: Campus Phone X (PH-001) - GHS 2,400.00 | Warranty: 12 months | Storage: 128GB
Phone after 10% discount: Campus Phone X (PH-001) - GHS 2,160.00 | Warranty: 12 months | Storage: 128GB
SmartPhone instanceof SmartPhone: yes
SmartPhone instanceof ElectronicItem: yes
SmartPhone instanceof Product: yes
Parent class: ElectronicItem
```

## Question 3: Polymorphism

### README answer

`checkout()` keeps the same code because it depends on the `PaymentMethod` interface rather than a particular class. PHP dynamically calls the object's own `getName()` and `getFee()` implementations, so each object provides the same operation with its own behavior.

To support a gift voucher, add a `GiftVoucher` class that implements `PaymentMethod` and defines `getName()` and `getFee()`. Nothing in `checkout()` needs to change, and it can use the new object in the payment array as long as it implements the interface.

### Output

```text
Amount: GHS 200.00 | Method: MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 9012 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: GCB Bank Transfer | Fee: GHS 3.50 | Total: GHS 203.50
Total fees for all methods: GHS 10.50
Invalid mobile money test: Mobile money phone must be 10 digits starting with 0.
```

## Question 4: Abstraction

### README answer

`export()` is `final` because it defines the required export sequence once: build the header, format every row, and build the footer. Subclasses must not replace that workflow. `formatHeader()` and `formatRow()` are abstract because their formatting differs between CSV and Markdown.

The `Exportable` interface defines the public contract, `saveReport()` requires, and that both exporter classes implement. The abstract `ReportExporter` class provides the shared export workflow and footer behavior while leaving only format-specific details to subclasses. The `Timestampable` trait supplies reusable timestamp formatting through `stamp()` to the exporter hierarchy.

### Output

```text
CSV export:
Student ID,Name,Score
22471728,Ama Mensah,82
22471729,Kwame Boateng,76
22471730,Akosua Addo,68
Records: 3
Generated on 2026-12-26

Markdown export:
# Student Lab Scores
| Student ID | Name | Score |
| --- | --- | --- |
| 22471728 | Ama Mensah | 82 |
| 22471729 | Kwame Boateng | 76 |
| 22471730 | Akosua Addo | 68 |
Records: 3
Generated on 2026-12-26

Saved: output/student-scores.csv
Saved: output/student-scores.md
Abstract-class test: Cannot instantiate abstract class ReportExporter
```

## AI tool statement

I used Copilot AI to explain PHP object-oriented concepts and error messages, design the class structure, implement the assignment files, and validate the command-line output. I reviewed the generated code and test outputs before submission.
