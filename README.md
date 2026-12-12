# Laravel Task Manager

## Approach
I kept to standard Laravel: one resource controller, one model and Blade views styled with Bootstrap 4.

## Setup
Requires PHP 8.2+ (or the version your Laravel release needs), Composer and SQLite.

    git clone https://github.com/britneymhande1-oss/task-manager.git && cd task-manager
    composer install
    cp .env.example .env
    php artisan key:generate
    php artisan migrate      # answer "yes" if asked to create the SQLite file
    php artisan serve

Open http://127.0.0.1:8000. Run tests with `php artisan test`. No npm build is needed, but an internet connection is (Bootstrap and jQuery load from a CDN).

## Assumptions
- Single user, so no authentication.
- The newest tasks show first.
- Deleting a task is permanent.

## Bonus features
- Search by title and filter by status.
- Pagination (10 per page).
