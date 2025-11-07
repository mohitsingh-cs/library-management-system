---

**Key Programming Concepts Used**

**Object-Oriented Programming (OOP)**
The system is structured around OOP principles for better modularity and reusability:
- **Encapsulation:** Data and methods for books, users, and reservations are grouped logically.
- **Abstraction:** The system hides database and session handling details behind PHP functions and modules.
- **Composition:** Pages like `index.php`, `add.php`, and `reserve.php` include shared components (`header.php`, `footer.php`) to maintain DRY (Don't Repeat Yourself) design.

**Database Design**
The application integrates a fully relational **MySQL database** with:
- 4 normalized tables — `Users`, `Categories`, `Books`, and `ReservedBooks`
- Primary–foreign key relationships (e.g., `Books.CategoryId` → `Categories.CategoryId`)
- Data validation and consistency using SQL queries

**Web Application Concepts**
- **Session management:** Uses `$_SESSION` for login authentication and access control.  
- **Form handling:** Secure POST requests for user and book management.  
- **Dynamic content rendering:** Generates tables and pages from live SQL query results.  
- **Cloud hosting:** Deployed using InfinityFree with external MySQL database connection.  

**Domain Link**
https://mohitsinghlibrary.page.gd
