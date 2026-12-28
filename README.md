# Job Listing Platform

A full-stack Laravel web application for publishing job vacancies, discovering opportunities, and submitting job applications. The platform combines job management, search, bookmarking, and applicant workflows in a single web interface.

## Features

- Browse paginated job listings and detailed vacancy pages
- Search vacancies by keywords and location
- Register, sign in, and manage a personal profile with an avatar
- Publish, edit, and delete job listings
- Manage company information, salary, job type, remote-work status, requirements, and benefits
- Bookmark vacancies and manage saved jobs
- Submit applications with contact details, a message, and a PDF resume
- Send email notifications after job applications are submitted
- Manage personal job listings through a dashboard
- Enforce listing ownership for update and delete operations through Laravel policies

## Technology Stack

| Layer | Technology |
| --- | --- |
| Backend | PHP 8.2+, Laravel 12 |
| Frontend | Blade, Tailwind CSS, Vite |
| Database | PostgreSQL |
| Database Management | pgAdmin |
| ORM | Laravel Eloquent |
| Authentication | Laravel sessions and authorization policies |
| Notifications | Laravel Mail |
| File Storage | Laravel Filesystem |

## Project Structure

```text
app/Http/Controllers/    Application workflows
app/Models/              User, Job and Applicant models
app/Policies/            Job ownership authorization
database/migrations/     Relational database schema
database/seeders/        Sample jobs and users
resources/views/         Blade pages and components
routes/web.php           Web routes
tests/                   Test scaffold
```

## Getting Started

### Prerequisites

- PHP 8.2+
- Composer
- Node.js and npm
- PostgreSQL
- pgAdmin (optional)

### 1. Installation

```bash
git clone https://github.com/tanule7/job-listing.git
cd job-listing

composer install
npm install
cp .env.example .env
php artisan key:generate
```

### 2. Database Configuration

Start your PostgreSQL server and create a database
named `job_listing`.

Configure your `.env` file:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=job_listing
DB_USERNAME=postgres
DB_PASSWORD=your_password
```

Run the database migrations:

```bash
php artisan migrate
```

Optionally, populate the database with sample records:

```bash
php artisan db:seed
```

### 3. Run the Application

```bash
php artisan storage:link
npm run build
php artisan serve
```

Open http://localhost:8000 in your browser.

For frontend development with live updates, run:

```bash
npm run dev
```

## Email Configuration

By default, email notifications are written to application
logs. Configure an appropriate mail transport in your
local `.env` file to enable real email delivery.

Never commit database or email credentials.

## Engineering Highlights

- Model-View-Controller (MVC) architecture
- Object-relational mapping with Eloquent
- Relational database design using PostgreSQL
- CRUD operations
- Session-based authentication
- Policy-based authorization
- Search and pagination
- File upload and storage management
- Email notification integration

## Future Improvements

- Private resume storage with access-controlled downloads
- Extended authorization coverage
- Comprehensive automated tests
- Production deployment configuration
