NAME: Konglo Daphne Etornam
ID: 22471301
GITHUB REPO: https://github.com/konglodaphne-hash/dcit201-assignment2-php-22471301

QUESTION 1 OUTPUT
Student: Daphne Etornam Konglo (22471301)
Add DCIT 201 (84.5): true
Add DCIT 207 (76.0): true
Add UGRC 150 (62.0): true
Reject > 100 (105.0): false
Reject duplicate (DCIT 201): false
Reject bad format (DCIT201): false
Courses recorded: 3
Average: 74.17
Grade DCIT 201: A
Grade DCIT 207: B+
Grade MATH 223 (missing): N/A


QUESTION 2 OUTPUT
Fresh Milk 1L (FD-010) -ghs 28.00 | expires: 2026-11-15
Jasmine Rice 5kg (FD-001) -ghs 120.00 | expires: 2027-06-30
USB-C GaN Charger 65W (EL-004) -ghs 180.00 | warrsnty : 12 months
Pixel 9a (PH-101) -ghs 4200.00 | warrsnty : 24 months | storage: 256 gb
Fresh Milk expired today? Yes
Jasmine Rice expired today? No
Phone after 15% discount: Pixel 9a (PH-101) -ghs 3570.00 | warrsnty : 24 months | storage: 256 gb
Phone instanceof SmartPhone: true
Phone instanceof ElectronicItem: true
Phone instanceof Product: true
Direct parent of SmartPhone: electronicitem
Direct parent of ElectronicItem: Product

Why SmartPhone can use $this->name but not $this->sku: $name is protected, so subclasses in the inheritance chain (ElectronicItem and SmartPhone) can access it directly. $sku is private to Product, so subclasses must read it through getSku().

Overriding getSku() in FoodItem gives error
Fatal error: Cannot override final method Product::getSku()


Question 3 OUTPUT
method: mobile money : (mtn - 0241234567) | amount: ghs 200.00 | total: ghs 2.00
method: return card ending in : 4444 | amount: ghs 200.00 | total: ghs 5.00
method: cash | amount: ghs 200.00 | total: ghs 0.00
method: bank transfer(CalBank) | amount: ghs 200.00 | total: ghs 3.50
Total of all fees: GHS 10.50
Rejected invalid mobile money number: Invalid mobile money number: must be 10 digits starting with 0.


How checkout() varies without changing: checkout() depends on the PaymentMethod interface and calls $method->getName() and $method->getFee($amount). PHP resolves those calls dynamically at runtime (late static/object binding) to each concrete class's implementation, so adding new behavior doesn't require branching on types.

Supporting a gift voucher (Open/Closed Principle):

Add: A new GiftVoucher implements PaymentMethod class (with its own getName() and getFee() logic) and include it in callers that choose payment methods.

Do not change: PaymentMethod, checkout(), or any existing payment classes (MobileMoney, CardPayment, CashPayment, BankTransfer).


QUESTION 4 OUTPUT
--- CSV Export ---
"Student","Lab 1","Lab 2","Total"
"Ama Mensah","18","19","37"
"Kwame Boateng","15","17","32"
"Efua Darko","20","18","38"
Records: 3 | generated on2026-12-28

--- Markdown Export ---
# DCIT 201 Lab Scores

| Student | Lab 1 | Lab 2 | Total |
| --- | --- | --- | --- |
| Ama Mensah | 18 | 19 | 37 |
| Kwame Boateng | 15 | 17 | 32 |
| Efua Darko | 20 | 18 | 38 |

Records: 3 | generated on2026-12-28

## AI Declaration

AI assistance (Gemini) was used during the development of this assignment as a coding and debugging collaborator for **DCIT 201: PHP Assignment 2**.

- **How it was used:** Drafting initial OOP structure ideas, diagnosing PHP 8.4 CLI class/trait/interface `require_once` load-order issues in the Linux (Crostini) environment, reviewing exception-handling tests, and organizing README explanations for Questions 3 and 4.
- **Verification & authorship:** All files in `q1/`–`q4/` were executed, reviewed, adjusted, and verified locally via the PHP CLI before committing to this repository. Final responsibility for the code, generated `output/` artifacts, and adherence to assignment requirements rests with the author.
