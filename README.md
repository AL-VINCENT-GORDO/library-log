# Library Log

## Project Description

Library Log is a web-based library management system developed using the Laravel framework and PostgreSQL. It helps manage library books and borrowing transactions, including book records, borrowing, returning, and monitoring overdue books.

## Group Members

1. Al Vincent Gordo
2. Bart Bracero
3. Dwayne Dave Apatan
4. Charles Andrew Beneros

## Technologies Used

- Laravel
- PHP
- PostgreSQL
- HTML
- CSS
- JavaScript
- Node.js and npm

## Features

- View and manage book records
- Add, edit, and delete books
- Prevent duplicate ISBN entries
- Manage borrowing transactions
- Record book returns
- Monitor available book copies
- Identify overdue borrowings
- View borrowing history
- Filter borrowing records

## Installation and Setup


### 1. Clone the Repository

```bash
git clone https://github.com/AL-VINCENT-GORDO/library-log
cd library-log
```

### 2. Install Dependencies

Install the PHP dependencies:

```bash
composer install
```

Install the frontend dependencies:

```bash
npm install
```

### 3. Configure the Environment File

Create a copy of `.env.example` and rename it to `.env`.

For Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

For macOS or Linux:

```bash
cp .env.example .env
```

### 4. Configure the Database

Create a PostgreSQL database for the project.

Open the `.env` file and configure the database connection:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=library_log
DB_USERNAME=postgres
DB_PASSWORD=YOUR_POSTGRESQL_PASSWORD
```

Replace the database credentials with your own PostgreSQL settings.

### 5. Generate the Application Key

```bash
php artisan key:generate
```

### 6. Run Migrations and Seeders

Create the database tables and insert the sample data:

```bash
php artisan migrate --seed
```

### 7. Build Frontend Assets

```bash
npm run build
```

### 8. Run the Application

Start the Laravel development server:

```bash
php artisan serve
```

Open your browser and visit:

http://127.0.0.1:8000

## Application Screenshots

### 1. Books Page

![Books Page](screenshots/books.png)

### 2. Add Book Page

![Add Book Page](screenshots/addbook.png)

### 3. Edit Book Page

![Edit Book Page](screenshots/editbook.png)

### 4. Book Details Page

![Book Details Page](screenshots/bookdetails.png)

### 5. Borrowings Page

![Borrowings Page](screenshots/borrowinglog.png)

### 6. Borrow Book Page

![Borrow Book Page](screenshots/borrowbook.png)



## Project Structure

The project includes the following important Laravel directories:

- `app/` - Contains application logic, controllers, and models.
- `database/migrations/` - Contains database migration files.
- `database/factories/` - Contains model factories.
- `database/seeders/` - Contains database seeders.
- `resources/views/` - Contains the Blade templates and application pages.
- `routes/` - Contains application routes.
- `public/` - Contains publicly accessible assets.

## Notes

- Do not upload the `.env` file because it contains local environment settings and database credentials.
- The `vendor/` directory is not included in the repository. Install dependencies using `composer install`.
- Create your own `.env` file using `.env.example` before running the application.