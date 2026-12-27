# -dcit201-assignment2-php-22475359-
a) your full name and student ID;
    Nana-Nhyira Ennepa Owusu
    22475359
b) the link to your public repository;
    https://github.com/nnetowusu/-dcit201-assignment2-php-22475359-.git
c) how to run each question;
   Each question can be run by cloning the repository onto a local device,opening the code in a PHP supported IDE and running the "main" test files of each source root folder.
d) a copy of the output of each question;

    Question 1 output
--- 1. Creating Record & Adding Scores ---
Student: Ama Mensah (ID: 12345678)
valid DCIT 201 (84.5)        => accepted
valid MATH 101 (72.0)        => accepted
valid STAT 102 (58.4)        => accepted
score > 100 (105.0)          => rejected
duplicate DCIT 201 (90.0)    => accepted
bad format (dcit201)         => rejected
bad format (DCIT-201)        => rejected

--- 2. Average & Grades ---
Courses recorded: 4
Average score: 76.23
DCIT 201: score=none, grade=N/A
MATH 101: score=none, grade=N/A
STAT 102: score=none, grade=N/A
CSIT 203: score=none, grade=N/A

--- 3. Encapsulation & Validation Checks ---
ERROR: Empty name was accepted.
Caught private $scores access: Cannot access private property StudentRecord::$scores
Caught readonly $studentId mutation: Cannot modify readonly property StudentRecord::$studentId

    Question 2 output
--- Product Summaries ---
Fresh Milk 1L (FD-010) - GHS 28.00 | Expires: 2026-11-30
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-15
Campus Monitor 24" (EL-012) - GHS 1850.00 | Warranty: 12 months
Pixel 9 (SP-201) - GHS 6500.00 | Warranty: 24 months | Storage Capacity: 256 GB

--- Expiry Checks (as of 2026-12-21) ---
FD-010 expired? Yes
FD-001 expired? No

--- Discount on SmartPhone ---
After 15% discount: Pixel 9 (SP-201) - GHS 5525.00 | Warranty: 24 months | Storage Capacity: 256 GB

--- Inheritance Checks ---
Is $phone an instance of SmartPhone? Yes
Is $phone an instance of ElectronicItem? Yes
Is $phone an instance of Product? Yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
Parent of FoodItem: Product
    
    Question 3 output
Method: Mobile Money | Amount: GHS 200.00 | Fee: GHS 2.00 | Total: GHS 202.00
Method: Card ending in 4444 | Amount: GHS 200.00 | Fee: GHS 5.00 | Total: GHS 205.00
Method: Cash | Amount: GHS 200.00 | Fee: GHS 0.00 | Total: GHS 200.00
Method: Bank Transfer (GCB Bank) | Amount: GHS 200.00 | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

--- Invalid Mobile Money Validation ---
Caught invalid mobile money number: Phone number must be 10 digits starting with 0
    
    Question 4 output
--- CSV Export ---
"Student","Lab 1","Lab 2","Lab 3"
"Augustina Mensah","18","19","17"
"Kwaku Botwe","15","17","16"
"Esther Owusu","20","18","19"
"Yaw Dankwa","14","16","15"
""
"Records: 4","Generated on 2026-12-22"

--- Markdown Export ---
# DCIT 201 Lab Scores
| Student | Lab 1 | Lab 2 | Lab 3 |
| --- | --- | --- | --- |
| Augustina Mensah | 18 | 19 | 17 |
| Kwaku Botwe | 15 | 17 | 16 |
| Esther Owusu | 20 | 18 | 19 |
| Yaw Dankwa | 14 | 16 | 15 |

*Records: 4 | Generated on 2026-12-22*

Saved CSV to: C:\Users\Eto\Desktop\Files\DCIT 201\-dcit201-assignment2-php-22475359-\q4-abstraction/output/lab_scores.csv
Saved Markdown to: C:\Users\Eto\Desktop\Files\DCIT 201\-dcit201-assignment2-php-22475359-\q4-abstraction/output/lab_scores.md

--- Abstract Class Instantiation Check ---
Caught ReportExporter instantiation error: Cannot instantiate abstract class ReportExporter

e) your answers to the "In your README" part of each question;
      Question 1
Private restricts the access and visibility of the property by making it only accessible to the class it is in whiles readonly restricts mutability by preventing the property from being reassigned from anywhere it is accessible from.
$studentId is public readonly while $scores is private because $studentId is an immutable identifier that callers can safely read without needing a getter while $scores is an associative array that must be validated so that external code cannot corrupt the record.
      
      Question 2
SmartPhone extends ElectronicItem which Extends Product. In Product, $name is protected and so subclasses in the inheritance chain can directly access it. $sku is private in Product and so cannot be accessed even in its child classes.
Error message: Fatal error: Cannot override final method Product::getsku() in C:\Users\Eto\Desktop\Files\DCIT 201\-dcit201-assignment2-php-22475359-\q2-inheritance\FoodItem.php on line 17
getsku() is declared using final which prevents subclasses from overriding it.

      Question 3
checkout() produces different results without a change in code because checkout() programs to the PaymentMethod interface rather than concrete classes and so at runtime, $method->getName() and $method->getFee($amount) use dynamic dispatch to invoke the implementation belonging to whichever object was passed.
A new payment type,GiftVoucher, would require a new class GiftVoucher which implements PaymentMethod with different getName and getFee logic.
The existing payment classes, the interface,PaymentMethod, and the checkout() method do not need to change.

      Question 4
export() is final while formatHeader() and formatRow() are abstract because export() implements the Template Method skeleton.Marking it final guarantees every exporter follows the same sequence and cannot accidentally skip validation or footer generation.formatHeader() and formatRow() are abstract because syntax differs per format, forcing subclasses to supply the format-specific pieces.
The interface,Exportable,defines the public contract that saveReport() depends on.Abstract class ,ReportExporter,holds shared state , enforces the export() workflow, and provides common footer/hook structure.Trait,Timestampable, supplies reusable stamp() formatting without forcing a single-inheritance constraint.
f) a statement on whether you used any AI tool, and how.
I used an AI tool to understand the logic behind validation requirements,to  correct errors in the code, to search on PHP syntax and as a guide to answer the "In your README" questions.

    Question 1: Encapsulation (Student Academic Record)
The faculty office needs a class that keeps a student's course scores safe. Scores can only be
added through a method that checks them, and the student ID cannot change once the record
has been created.
Requirements
1. Write a class StudentRecord. Use constructor property promotion for public
   readonly string $studentId and private string $name. Throw an
   InvalidArgumentException if the ID is not exactly 8 digits.
2. Store the scores in private array $scores, with the course code as the key.
3. setName(string $name) trims the name and rejects an empty name. Add
   getName().
4. addScore(string $courseCode, float $score): bool returns false if the
   course code is not in the form DCIT 201 (4 capital letters, a space and 3 digits), if the
   score is outside 0 to 100, or if the course has already been added.
5. Add getScore(), getCourseCount() and getAverage(). The average is rounded
   to 2 decimal places and is 0 when there are no scores.
6. getGrade(string $courseCode): string uses a match expression and this
   scale: A 80 to 100, B+ 75 to 79, B 70 to 74, C+ 65 to 69, C 60 to 64, D+ 55 to 59, D 50
   to 54, E 45 to 49, F 0 to 44. It returns "N/A" for a course that has not been added.
   
Testing
   In index.php, create a record and show: valid scores being added; a score above 100, a
   duplicate course and a badly formatted course code being rejected; the average; and some
   grades. Use try/catch to show that an empty name is rejected, that $scores cannot be
   accessed from outside, and that $studentId cannot be changed.
   
In your README
   Explain the difference between private and readonly, and why $studentId is public
   and readonly while $scores is private.
   
    Question 2: Inheritance (Campus Shop Products)
A campus shop sells food items and electronics, including smartphones. Every product has a
name, a price and a SKU (stock code). Each kind of product adds its own details.
Requirements
1. Write a class Product with the promoted properties protected string $name,
   protected float $price and private string $sku. Add final public
   function getSku(), getPrice(), and getSummary(), which returns the name,
   SKU and price, for example Jasmine Rice 5kg (FD-001) - GHS 120.00.
2. Add applyDiscount(float $percent) to Product only. It reduces the price by
   the given percentage. The subclasses must inherit it, not rewrite it.
3. FoodItem extends Product adds an expiry date in Y-m-d format and the method
   isExpired(string $today): bool. Its constructor calls
   parent::__construct(). Its getSummary() adds the expiry date to
   parent::getSummary().
4. ElectronicItem extends Product adds protected int $warrantyMonths,
   and its summary shows the warranty.
5. SmartPhone extends ElectronicItem adds the storage size in GB. Its summary
   builds on the ElectronicItem summary.
   
Testing
   In index.php, create two food items (one expired and one not), an electronic item and a
   smartphone. Print each summary, check both food items with isExpired(), apply a
   discount to the phone and print it again, and show with instanceof and
   get_parent_class() that a SmartPhone is a Product.
   
In your README
   Explain why SmartPhone can use $this->name but not $this->sku. Then try to
   override getSku() in FoodItem, paste the error, and explain it.
   
    Question 3: Polymorphism (Checkout Payment Methods)
An online checkout accepts mobile money, card, cash and bank transfer. A single
checkout() function must handle all of them without checking which type it has been
given. Each payment object knows its own name and fee.
Requirements
1. Write a backed enum Network: string with the cases MTN, Telecel and
   AirtelTigo.
2. Write an interface PaymentMethod with getName(): string and getFee(float
   $amount): float.
3. Write four classes that implement the interface:
   a) MobileMoney(Network $network, string $phone), with a fee of 1%.
   Throw an InvalidArgumentException if the phone number is not 10 digits
   starting with 0.
   b) CardPayment(string $cardNumber), with a fee of 2.5%. Its name shows
   only the last 4 digits of the card.
   c) CashPayment, with no fee.
   d) BankTransfer(string $bankName), with a flat fee of GHS 3.50.
4. Write the function checkout(PaymentMethod $method, float $amount):
   string. It returns the amount, the payment method's name, the fee and the total. It
   must not use if, switch or instanceof to check which class it has been given.
   
Testing
   In index.php, put one of each payment method in an array. Call checkout() on each for
   GHS 200, print the total of all the fees, and use try/catch to show that an invalid mobile
   money number is rejected.
   
In your README
   Explain how checkout() gives a different result for each object although its code never
   changes. Say what you would need to add, and what you would not need to change, to
   support a new payment type such as a gift voucher.
   
    Question 4: Abstraction (Report Exporters)
Lecturers need lab scores exported as CSV for spreadsheets and as Markdown for GitHub.
The steps are the same for both (header, rows, footer); only the formatting is different.
Requirements
1. Write an interface Exportable with export(array $rows): string and
   getFileExtension(): string.
2. Write a trait Timestampable with stamp(string $date): string, which returns
   Generated on <date>.
3. Write an abstract class ReportExporter that implements Exportable and uses
   Timestampable. It has a title and a date, the abstract methods
   formatHeader(array $columns) and formatRow(array $row), and a
   formatFooter(int $count) that gives the number of records and the timestamp.
4. In ReportExporter, write final public function export(array $rows). It
   builds the header from the keys of the first row, then one line for each row, then the
   footer.
5. CsvExporter separates values with commas. Its file extension is csv.
6. MarkdownExporter writes the title as a heading and the data as a Markdown table. Its
   file extension is md.
7. Write the function saveReport(Exportable $e, array $rows, string
   $basename): string. It creates an output folder if there is none, saves the export
   as output/<basename>.<extension>, and returns the file path.
   
Testing
   In index.php, create at least three rows of student scores. Export them with both exporters,
   print the results, and save both files. Commit the files in your output folder. Use
   try/catch to show that ReportExporter cannot be instantiated.
   
In your README
   Explain why export() is final while formatHeader() and formatRow() are abstract.
   Compare the roles of the interface, the abstract class and the trait in your solution.