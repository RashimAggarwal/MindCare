# MindCare Laravel MVC

MindCare is a Laravel MVC mental health self-assessment platform. It helps individuals reflect on their current mental health status, receive a clear interpretation, and view guidance for support.

## Project Objective

To develop a PHP-based platform for individuals to self-assess their mental health status and receive actionable guidance for support. The system uses mental health screening principles to evaluate responses and provide users with a clear interpretation of their mental health status. It also offers recommendations and resources for seeking professional help if needed.

## Features

- Laravel routes, controllers, Eloquent model, migration, and Blade views
- Attractive responsive landing page
- Login, signup, logout, profile update, and password update
- Password reset request screen
- Depression, anxiety, and stress assessment tests
- Anonymous assessment option
- Score-based minimal, mild, moderate, and severe interpretation
- Assessment result storage in the database
- Assessment history table
- User dashboard with mood tracker and reminders
- Counseling appointment request system
- Resource center with articles and emergency support contacts
- Rule-based mental health FAQ chatbot
- Admin analytics dashboard
- Admin user, question, report, appointment, and resource management
- Printable/PDF-style assessment report through browser print
- Privacy and safety notice

## Demo Admin Login

```text
Email: admin@mindcare.local
Password: admin12345
```

## Run in VS Code

Open this folder in VS Code:

```text
C:\Users\dell\Documents\New project\mindcare-laravel
```

Then run:

```bash
php artisan migrate
php artisan serve
```

Visit:

```text
http://127.0.0.1:8000
```

## MVC Structure

- `routes/web.php` defines the website routes.
- `app/Http/Controllers` contains page and assessment controllers.
- `app/Models/Assessment.php` contains the assessment model and interpretation logic.
- `database/migrations` contains users, questions, assessments, responses, articles, mood entries, and appointment tables.
- `resources/views` contains Blade templates.
- `public/assets` contains the custom CSS and JavaScript.

## Important Note

This platform is educational and does not replace diagnosis, therapy, or professional medical care.
