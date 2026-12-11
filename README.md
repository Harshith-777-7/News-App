# News App

A lightweight PHP and MySQL (PDO) web application for publishing, browsing, searching, editing, and managing news articles, built for a local XAMPP environment.

## Author Details

- **Name:** B.Harshith
- **Registration Number:** 24UG00354

## Tech Stack

- **Backend:** PHP (PDO, PHP Sessions)
- **Frontend:** HTML
- **Database:** MySQL (`news_app` on `localhost:3307`)
- **Local Server:** XAMPP (Apache + MySQL)

## Features

- **Browse Articles:** View all published articles on the main feed (`index.php`) or start from the static home page (`home.html`).
- **Article Details:** Read individual articles by ID (`article.php?id=<id>`).
- **Category Filtering:** Filter articles by category (`category.php?category=<name>`).
- **Title Search:** Search articles by title keyword (`search.php?keyword=<query>`).
- **Article Management (CRUD):**
  - Add new articles with optional image upload to `uploads/` (`add.php`).
  - Edit existing articles by ID (`edit.php?id=<id>`).
  - Delete articles by ID (`delete.php?id=<id>`).
- **Admin Session Auth:** Session-based admin login (`login.php`), protected admin dashboard (`admin.php`), and logout (`logout.php`).
- **Database Health Check:** Quick connection check endpoint (`test-db.php`).

## Project Structure

| File | Purpose |
| :--- | :--- |
| `db.php` | PDO MySQL connection configuration (`news_app` on `localhost:3307`) |
| `test-db.php` | Verifies database connectivity |
| `home.html` | Static landing page with navigation, search form, and sample links |
| `index.php` | Displays all articles from the `articles` table |
| `article.php` | Displays a single article fetched by `id` |
| `category.php` | Lists articles matching a `category` query parameter |
| `search.php` | Searches articles by `title` using `LIKE` |
| `add.php` | Form and handler to insert a new article and upload an image to `uploads/` |
| `edit.php` | Form and handler to update an existing article by `id` |
| `delete.php` | Deletes an article by `id` and redirects to `index.php` |
| `login.php` | Admin login form and session authentication |
| `admin.php` | Session-protected admin dashboard |
| `logout.php` | Destroys the session and redirects to `login.php` |
| `.gitignore` | Ignores `uploads/`, `.env*`, logs, IDE folders, and OS metadata files |

## Local Setup (XAMPP)

1. Place the project folder inside your XAMPP `htdocs` directory (e.g., `C:\xampp\htdocs\News-App`) and create an `uploads/` directory inside it for article images.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel (configured for MySQL port `3307`, or update `$port` in `db.php`).
3. Create the `news_app` database and `articles` table (schema inferred from the queries in `add.php`, `index.php`, `article.php`, `edit.php`, `delete.php`):

   ```sql
   CREATE DATABASE IF NOT EXISTS news_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   USE news_app;

   CREATE TABLE articles (
       id INT AUTO_INCREMENT PRIMARY KEY,
       title VARCHAR(255) NOT NULL,
       category VARCHAR(100) NOT NULL,
       content TEXT NOT NULL,
       image VARCHAR(255) DEFAULT ''
   );
   ```

4. Verify database connectivity by visiting `http://localhost/News-App/test-db.php`.
5. Open `http://localhost/News-App/home.html` or `http://localhost/News-App/index.php` in your browser.
