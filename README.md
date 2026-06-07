# ForumShop - Developer Social Platform

ForumShop is a full-stack, single-page application (SPA) built with Laravel and Livewire. It serves as a social networking platform designed specifically for developers to share updates, exchange code snippets, and communicate in real-time.

## Features

* **Real-Time Feed:** A dynamic home feed displaying posts, media, and code snippets with instant UI updates for likes and comments using Livewire.
* **Integrated Code Editor:** Features an embedded Monaco Editor (the engine behind VS Code) allowing users to write, format, and share code natively within their posts.
* **Social Graph:** A complete follower/following system enabling users to curate their feeds and build a network.
* **Instant Messaging:** A private, real-time chat system for direct communication between users.
* **Administrative Dashboard:** A secure control panel for platform moderators to manage users, monitor activity, and enforce community guidelines (ban/unban capabilities).
* **Profile Management:** Customizable user profiles with avatar uploads and biography sections.

## Tech Stack

* **Backend:** PHP 8.x, Laravel 10/11
* **Frontend:** Laravel Livewire 3, Tailwind CSS, Alpine.js
* **Database:** MySQL, Eloquent ORM
* **Integrations:** Monaco Editor API

## Prerequisites

To run this project locally, ensure you have the following installed:
* PHP >= 8.1
* Composer
* Node.js & NPM
* MySQL Server

## Getting Started

### 1. Clone the repository
```bash
git clone [https://github.com/your-username/DevLink.git](https://github.com/your-username/DevLink.git)
cd DevLink
```

### 2. Install PHP and Node dependencies
```bash
composer install
npm install
npm run build
```

### 3. Environment Configuration
Copy the example environment file and generate your application encryption key:
```bash
cp .env.example .env
php artisan key:generate
```
Update the `.env` file with your local MySQL database credentials:
```text
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=devlink_db
DB_USERNAME=your_user
DB_PASSWORD=your_password
```

### 4. Database Setup
Run the migrations to generate the database schema. If database seeders are available, you can append `--seed` to populate test data.
```bash
php artisan migrate
```

### 5. Storage Link
Create a symbolic link to ensure user-uploaded media (avatars, post images) is publicly accessible:
```bash
php artisan storage:link
```

### 6. Run the Application
Start the Laravel development server:
```bash
php artisan serve
```
The application will be accessible at `http://localhost:8000`.

## Architecture Notes

This project heavily utilizes **Laravel Livewire** to achieve a Single Page Application (SPA) feel without the overhead of maintaining a separate API and frontend framework. State management, form validation, and DOM morphing are handled server-side, ensuring tight security and seamless integration with Laravel's Eloquent ORM. Eager loading is explicitly implemented across all feed queries to prevent N+1 performance bottlenecks.
