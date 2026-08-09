#  PHP Web Application

A server-side web application built with **PHP, MySQL, PDO, Apache `.htaccess`, and XAMPP**.

This project was created to practice the fundamentals of web development without relying on a large PHP framework. It focuses on understanding how a traditional PHP application communicates with a relational database and how Apache can be configured to handle application requests.

---

##  Features

*  Server-side PHP application
*  MySQL database integration
*  PDO for database communication
*  Prepared SQL statements
*  Apache `.htaccess` configuration
*  CRUD-style database operations
*  HTML forms and user input
*  Input handling and validation
*  Local development with XAMPP

---

##  Technologies

| Technology      | Purpose                                |
| --------------- | -------------------------------------- |
| **PHP**         | Server-side application logic          |
| **MySQL**       | Relational database                    |
| **PDO**         | PHP ↔ MySQL database communication     |
| **SQL**         | Database queries and data manipulation |
| **Apache**      | Web server                             |
| **`.htaccess`** | Apache configuration / URL handling    |
| **XAMPP**       | Local development environment          |
| **HTML / CSS**  | User interface                         |

---

#  How It Works

The application follows the basic architecture of a traditional PHP web application:

```text
                Browser
                   │
                   │ HTTP Request
                   ▼
              ┌─────────┐
              │ Apache  │
              └────┬────┘
                   │
             .htaccess
                   │
                   ▼
              ┌─────────┐
              │  PHP    │
              │ Logic   │
              └────┬────┘
                   │
                  PDO
                   │
                   ▼
              ┌─────────┐
              │ MySQL   │
              │Database │
              └─────────┘
```

The browser sends a request to Apache, Apache serves the PHP application, and PHP communicates with MySQL through PDO.

---

#  Getting Started

## Prerequisites

You will need:

* **XAMPP**
* **PHP**
* **Apache**
* **MySQL**
* A web browser
* Git

The easiest way to run the project locally is with XAMPP.

---

## 1. Clone the repository

```bash
git clone https://github.com/Saratsi/PHP-PROCEDULAR-SQL-.HTACCESS-PDO-XAMPP.git
```

Move the project into the XAMPP web directory:

```text
C:\xampp\htdocs\
```

For example:

```text
C:\xampp\htdocs\PHP-PROCEDULAR-SQL-.HTACCESS-PDO-XAMPP
```

---

## 2. Start XAMPP

Open the XAMPP Control Panel and start:

```text
Apache
MySQL
```

Both services should be running before opening the application.

---

## 3. Create the database

Open **phpMyAdmin**:

```text
http://localhost/phpmyadmin
```

Create a database for the application.

For example:

```sql
CREATE DATABASE php_project;
```

Then import or create the tables required by the application.

> If the repository contains an SQL/database file, use that schema rather than manually creating a different database structure.

---

## 4. Configure the database connection

Configure the PHP database connection with your local MySQL credentials.

A PDO connection typically looks like:

```php
$pdo = new PDO(
    "mysql:host=localhost;dbname=php_project;charset=utf8mb4",
    "root",
    ""
);
```

Adjust the database name, username, and password to match your local environment.

>  Never commit production database credentials or passwords to GitHub.

---

## 5. Open the application

Once Apache and MySQL are running, open:

```text
http://localhost/PHP-PROCEDULAR-SQL-.HTACCESS-PDO-XAMPP/
```

The application should then be accessible through your browser.

---

#  `.htaccess`

One of the goals of this project was to understand how **Apache `.htaccess` configuration** can influence how requests are handled.

`.htaccess` can be used for things such as:

* URL rewriting
* Redirects
* Access configuration
* Cleaner URLs
* Apache-specific application configuration

Conceptually:

```text
Browser
   │
   │ /some/page
   ▼
Apache
   │
   │ .htaccess rules
   ▼
PHP application
```

This provides a useful introduction to the relationship between the web server and the application itself.

---

#  PDO & MySQL

The project uses **PDO (PHP Data Objects)** to communicate with MySQL.

Instead of directly constructing SQL strings with user input, PDO supports prepared statements.

Example:

```php
$stmt = $pdo->prepare(
    "SELECT * FROM users WHERE id = :id"
);

$stmt->execute([
    "id" => $id
]);
```

Prepared statements are important because they help prevent SQL injection when used correctly.

---

#  CRUD Operations

The application demonstrates the fundamental database operations:

```text
CREATE
  ↓
Add data

READ
  ↓
Retrieve data

UPDATE
  ↓
Modify data

DELETE
  ↓
Remove data
```

These operations form the foundation of many database-driven applications.

---

#  Request Flow

A typical request follows this process:

```text
1. User opens a URL
        ↓
2. Browser sends HTTP request
        ↓
3. Apache receives request
        ↓
4. .htaccess rules are applied
        ↓
5. PHP handles the request
        ↓
6. PHP communicates with MySQL
        ↓
7. MySQL returns the result
        ↓
8. PHP generates the response
        ↓
9. Browser displays the result
```

Understanding this flow is useful when moving from traditional PHP applications to modern frameworks.

---

#  Security Considerations

This project also provided an opportunity to learn about common web security concerns.

Important practices include:

* Using PDO prepared statements
* Validating user input
* Escaping output where appropriate
* Never trusting client-side input
* Keeping database credentials outside public source code

For a production application, additional security measures would be required, including:

* CSRF protection
* Secure session management
* Password hashing
* Authorization
* Security headers
* Proper error handling
* Environment-based configuration

---

# 📚 What I Learned

This project helped me understand the fundamentals behind server-side web applications.

### PHP

* Server-side programming
* Variables and functions
* Forms
* Request handling
* Conditional logic
* Database interaction

### SQL & MySQL

* Relational databases
* Tables
* SQL queries
* CRUD operations
* Database relationships
* Data persistence

### PDO

* Connecting PHP to MySQL
* Prepared statements
* Executing SQL queries
* Retrieving database results

### Apache

* Web server basics
* `.htaccess`
* URL rewriting
* Request handling

### Web Development

* HTTP request/response flow
* Client/server architecture
* HTML forms
* Server-side validation
* Browser-to-server communication

---

#  Part of My Development Journey

This project represents an earlier stage of my development journey.

I intentionally built it without a major framework to understand what happens underneath higher-level technologies.

The progression looks roughly like:

```text
PHP + MySQL
     │
     │
     ▼
Web fundamentals
     │
     │
     ▼
SQL + HTTP + Server-side programming
     │
     │
     ▼
Java
     │
     ▼
Spring Boot
     │
     ▼
REST APIs
     │
     ▼
Spring Security + JWT
```

Understanding these fundamentals provides a useful foundation for working with modern backend frameworks.
