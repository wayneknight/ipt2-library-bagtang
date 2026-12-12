# SLCB Library Catalog

**Name:** Knight Wayne Bagtang  
**Section:** BSIT 3-B  
**School:** St. Louis College of Bulanao

## Project Description
This project is a simple library catalog. It uses JSON to store book information, PHP to display books, and MySQL to save book records.

## Project Files
- `fixed.json` – Valid JSON example.
- `books.json` – List of eight library books.
- `catalog.php` – Displays books in an HTML table.
- `books-api.php` – Returns JSON data with filters.
- `books-db.php` – Gets book records from MySQL.
- `books.sql` – Database table and sample records.

## Part 1: JSON Errors and Fixes
Use the eight errors from the original Appendix A activity sheet and write the exact line numbers and corrections here. The included `fixed.json` is a valid sample. Check it against the eight errors in the original Appendix A activity sheet and update it if your instructor requires the exact corrected data.

## Screenshots

Save your own actual screenshots in this folder after running the project. Do not use sample or edited screenshots as proof of your own test results.

Suggested filenames:
- `fixed-json.png`
- `books-json.png`
- `catalog-working.png`
- `catalog-error.png`
- `postman-api-all-books.png`
- `postman-api-poetry.png`
- `postman-api-available.png`
- `postman-api-combined.png`
- `postman-database-success.png`
- `postman-database-error.png`

## Reflection Questions
**1. Why does `books-api.php` send a Content-Type header, but `catalog.php` does not?**

The API returns JSON data, so the header tells programs that the response is JSON. The catalog displays an HTML page in the browser.

**2. Why do we need to convert values such as strings to numbers, booleans, arrays, and objects?**

Database values may be returned as strings. Converting them makes the JSON use the correct data types.

**3. What happens if we forget `array_values()` after filtering?**

The filtered array may keep its old numeric keys. PHP can encode it as a JSON object instead of an array, which may confuse programs expecting a list.

## Setup
1. Copy this folder into XAMPP `htdocs`.
2. Start Apache and MySQL.
3. Import `books.sql` using phpMyAdmin.
4. Open `http://localhost/ipt2-library-bagtang/catalog.php`.
