
# TorqueX — Automotive Parts & Smart Vehicle Solutions

## Project Overview

TorqueX is a full-stack automotive e-commerce website developed as a semester project for Information and Communication Technologies (ICT).

The platform provides an interactive shopping experience for automotive enthusiasts, combining an automotive product catalogue, smart vehicle recommendations, maintenance cost estimation, customer account management and an administrative dashboard.

## Key Features

### Customer Features

- Modern and responsive black-and-red interface
- Automotive catalogue with 36 products
- Six automotive product categories
- Product search, filtering and sorting
- Detailed product information
- Shopping cart and wishlist
- Customer registration and authentication
- Cash on Delivery demonstration checkout
- Customer account and order management
- Automotive blog and educational articles
- Newsletter subscription
- Contact and feedback system

### Smart Vehicle Finder

- 13 supported automotive brands
- 55 supported vehicle models
- Selectable manufacturing years from 2000 to 2026
- 307 vehicle recommendation mappings
- Database-driven product recommendations
- Dynamic pricing and stock availability
- Direct shopping cart integration
- Saved vehicle preferences

Vehicle recommendations are demonstration data and are not manufacturer-verified fitments.

### Smart Garage

- Vehicle maintenance cost calculator
- Estimated parts and labour costs
- Maintenance recommendations
- Saved maintenance estimates
- Printable maintenance summaries
- Recommended automotive products

### Administration

- Administrative dashboard
- Product and inventory management
- Order management
- Customer management
- Newsletter subscriber management
- Security monitoring dashboard

## Technology Stack

| Technology | Purpose |
|---|---|
| HTML5 | Website structure |
| CSS3 | Styling and responsive design |
| JavaScript | Client-side functionality |
| PHP | Server-side processing |
| MySQL / MariaDB | Database management |
| PDO | Database connectivity |
| XAMPP | Local development environment |
| Git | Version control |
| GitHub | Repository management |
| Font Awesome | Interface icons |

## Cybersecurity Features

- Password hashing and verification
- Session-based authentication
- Role-based access control
- PDO prepared statements
- CSRF protection
- Input validation
- HTML output escaping
- Failed login attempt monitoring
- Login rate limiting
- Security event logging
- Private database configuration
- Server-side checkout validation

These controls are implemented for academic demonstration and do not represent a complete production security audit.

## Database Architecture

The TorqueX database includes the following tables:

| Table | Purpose |
|---|---|
| users | Customer and administrator accounts |
| categories | Automotive product categories |
| products | Product catalogue and inventory |
| orders | Customer orders |
| order_items | Individual order products |
| wishlist | Saved customer products |
| subscribers | Newsletter subscriptions |
| maintenance_history | Maintenance records |
| contact_messages | Customer inquiries |
| login_attempts | Failed login monitoring |
| security_logs | Authentication security events |
| vehicle_compatibility | Vehicle recommendation mappings |

## Project Structure

```text
ict-ecommerce-group1/
|
|-- admin/
|   |-- includes/
|   |-- index.php
|   |-- products.php
|   |-- orders.php
|   |-- customers.php
|   |-- subscribers.php
|   |-- security.php
|
|-- api/
|-- assets/
|   |-- images/
|-- config/
|   |-- database.php
|-- css/
|-- database/
|   |-- torquex_schema.sql
|   |-- torquex_seed_data.sql
|-- includes/
|-- js/
|-- scripts/
|
|-- index.php
|-- shop.php
|-- product.php
|-- vehicle-parts.php
|-- cart.php
|-- wishlist.php
|-- checkout.php
|-- order-success.php
|-- maintenance.php
|-- login.php
|-- account.php
|-- blog.php
|-- article.php
|-- about.php
|-- contact.php
|-- README.md
```

## Installation Guide

### 1. Requirements

Install the following software:

- XAMPP with PHP and MySQL/MariaDB
- Visual Studio Code
- Git
- A modern web browser

### 2. Clone the Repository

Open PowerShell and execute:

```powershell
cd C:\xampp\htdocs

git clone -b feature-ui-home https://github.com/abdullahkhan7584/ict-ecommerce-group1.git
```

### 3. Start XAMPP

Open the XAMPP Control Panel and start:

- Apache
- MySQL

### 4. Create the Database

Open phpMyAdmin:

http://localhost/phpmyadmin/

Execute:

```sql
CREATE DATABASE IF NOT EXISTS torquex
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

Select the torquex database.

Import the following files in order:

1. database/torquex_schema.sql
2. database/torquex_seed_data.sql

Use a fresh database to avoid duplicate records.

The submission database contains:

- 6 product categories
- 36 automotive products
- 307 vehicle recommendation mappings

Private customer records and existing administrator credentials are excluded.

### 5. Create a Database User

Execute the following SQL as a database administrator.

Replace YOUR_STRONG_PASSWORD with a unique password before execution.

```sql
CREATE USER 'torquex_app'@'localhost'
IDENTIFIED BY 'YOUR_STRONG_PASSWORD';

GRANT SELECT, INSERT, UPDATE, DELETE
ON torquex.*
TO 'torquex_app'@'localhost';
```

If the account already exists, use the existing account with its correct password and verify its permissions.

### 6. Configure Database Connectivity

Create the following folder outside the website directory:

```text
C:\xampp\torquex-data\
```

Inside this folder, create:

```text
db-config.php
```

Add the following configuration:

```php
<?php

return [
    'host' => 'localhost',
    'port' => 3306,
    'database' => 'torquex',
    'username' => 'torquex_app',
    'password' => 'YOUR_STRONG_PASSWORD'
];
```

Use the same password selected during database user creation.

The configuration file must remain outside the public website directory and must never be committed to GitHub.

If XAMPP is installed in a different location, update the private configuration path in config/database.php accordingly.

### 7. Launch the Website

Open the following URL:

http://localhost/ict-ecommerce-group1/

The TorqueX homepage should now be available.

## Administrator Setup

The submission database does not contain a default administrator account.

1. Open the TorqueX website.
2. Register a new customer account.
3. Open phpMyAdmin using a database administrator account.
4. Execute the following query using the registered email address:

```sql
UPDATE torquex.users
SET role = 'admin'
WHERE email = 'YOUR_REGISTERED_EMAIL';
```

5. Log out and log in again.
6. Open the administration dashboard:

http://localhost/ict-ecommerce-group1/admin/

Only authorized administrators should perform this operation.

## Database Backup and Privacy

The repository includes the database schema and non-private catalogue data.

The following information must not be uploaded:

- Database passwords
- Private configuration files
- Customer information
- Password hashes
- Private order records
- Contact messages
- Authentication and security logs
- Complete production or personal database backups

## Testing

The project includes testing of:

- Website navigation
- Product search and filtering
- Vehicle recommendation coverage
- Shopping cart operations
- User authentication
- Checkout processing
- Administrator access
- Failed login protection
- Database import and restoration

The submission database import was tested successfully using a separate test database.

## Known Limitations

- The website is intended for academic demonstration.
- Vehicle recommendations are not manufacturer-certified.
- Product prices and specifications are demonstration data.
- Online payment gateways are not integrated.
- Cash on Delivery orders are simulated.
- Maintenance estimates are approximate.
- A complete production security audit has not been performed.
- Some external fonts and icons require internet connectivity.

## Academic Information

**Project Name:** TorqueX

**Course:** Information and Communication Technologies

**Semester:** First Semester

**Project Type:** Full-Stack Automotive E-Commerce Website

## Conclusion

TorqueX demonstrates the practical integration of frontend development, backend programming, relational databases, e-commerce functionality and fundamental cybersecurity principles within a unified automotive platform.

---

**TorqueX — Driven by Passion. Built for Performance.**


## Project Team and Contributions

TorqueX is a collaborative academic project divided into eight technical modules covering frontend development, backend development, database management, e-commerce, cybersecurity, smart automotive solutions and quality assurance.

| Team Member | Registration No. | Assigned Role |
|---|---|---|
| Muhammad Abdullah Khan | 2604270 | Project Lead & Backend Developer |
| Umar Ali Khan | 2604275 | Frontend Development & UI/UX |
| Muhammad Bilal | 2604305 | E-Commerce & Shopping System |
| Haseeb | 2604291 | Database Design & Management |
| Rai Ahmed Hayat | 2604272 | Cybersecurity & Authentication |
| Laraib Asif | 2604282 | Smart Vehicle Finder |
| Azka Usman | 2604297 | Smart Garage & Content Management |
| Muhammad Umair Shaikh | 2604310 | Admin Dashboard & Quality Assurance |

### Module Responsibilities

#### Muhammad Abdullah Khan — Project Lead & Backend Developer

- Project planning and system architecture
- PHP backend and API development
- Integration of website modules
- GitHub repository management
- Final deployment and team coordination

#### Umar Ali Khan — Frontend Development & UI/UX

- Homepage development
- HTML and CSS implementation
- Navigation and hero slider
- Responsive layouts
- Website styling and user experience

#### Muhammad Bilal — E-Commerce & Shopping System

- Product catalogue and product details
- Product search, filtering and sorting
- Shopping cart and wishlist
- Checkout and order placement
- Client-side storage and JavaScript functionality

#### Haseeb — Database Design & Management

- Relational database architecture
- Primary and foreign key relationships
- Database normalization
- Product catalogue data management
- Database backup, export and restoration

#### Rai Ahmed Hayat — Cybersecurity & Authentication

- User registration and authentication
- Password hashing and session management
- Prepared statements and CSRF protection
- Failed login attempt monitoring
- Security logging and role-based access control

#### Laraib Asif — Smart Vehicle Finder

- Dynamic vehicle selection
- Vehicle recommendation mappings
- Database-driven product recommendations
- Saved vehicle preferences
- Shopping cart integration

#### Azka Usman — Smart Garage & Content Management

- Maintenance cost estimation
- Parts and labour calculations
- Maintenance history and printable estimates
- Automotive blog and articles
- Newsletter and contact functionality

#### Muhammad Umair Shaikh — Admin Dashboard & Quality Assurance

- Administrative dashboard
- Product and inventory management
- Customer and order management
- Functional testing and bug identification
- Quality assurance and project documentation
