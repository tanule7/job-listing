# Job Listing Platform

A full-stack Laravel web application for publishing job vacancies, discovering opportunities, and submitting job applications. The platform combines job management, search, bookmarking, and applicant workflows in a single web interface.

## Features

- Browse paginated job listings and detailed vacancy pages
- Search vacancies by keywords and location
- Register, sign in, and manage a personal profile with an avatar
- Publish, edit, and delete job listings with company information, salary, job type, remote-work status, requirements, and benefits
- Bookmark vacancies and manage saved jobs
- Submit applications with contact details, a message, and a PDF resume
- Send an email notification to the job poster after an application is submitted
- Manage personal job listings through a dashboard
- Enforce listing ownership for update and delete operations through a Laravel policy

## Technology stack

| Layer | Technology |
| --- | --- |
| Backend | PHP 8.2+, Laravel 12 |
| Frontend | Blade, Tailwind CSS, Vite |
| Database | SQLite (default), Laravel Eloquent ORM |
| Authentication | Laravel sessions and authorization policies |
| Notifications | Laravel Mail |
| File storage | Laravel filesystem |

## Project structure

```text
app/Http/Controllers/    Job, application, bookmark and account workflows
app/Models/              User, Job and Applicant models
app/Policies/            Job ownership authorization
database/migrations/     Relational database schema
database/seeders/        Sample jobs and users
resources/views/         Blade pages, components and email template
routes/web.php           Web routes
tests/                   Test scaffold
```

## Getting started

**Prerequisites:** PHP 8.2 or later, Composer, Node.js, and npm.

```bash
git clone https://github.com/tanule7/job-listing.git
cd job-listing

composer install
npm install
cp .env.example .env
php artisan key:generate

touch database/database.sqlite
php artisan migrate
php artisan storage:link
npm run build
php artisan serve
```

Open http://localhost:8000. The example environment uses SQLite. To populate the platform with sample records, review the demo seeders and run:

```bash
php artisan db:seed
```

By default, mail is written to application logs. Configure a mail transport in your local `.env` to send real email notifications. Do not commit credentials.

## Engineering notes

The project demonstrates MVC architecture, CRUD operations, relational database modeling, authentication and authorization, search and pagination, file uploads, and email integration.

This is a portfolio project. Before deploying for real applicants, résumé files should be moved to private storage with access-controlled downloads, authorization coverage should be reviewed, and automated workflow tests should be expanded.
