
# The Whispering Spoon 🍽️

**The Whispering Spoon** is a restaurant website designed to provide an elegant and interactive digital dining experience. It combines a visually appealing interface with essential restaurant functionalities, allowing customers to explore menu items and manage their food selections.

The project uses PHP and MySQL for backend operations and database management, alongside HTML, CSS, and JavaScript for the frontend.

## Features

### Restaurant Menu
- Browse available food items.
- Explore menu categories.
- View individual food item details.
- Filter vegetarian and non-vegetarian items.
- Interactive menu interface.

### Shopping Cart
- Add food items to the cart.
- View selected items.
- Manage cart contents.
- Review selections before proceeding.

### Menu Management
- Add new menu items.
- Update existing food item details.
- Delete menu items.
- Manage restaurant menu information through the backend.

### User Interface
- Elegant black and golden visual theme.
- Responsive website layout.
- Interactive elements and navigation.
- Category-based menu browsing.

## Technology Stack

| Technology | Purpose |
|---|---|
| HTML5 | Website structure |
| CSS3 | Styling and responsive design |
| JavaScript | Frontend interactions |
| PHP | Backend development |
| MySQL | Database management |
| XAMPP | Local development environment |

## Getting Started

### Prerequisites

Before running the project, ensure you have:

- XAMPP installed.
- Apache server configured.
- MySQL database server.
- A modern web browser.
- A code editor such as Visual Studio Code.

### 1. Download the Project

Download or clone the repository and open the project folder.

### 2. Move the Project to XAMPP

Place the project directory inside the XAMPP `htdocs` folder.

For example:

```text
C:\xampp\htdocs\whispering-spoon
```

### 3. Start XAMPP Services

Open the XAMPP Control Panel and start:

- Apache
- MySQL

### 4. Configure the Database

Open phpMyAdmin:

```text
http://localhost/phpmyadmin
```

Create a database named:

```text
whispering_spoon
```

Import the project's database SQL file if one is included.

Update the database connection settings in the PHP configuration file with your local MySQL credentials.

### 5. Run the Website

Open your browser and visit:

```text
http://localhost/whispering-spoon/
```

The website should now be accessible through your local XAMPP server.

## Project Overview

The Whispering Spoon brings together restaurant menu browsing, food selection, cart management, and backend-driven menu operations in a single web application.

The project focuses on combining functional web development with a consistent visual identity and an intuitive user experience.

## Future Improvements

- Online ordering and payment integration.
- Customer registration and login.
- Order history and tracking.
- Enhanced restaurant administration.
- Improved mobile experience.

---

**The Whispering Spoon** — An elegant digital dining experience.


## InfinityFree deployment

1. Upload the repository contents into `htdocs`, keeping the folder structure. The root `index.php` redirects to the public homepage.
2. In InfinityFree phpMyAdmin, select the existing project database and import `sql/infinityfree_migration.sql`. This is an additive migration: it keeps existing users, menu items, orders and bookings, and adds the columns/tables used by checkout, profile settings and reviews.
3. In File Manager, copy `includes/db.local.example.php` to `includes/db.local.php`. Edit the copied file with the MySQL host, username, password and database name from the InfinityFree MySQL Databases page. Do not upload real credentials to GitHub.
4. Ensure `includes/db.local.php` is not committed. The repository's `.gitignore` excludes it.
5. Open the site and test registration/login, menu images, add-to-cart, quantity changes, checkout, receipt, table booking, reviews, and the admin pages.

The root asset rewrite in `.htaccess` serves files from `public/assets` at `/assets`, allowing existing page styles and image URLs to work on the root-hosted domain.
