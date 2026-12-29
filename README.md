# dcit201-assignment2-php-22485193
Name: BESS KUUKUA ASEDA BASSAW
ID: 22485193
Repository: https://github.com/bess-ss/dcit201-assignment2-php-22485193

##Question 1: Encapsulation
Output:
```
Name: Lauren Bastian
Average with no scores: 0
Add DCIT 201: false
Add DCIT 203: false
Add MATH 223: false
Score above 100: false
Score below 0: false
Duplicate course: false
Bad course code: false
DCIT 201 score: 
Courses: 0
Average: 0
DCIT 201 grade: N/A
DCIT 203 grade: N/A
MATH 223 grade: N/A
CBAS 210 grade: N/A
Caught: Name cannot be empty
Caught: Student ID must be an 8-digit number.
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId
```
private controls who can access a property: only code inside the class can. readonly controls changes: the property can be set once and never changed again.

$studentId is public and readonly because other code may read it, but it must never change. $scores is private because it must only be changed through addScore(), which checks the rules.

##Question 2: Inheritance
Output:
```
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00 | Expires: 2026-12-01
Electric Kettle (EL-001) - GHS 180.00 | Warranty: 12 months
Galaxy S26 Ultra (PH-001) - GHS 1,800.00 | Warranty: 24 months | Storage: 128GB
FD-001 expired: No
FD-002 expired: Yes
After 10% discount: Galaxy S26 Ultra (PH-001) - GHS 1,620.00 | Warranty: 24 months | Storage: 128GB
New price: 1620
SmartPhone is a Product: Yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```
SmartPhone can use $this->name because it is protected so child classes can access it. It cannot use $this->sku because sku is private, so only code inside Product can access it. It can still read it through getSku().

Error when FoodItem overrides getSku():

```
Fatal error: Cannot override final method Product::getSku()
```
This happens because getSku() is declared final in Product, so child classes are not allowed to override it.

##Question 3: Polymorphism
Output:
```
Amount: GHS 200.00 | Method: MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 7234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Caught: Phone number must be 10 digits starting with 0
```
checkout() accepts any PaymentMethod and only calls getName() and getFee(). Each class has its own version of those methods, so PHP runs the version that belongs to the object passed in.

To add a gift voucher, I would create a new GiftVoucher class that implements PaymentMethod, with getName() and getFee(), and require its file and create one in index.php. I would not need to change checkout(), the interface or the other payment classes.

##Question 4: Abstraction
Output:
```
ID,Name,Score
22575937,Temperence Brennan,85
22496193,Seeley Booth,72
22562288,Daniel Hodgins,64
3 records. Generated on2026-12-29

Saved to output/lab-scores.csv

# Lab Scores

| ID | Name | Score |
| --- | --- | --- |
| 22575937 | Temperence Brennan | 85 |
| 22496193 | Seeley Booth | 72 |
| 22562288 | Daniel Hodgins | 64 |

3 records. Generated on2026-12-29

Saved to output/lab-scores.md

Caught: Cannot instantiate abstract class ReportExporter
```
export() is final because the steps (header, rows, footer) must be the same for every exporter. formatHeader() and formatRow() are abstract because each exporter formats them differently, so each child class must write its own.

The interface Exportable says what an exporter can do. The abstract class ReportExporter holds the shared steps and data, and cannot be created directly. The trait Timestampable is a reusable method that can be added to any class.

## AI Use
i used AI to check for and correct bugs in the code and to generate the commit messages.