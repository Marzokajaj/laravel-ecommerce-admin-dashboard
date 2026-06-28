# Laravel E-commerce Admin Dashboard

A Laravel-based admin dashboard for managing an e-commerce store.

This project focuses on the admin side of an online store. It includes category management, product management, product images, and website settings.

---

## Features

### Dashboard

- Real statistics from the database
- Categories count
- Products count
- Product images count
- Discounted products count

### Categories

- Create categories
- Edit categories
- Delete categories
- Parent and child categories
- Prevent deleting categories that have products
- Prevent deleting categories that have child categories
- Category image upload

### Products

- Create products
- Edit products
- Delete products
- Product main image upload
- Multiple product gallery images
- Delete individual product images
- Product colors
- Product sizes
- Product price and discount price
- Product description
- Product category relation

### Settings

- Website name
- Website description
- Email
- Phone
- Address
- Logo
- Favicon
- Social media links

---

---

## Project Screenshots

### Dashboard

![Dashboard](docs/screenshots/dashboard.png)

### Categories Page

![Categories Page](docs/screenshots/categories.png)

### Products Page

![Products Page](docs/screenshots/products.png)

### Create Product Page

![Create Product Page](docs/screenshots/create-product.png)

### Edit Product Page

![Edit Product Page](docs/screenshots/edit-product.png)

### Settings Page

![Settings Page](docs/screenshots/settings.png)


## Technologies Used

- PHP
- Laravel
- MySQL
- Blade
- Bootstrap
- jQuery
- Select2
- Dropify
- HTML
- CSS
- JavaScript

---

## Installation

1. Install PHP dependencies:

`composer install`

2. Copy environment file:

`cp .env.example .env`

On Windows, you can copy `.env.example` manually and rename the copy to `.env`.

3. Generate application key:

`php artisan key:generate`

4. Create a MySQL database named:

`store_electric`

5. Run migrations:

`php artisan migrate`

6. Create storage link:

`php artisan storage:link`

7. Clear cache:

`php artisan optimize:clear`

8. Run the project:

`php artisan serve`

Then open:

`http://127.0.0.1:8000`

---

## Main Routes

- `/login`
- `/register`
- `/index`
- `/categories`
- `/products`
- `/products/create`
- `/settings`

---

## Notes

This project is focused on the admin dashboard only.

It does not currently include:

- Customer storefront
- Shopping cart
- Checkout
- Orders system
- Payment integration

These features can be added in future versions.

---

## Future Improvements

- Add frontend store pages
- Add cart and checkout
- Add orders management
- Add customer management
- Add product search and filters
- Add pagination
- Add roles and permissions
- Improve UI and responsive design
- Delete uploaded image files from storage when records are deleted
- Add seeders for demo data

---

## Author

Marzok Ajaj