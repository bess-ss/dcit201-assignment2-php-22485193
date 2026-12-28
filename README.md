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