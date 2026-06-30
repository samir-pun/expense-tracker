Expense Tracker

A simple and modern Expense Tracking Web Application built with Laravel.
It allows users to manage their income and expenses with authentication and a clean dashboard UI.


Features
 User Authentication (Login / Register)
 User-based expense management
 Add income & expenses
 Edit expenses
 Delete expenses
 Dashboard view for all expenses
 Clean UI with Tailwind CSS
 Dark mode support (Laravel Breeze UI)


Tech Stack
    Laravel 12
    PHP 8.2
    MySQL
    Tailwind CSS
    Laravel Breeze


Installation
    git clone https://github.com/samir-pun/expense-tracker.git

    composer install
    npm install

    cp .env.example .env
    php artisan key:generate

    php artisan migrate

    php artisan serve


Author
Name: Samir Pun
GitHub: https://github.com/samir-pun


Future Improvements
Charts for income vs expenses
Monthly reports
Export PDF
Mobile version