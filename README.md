# DCIT 201 Assignment 2 (PHP)

**Name:** Iibimiteeny Blossom aliodi  
**Student ID:** 22440481  
**Repository:** https://github.com/blossom2007158/dcit201-assignment2-php-22440481

## How to run

From the repository folder:


php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php


## Question 1: Encapsulation


Student: Iibimiteeny Blossom aliodi (22440481)

DCIT 201 (85): added
DCIT 203 (72.5): added
MATH 223 (58): added
DCIT 205 (105): rejected
DCIT 201 (60): rejected
dcit201 (70): rejected

Courses: 3
Average: 71.83
DCIT 201 score: 85
Grade for DCIT 201: A
Grade for DCIT 203: B
Grade for MATH 223: D+
Grade for STAT 111: N/A

Empty name: Name cannot be empty.
Private access: Cannot access private property StudentRecord::$scores
Readonly change: Cannot modify readonly property StudentRecord::$studentId
Bad ID: Student ID must be exactly 8 digits.


private controls who can access a property: only code inside the class. readonly controls whether it can change: it is set once. $studentId is public readonly because others may read it but it must never change. $scores is private because it does change, but only through addScore(), which checks each score.

## Question 2: Inheritance


Jasmine Rice 5kg (FD-001) - GHS 120.00 - Expires: 2027-08-31
Fresh Milk 1L (FD-002) - GHS 18.50 - Expires: 2026-11-15
Electric Kettle (EL-001) - GHS 150.00 - Warranty: 12 months
Galaxy A15 (PH-001) - GHS 1800.00 - Warranty: 24 months - Storage: 128GB
Rice: not expired
Milk: expired
After discount: Galaxy A15 (PH-001) - GHS 1620.00 - Warranty: 24 months - Storage: 128GB
Phone is a Product: true
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product


SmartPhone can use $this->name because it is protected, so subclasses can access it. It cannot use $this->sku because sku is private to Product, so it must use getSku(). Overriding getSku() in FoodItem gave this error, because the method is final:


Fatal error: Cannot override final method Product::getSku() in C:\Users\HP\Documents\GitHub\dcit201-assignment2-php-22440481\q2-inheritance\FoodItem.php on line 24


## Question 3: Polymorphism


Amount: GHS 200.00 | MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Rejected: Phone number must be 10 digits starting with 0.


checkout() works with any object that implements PaymentMethod. PHP calls that object's own getName() and getFee(), so each result differs although the function never changes. To add a gift voucher, I would create a GiftVoucher class that implements PaymentMethod. I would not need to change checkout(), the interface or the other classes.

## Question 4: Abstraction


Student ID,Name,Score
22440481,Iibimiteeny Blossom aliodi,85
23456789,Kofi Boateng,72
34567890,Esi Owusu,91
Records: 3. Generated on 2026-12-29

Saved to output/lab-scores.csv

# Lab Scores

| Student ID | Name | Score |
| --- | --- | --- |
| 22440481 | Iibimiteeny Blossom aliodi | 85 |
| 23456789 | Kofi Boateng | 72 |
| 34567890 | Esi Owusu | 91 |

Records: 3. Generated on 2026-12-29

Saved to output/lab-scores.md

Cannot instantiate abstract class ReportExporter


export() is final so every exporter follows the same steps: header, rows, footer. formatHeader() and formatRow() are abstract because each format writes them differently. The interface states what an exporter can do, the abstract class holds the shared process and data, and the trait provides reusable timestamp code.