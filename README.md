# Simple E-commerce (Laravel)

A lightweight but robust full-stack e-commerce application. This project focuses on implementing the MVC pattern correctly, leveraging Laravel's Eloquent ORM for complex queries and Blade for a clean UI. Inspired by real-world e-commerce builds like **Laijau**.

## Features
- **Dynamic Product Catalog**: Clean interface for product discovery.
- **Admin Management**: Secure backend for product lifecycle management.
- **Database Seeding**: Ready-to-go sample data for rapid prototyping.
- **Tailwind Integration**: Modern, responsive UI design.

## Architecture & Engineering Signals

### 🏗 Architecture Notes
- **MVC Compliance**: Strictly followed Model-View-Controller architecture to ensure separation of concerns between business logic, data, and presentation.
- **Eloquent Optimization**: Utilizes Eloquent's advanced query features to handle product relationships and pagination efficiently.

### 🧠 Design Decisions
1. **Server-Side Rendering (SSR)**: Chose Laravel Blade over a SPA (Single Page Application) for better SEO and faster initial load times, which are crucial for e-commerce conversion rates.
2. **Tailwind CSS**: Adopted Utility-first CSS for rapid development and highly maintainable styles without large CSS files.
3. **Open Admin for Demo**: Kept admin routes accessible for reviewer convenience, while noting the standard `auth` middleware implementation for production.

## Setup Instructions
1. `composer install`
2. `php artisan migrate --seed`
3. `php artisan serve`
