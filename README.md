DCIT 201 Assignment 2 – Object-Oriented Programming in PHP
Student Information

Full Name: Noah Abalo
Student ID: 22453602
Course: DCIT 201 – Programming I
Repository: https://github.com/Noah1-sys/dcit201-assignment2-php-22453602

How to Run the Questions
Open the terminal in the main project folder.

Question 1 – Encapsulation
cd q1-encapsulation
php index.php

Question 2 – Inheritance
cd ../q2-inheritance
php index.php

Question 3 – Polymorphism
cd ../q3-polymorphism
php index.php

Question 4 – Abstraction
cd ../q4-abstraction
php index.php

Question 1: Encapsulation – Student Academic Record

Output
The program tests valid scores, invalid scores, duplicate courses, invalid course codes, average calculation, grades, empty names, private property access and readonly student IDs.

Valid score DCIT 201: true
Valid score DCIT 202: true
Valid score DCIT 203: true

Invalid score above 100: false
Duplicate course: false
Invalid course code: false

Average: 77.33

Grade DCIT 201: A
Grade DCIT 202: B+
Grade DCIT 203: C+
Grade for missing course: N/A

Empty name caught: Student name cannot be empty.
Private scores cannot be accessed directly.
Readonly student ID cannot be changed.
Invalid student ID caught.

Explanation: Private vs Readonly

A private property can only be accessed directly from within the class where it is declared. This protects important data from being accessed or changed directly by outside code.
A readonly property can be read from outside the class, but it cannot be reassigned after initialization.

The $studentId property is public and readonly because other parts of the program need to identify the student, but the ID must not change after the record is created.

The $scores property is private because scores must only be added through the addScore() method, which checks that the course code and score are valid.

Question 2: Inheritance – Campus Shop Products

Output
The program creates two food items, an electronic item and a smartphone. It displays their summaries, checks expiry dates, applies a discount and tests inheritance.

Jasmine Rice 5kg (FD-001) - GHS 120.00
Fresh Milk (FD-002) - GHS 25.00
HP Laptop (EL-001) - GHS 4500.00
Samsung Galaxy (SP-001) - GHS 3200.00

Rice expired: true
Milk expired: false

Smartphone after 10% discount: GHS 2880.00

SmartPhone is an ElectronicItem: true
SmartPhone is a Product: true
Parent class: ElectronicItem

Explanation: Why SmartPhone Can Access $this->name but Not $this->sku

The $name property is protected in the parent Product class. Protected properties can be accessed within the class and its child classes. Therefore, SmartPhone can access $this->name through inheritance.

The $sku property is private in the Product class. Private properties can only be accessed directly inside the class where they are declared. Therefore, SmartPhone cannot access $this->sku directly.

It can use the inherited public getSku() method to retrieve the SKU.

Attempting to Override getSku()

The getSku() method is declared as final in the Product class.

If FoodItem attempts to override it, PHP produces a fatal error similar to:

Fatal error: Cannot override final method Product::getSku()

This happens because a final method cannot be overridden by a child class. The final keyword protects the method from being changed in subclasses.

Implementation note: The assignment describes Product::getSummary() as final while also requiring its subclasses to override it. These two requirements conflict in PHP. To allow the required subclass summaries to work, getSummary() is not declared final in this implementation. The getSku() and getPrice() methods remain final.

Question 3: Polymorphism – Checkout Payment Methods

Output

===== CAMPUS SHOP CHECKOUT =====

Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 3456 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total Fees: GHS 10.50

INVALID MOBILE MONEY TEST:
Caught exception: Phone number must contain 10 digits and start with 0.

Explanation: How checkout() Uses Polymorphism

The checkout() function accepts an object implementing the PaymentMethod interface.

Each payment class implements the same methods, getName() and getFee(), but provides its own implementation.

When checkout() calls these methods, PHP executes the implementation belonging to the actual object passed to it.

This is polymorphism. The checkout function does not need to check whether the object is MobileMoney, CardPayment, CashPayment or BankTransfer.

Adding a Gift Voucher Payment Method

To support a new payment type such as a gift voucher, I would create a new GiftVoucher class that implements the PaymentMethod interface.

The class would implement:

getName() to return the gift voucher name.

getFee() to return the applicable fee.

I would add an instance of GiftVoucher to the payments array.

The existing checkout() function would not need to change because it already accepts any object implementing PaymentMethod.

Question 4: Abstraction – Report Exporters

Output

===== CSV REPORT =====

Name,Category,Price
"Laptop","Electronics","4500"
"Rice","Food","120"
"Smartphone","Electronics","3200"

Generated on 2026-12-28
Total Records: 3

===== MARKDOWN REPORT =====

# Campus Shop Product Report

| Name | Category | Price |
| --- | --- | --- |
| Laptop | Electronics | 4500 |
| Rice | Food | 120 |
| Smartphone | Electronics | 3200 |

Generated on 2026-12-28

**Total Records:** 3