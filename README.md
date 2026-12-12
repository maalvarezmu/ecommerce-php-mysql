# Online Clothing Store: full-stack e-commerce without a framework

![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=flat&logo=mysql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=flat&logo=tailwind-css&logoColor=white)
![Apache](https://img.shields.io/badge/Apache-D22128?style=flat&logo=apache&logoColor=white)
![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg?style=flat)

> A complete online store, from product catalog to order tracking, built in plain PHP with its own MVC structure to understand what frameworks do behind the scenes.

## Why it matters

Routing, sessions, data access, permissions and order logic are written by hand here. That makes every moving part of a web application visible: how a URL reaches a controller, how a cart survives between requests, and how an order changes the inventory.

| At a glance | |
|---|---|
| **Type** | Practice project for PHP, MVC and Apache virtual hosts |
| **Architecture** | Front controller and MVC, PSR-4 autoloading |
| **Roles** | Customer and administrator |
| **Interface** | Spanish, prices in Colombian pesos |

## Preview

**Home: a selection of products in stock**

![Store home page](./public/img/preview.png)

**Shopping cart**

![Cart with quantities and total](./public/img/preview2.png)

**Product detail**

![Product detail page](./public/img/preview3.png)

## Features

### Customer
- Sign up and log in.
- Browse products by category and open their detail page.
- Add products to the cart, change quantities, remove items or empty it.
- Check out with department, city and address.
- Review past orders and their status.

### Administrator
- Manage products, including price, stock and image.
- Create and rename categories.
- See every order and move it through its states.

## Architecture

```mermaid
flowchart LR
    B([Browser]) --> A[Apache<br/>rewrite rules]
    A --> F[public/index.php<br/>front controller]
    F --> C[Controllers]
    C --> M[Models]
    M --> D[(MySQL)]
    C --> V[Views]
    V --> B
```

A URL such as `/product/show` is rewritten to the front controller, which loads `ProductController` and calls `show`.

### Order lifecycle

```mermaid
flowchart LR
    S{Enough stock<br/>for every item?} -- Yes --> P[Pending]
    S -- No --> X[Order rejected]
    P --> R[Preparing] --> L[Ready to ship] --> E[Shipped]
```

The administrator sets the state of each order.

### Design decisions
- **No framework**: a small, readable codebase where each layer has one job.
- **Single database connection** shared through a Singleton.
- **Passwords hashed** with bcrypt.
- **Parameterized queries**: values coming from requests reach the database through prepared statements.
- **Access checks on the server**: admin actions require the admin role, and customers can open only their own orders.

## Data model

```mermaid
erDiagram
    usuarios ||--o{ pedidos : places
    pedidos ||--|{ pedidos_has_productos : contains
    productos ||--o{ pedidos_has_productos : "appears in"
    categorias ||--o{ productos : groups
```

## Tech stack

| Layer | Technology |
|---|---|
| Backend | PHP (MVC), Composer autoloading, Apache |
| Data | MySQL (InnoDB, foreign keys) |
| Styling | Tailwind CSS, PostCSS |

## Getting started

### Prerequisites
- PHP, Composer and Apache
- A MySQL server
- Node.js and npm (to compile Tailwind CSS)

### Installation

```bash
git clone https://github.com/maalvarezmu/ecommerce-php-mysql.git
cd ecommerce-php-mysql
composer install
npm install
npm run build
```

### Configuration

1. Set your credentials in `config/Database.php`.
2. Run `database/database.sql`, replacing `nombre_de_la_base_de_datos` with your database name.
3. Create `public/img/uploads` with write permission for the web server.
4. Register your first user, then run the final `UPDATE` statement of the SQL script to make it an administrator.

### Apache virtual host

```apache
<VirtualHost *:80>
    ServerName store.test
    DocumentRoot "/path/to/ecommerce-php-mysql/public"
    <Directory "/path/to/ecommerce-php-mysql/public">
        DirectoryIndex index.php
        Options FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

Add `127.0.0.1 store.test` to your hosts file, restart Apache and open `http://store.test`.

## Project structure

```text
config/          Database connection and defaults
controllers/     Request handling
models/          Data access
views/           HTML templates
helpers/         Shared utilities and permission checks
public/          Front controller, styles and images
database/        SQL schema
```

## Context and credits

Images from [Pexels](https://www.pexels.com/license/).

## License

Released under the MIT License. See [LICENSE](LICENSE).
