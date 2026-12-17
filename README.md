# Paper Trail Books

An online bookstore catalogue application built with Laravel, PHP, SQLite, Eloquent ORM and Bootstrap.

## Project Overview

Paper Trail Books is a bookstore web application developed as part of an internship project.

The application currently provides a database-driven book catalogue where users can browse books and view their titles, authors, categories, prices and available stock.

**Important:** All books, categories and customers included in this project are generated sample data. They are fictional demonstration records and are not connected to Paper Trail Books' real business records, customers, inventory or systems.

## Technologies Used

- PHP 8.2+
- Laravel
- SQLite
- Composer
- Eloquent ORM
- Blade Templates
- Bootstrap 5
- Git and GitHub

## Features

- Database migrations for categories, books and customers.
- Eloquent models and relationships.
- Seeders for generating realistic sample data.
- 10 sample book categories.
- 50 sample books.
- 20 sample customers.
- Responsive book catalogue page.
- Book title, author, category, price and stock display.
- SQLite database configuration.

## Database Structure

### Categories

- id
- name
- description
- created_at
- updated_at

### Books

- id
- category_id
- title
- author
- price
- stock
- created_at
- updated_at

### Customers

- id
- name
- email
- phone
- address
- created_at
- updated_at

## Installation and Setup

### 1. Clone the repository

```bash
git clone YOUR_GITHUB_REPOSITORY_URL
```

### 2. Open the project directory

```bash
cd paper-trail-books
```

### 3. Install dependencies

```bash
composer install
```

### 4. Create the environment file

```bash
cp .env.example .env
```

On Windows CMD, you can use:

```cmd
copy .env.example .env
```

### 5. Generate application key

```bash
php artisan key:generate
```

### 6. Configure SQLite

In your `.env` file, set:

```env
DB_CONNECTION=sqlite
```

Create an empty SQLite database file if it does not exist:

```bash
touch database/database.sqlite
```

On Windows CMD:

```cmd
type nul > database\database.sqlite
```

### 7. Run migrations and seeders

```bash
php artisan migrate --seed
```

This creates the database tables and inserts generated sample records.

### 8. Start the development server

```bash
php artisan serve
```

Open the application:

http://127.0.0.1:8000

## Sample Data

| Data | Records |
|---|---:|
| Categories | 10 |
| Books | 50 |
| Customers | 20 |

All sample records are generated for development and demonstration purposes only.

## Project Structure

```text
app/
  Http/Controllers/
    BookController.php
  Models/
    Category.php
    Book.php
    Customer.php

database/
  migrations/
  seeders/
    CategorySeeder.php
    BookSeeder.php
    CustomerSeeder.php
    DatabaseSeeder.php

resources/
  views/
    books/
      index.blade.php

routes/
  web.php

README.md
```

## Verification

To verify that the database contains the expected sample records, run:

```bash
php artisan tinker
```

Then execute:

```php
\App\Models\Category::count();
\App\Models\Book::count();
\App\Models\Customer::count();
```

Expected results:

- Categories: 10
- Books: 50
- Customers: 20

## Current Project Scope

This is Task 1 of the Paper Trail Books internship project.

The current version focuses on database setup, sample catalogue generation and displaying books through a Blade page.

Cart functionality, customer ordering, staff authentication, order tracking, reporting and deployment are planned for subsequent tasks.

## Developer

Muhammad Sajid Hussain Khan

Laravel Development Intern
