Campus Corner Shop - IT361 Web Technologies Project

Project idea:
A simple online shopping website where users can register, login, browse products by category, add items to cart, update/delete cart items, place orders, and view order history.

Folder structure:

campus-corner-shop/
|-- index.php
|-- signup.php
|-- login.php
|-- shop.php
|-- cart.php
|-- history.php
|-- logout.php
|-- database.sql
|-- includes/
|   |-- db.php
|   |-- setup.php
|   |-- header.php
|   |-- footer.php
|-- css/
|   |-- look.css
|-- js/
|   |-- accountCheck.js
|   |-- cartCheck.js
|-- images/
|   |-- shop-banner.jpg
|   |-- notebook.jpg
|   |-- headphones.jpg
|   |-- backpack.jpg
|   |-- mug.jpg
|   |-- keyboard.jpg
|   |-- default-product.png

How to run:
1. Start XAMPP, WAMP, or MAMP.
2. Turn on Apache and MySQL.
3. Copy the campus-corner-shop folder into htdocs.
   Example for XAMPP:
   xampp/htdocs/campus-corner-shop
4. Open a browser and go to:
   http://localhost/campus-corner-shop/index.php
5. The database and tables will be created automatically.
6. If your instructor asks for manual SQL import, open phpMyAdmin and import database.sql. This is optional for running because PHP also creates the database automatically.
7. Register a new account.
8. Login, browse products, add items to cart, update/delete cart items, and place an order.

Database auto creation:
- includes/db.php creates the database named campus_corner_361 if it does not exist.
- includes/setup.php creates the tables if they do not exist.
- includes/setup.php also inserts sample products the first time only.
- includes/header.php loads setup.php, so the setup runs when pages are opened.
- database.sql is also included for the required MySQL submission file and for optional manual import.

Main requirements covered:
- HTML: index.php, signup.php, login.php, shop.php, cart.php, history.php
- CSS: css/look.css
- JavaScript: js/accountCheck.js and js/cartCheck.js
- PHP: all .php pages and includes files
- SELECT: login.php, shop.php, cart.php, history.php, includes/setup.php
- INSERT: signup.php, shop.php, cart.php, includes/setup.php
- UPDATE: shop.php, cart.php
- DELETE: cart.php
- MySQL SQL file: database.sql
- Sessions/login: signup.php, login.php, logout.php, protected pages

Image Link Replacement Report

1. File: index.php
Current path: images/shop-banner.jpg
Used for: main homepage banner
Replace with: any simple shopping, student desk, or online store banner image

2. File: includes/setup.php
Current path: images/notebook.jpg
Used for: Class Notebook Pack product
Replace with: notebook or stationery product image

3. File: includes/setup.php
Current path: images/headphones.jpg
Used for: Soft Headphones product
Replace with: headphones image

4. File: includes/setup.php
Current path: images/backpack.jpg
Used for: Daily Campus Backpack product
Replace with: backpack image

5. File: includes/setup.php
Current path: images/mug.jpg
Used for: Coffee Mug product
Replace with: mug or desk item image

6. File: includes/setup.php
Current path: images/keyboard.jpg
Used for: Mini Keyboard product
Replace with: keyboard image

7. Folder file: images/default-product.png
Current path: images/default-product.png
Used for: optional fallback image if the student wants to add more products manually
Replace with: any general product placeholder image

Final image note:
Place all replacement images inside the images folder. Keep the same file names if you do not want to edit the code. If you want different file names, update the src paths in index.php and the item_photo paths inside includes/setup.php before the first run, or edit the database records after setup.
