# AGENTS.md - Guidelines for Agentic Coding in SPP School Payment Application

## Project Overview

This is a PHP-based school payment (SPP) application using:
- PHP 7.4+ with PDO for database operations
- MariaDB/MySQL database
- Bootstrap 5 for UI components
- Vanilla PHP with MVC-like pattern (models/, views/, controllers/)
- No framework - pure PHP implementation

## Build/Lint/Test Commands

### PHP Development Server
```bash
# Start built-in PHP server from project root
php -S localhost:8000

# Or with specific port
php -S localhost:8080 -t .
```

### Database Setup
```bash
# Import the database schema (from phpMyAdmin or command line)
# 1. Create database 'alfian_ujikom' or 'app_spp'
# 2. Import app_spp.sql file

# MySQL command line:
mysql -u root -p alfian_ujikom < app_spp.sql

# Or using MariaDB:
mariadb -u root -p alfian_ujikom < app_spp.sql
```

### Code Quality Tools (Recommended)

Install and run these tools for linting and static analysis:

```bash
# PHP Syntax Check (built-in)
php -l index.php
php -l models/database.php
php -l views/dashboard.php

# PHP CodeSniffer for style checking
composer require --dev squizlabs/php_codesniffer
./vendor/bin/phpcs --standard=PSR12 models/ views/ controllers/

# PHPStan for static analysis
composer require --dev phpstan/phpstan
./vendor/bin/phpstan analyse models/ views/ controllers/ --level=5

# PHPUnit for testing (if tests exist)
./vendor/bin/phpunit
```

### Single Test Execution
```bash
# Run a single test class
./vendor/bin/phpunit tests/SpecificTest.php

# Run a single test method
./vendor/bin/phpunit --filter testMethodName
```

## Code Style Guidelines

### General Formatting

- Use **4 spaces** for indentation (not tabs)
- Line length target: **120 characters max**
- Use **lowercase** for keywords: `if`, `else`, `while`, `for`, `foreach`, `function`
- Opening brace `{` on the same line for classes and functions
- One space around operators: `$a + $b`, `$a = $b`
- No space between function name and parentheses: `foo($arg)` not `foo ($arg)`
- Use **short array syntax** `[]` instead of `array()`

```php
// Correct
if ($condition) {
    $result = someFunction($param1, $param2);
}

// Incorrect
if ($condition){
    $result = someFunction ( $param1 , $param2 );
}
```

### PHP Tags and File Structure

- Use `<?php` opening tag (not `<?`)
- Always include `?>` closing tag unless file contains only PHP code
- Add `<?php` at the beginning of every PHP file
- Include `exit;` or `die();` after header redirects

```php
<?php
header("Location: views/dashboard.php");
exit;
?>
```

### Naming Conventions

| Element | Convention | Example |
|---------|-----------|---------|
| Classes | PascalCase | `Database`, `Siswa`, `Pembayaran` |
| Methods | camelCase | `getConnection()`, `countByStatus()` |
| Variables | camelCase | `$database`, `$siswa`, `$totalLunas` |
| Constants | UPPER_SNAKE_CASE | `DB_HOST`, `MAX_RECORDS` |
| Table names | snake_case with prefix | `tabel_siswa`, `tabel_pembayaran` |
| Column names | snake_case | `tgl_bayar`, `nisn`, `id_spp` |
| View files | snake_case | `dashboard.php`, `cek_pembayaran.php` |
| Directory names | lowercase | `models/`, `views/`, `controllers/` |

### Database Class Structure

Follow this pattern for database wrapper classes:

```php
<?php
class Database {
    private $host = "localhost";
    private $db_name = "alfian_ujikom";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host={$this->host};dbname={$this->db_name}",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            echo "Koneksi gagal: " . $e->getMessage();
        }
        return $this->conn;
    }
}
```

### Model/DAO Pattern

- Create separate model files for each entity
- Use `$db` parameter in constructor for dependency injection
- Prefix PDO parameter bindings with colon: `:nisn`, `:id_spp`
- Return `$stmt` objects for result sets when needed

```php
<?php
class Siswa {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function readAll() {
        $query = "SELECT * FROM tabel_siswa ORDER BY nama ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function countByStatus($status) {
        $query = "SELECT COUNT(*) FROM tabel_pembayaran WHERE status = :status";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->execute();
        return $stmt->fetchColumn();
    }
}
```

### Error Handling

- Always use try-catch blocks for database operations
- Set PDO error mode to `PDO::ERRMODE_EXCEPTION`
- Return `false` on failure rather than echoing (in models)
- Use meaningful error messages

```php
try {
    $stmt = $this->conn->prepare($query);
    $stmt->execute();
    return $stmt;
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    return false;
}
```

### Imports and Requires

- Use `require_once` for critical includes (database, models)
- Use `require` or `include` for non-critical files (views, templates)
- Use absolute paths from project root when possible

```php
<?php
require_once '../models/database.php';
require_once '../models/Siswa.php';
```

### View Files

- Separate PHP logic from HTML presentation
- Use Bootstrap 5 classes for styling
- Include Bootstrap Icons with `<i class="bi bi-icon-name"></i>`
- Use Indonesian language for UI text (`title`, content)
- Include `exit;` after `header()` redirects

```php
<?php
require_once '../models/database.php';
$database = new Database();
$db = $database->getConnection();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard SPP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Bootstrap-styled content -->
</body>
</html>
```

### SQL Queries

- Use **UPPERCASE** for SQL keywords
- Use **lowercase** for table and column names
- Prefix parameter bindings with colon
- Use table prefix `tabel_` consistently

```sql
SELECT nisn, nama, no_telp FROM tabel_siswa WHERE id_kelas = :id_kelas
INSERT INTO tabel_pembayaran (nisn, tgl_bayar, jumlah_bayar) VALUES (:nisn, :tgl_bayar, :jumlah_bayar)
UPDATE tabel_siswa SET nama = :nama WHERE nisn = :nisn
```

### Security Best Practices

- **NEVER** commit database credentials to version control
- Use prepared statements with parameterized queries for all database operations
- Hash passwords with `password_hash()` and verify with `password_verify()`
- Validate and sanitize all user inputs
- Use PDO's `ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION`
- Escape output with `htmlspecialchars()` when displaying user data

```php
// Password handling
$hashed = password_hash($password, PASSWORD_DEFAULT);
if (password_verify($input, $hashed)) {
    // Login success
}

// Output escaping
echo htmlspecialchars($userInput, ENT_QUOTES, 'UTF-8');
```

### Directory Structure

```
project-root/
├── index.php              # Entry point - redirects to dashboard
├── app_spp.sql            # Database schema
├── models/
│   └── database.php       # Database connection class
├── views/
│   ├── layout_header.php  # Common header with sidebar
│   ├── dashboard.php      # Main dashboard view
│   ├── pembayaran.php     # Payment management
│   ├── cek_pembayaran.php # Payment check view
│   ├── siswa/
│   │   ├── siswa.php      # Student list
│   │   ├── tambah_siswa.php
│   │   ├── edit_siswa.php
│   │   └── hapus_siswa.php
│   └── ...
└── controllers/           # For future controller files
```

### Common Patterns

**Redirect Pattern:**
```php
header("Location: views/dashboard.php");
exit;
```

**Database Connection Pattern:**
```php
$database = new Database();
$db = $database->getConnection();
```

**CRUD Operation Pattern:**
```php
// Create
public function create($data) {
    $query = "INSERT INTO table (col1, col2) VALUES (:col1, :col2)";
    $stmt = $this->conn->prepare($query);
    return $stmt->execute($data);
}

// Read
public function read($id) {
    $query = "SELECT * FROM table WHERE id = :id";
    $stmt = $this->conn->prepare($query);
    $stmt->execute([':id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Update
public function update($id, $data) {
    $data[':id'] = $id;
    $query = "UPDATE table SET col1 = :col1 WHERE id = :id";
    $stmt = $this->conn->prepare($query);
    return $stmt->execute($data);
}

// Delete
public function delete($id) {
    $query = "DELETE FROM table WHERE id = :id";
    $stmt = $this->conn->prepare($query);
    return $stmt->execute([':id' => $id]);
}
```

### Testing Guidelines

- Create test files in `tests/` directory when needed
- Use PHPUnit as testing framework
- Mock PDO connections for unit testing
- Test database operations with in-memory SQLite for speed
- Aim for 80%+ code coverage on business logic

### Git Commit Messages

Follow conventional commits:
- `feat: Add student payment tracking`
- `fix: Resolve database connection timeout`
- `docs: Update database schema comments`
- `refactor: Extract payment validation logic`
- `style: Apply PSR-12 formatting to views`

### When Creating New Files

1. Add `<?php` at the top
2. Include proper requires for database and models
3. Follow naming conventions for the file and class
4. Use Bootstrap 5 for any UI components
5. Include Indonesian text for user-facing content
6. Add appropriate SQL table if data persistence is needed
