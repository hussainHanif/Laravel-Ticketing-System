# Laravel Ticketing System

A comprehensive ticketing system built with Laravel 12, Vue 3, and Filament for managing support tickets related to donations and projects.

## Features

- **Public Ticket Creation**: Vue.js form for creating tickets (no authentication required)
- **Polymorphic Relationships**: Tickets can be linked to either Projects or Donations
- **Image Upload**: Support for multiple image uploads per ticket
- **Email Notifications**: Queued email notifications for admins and users
- **Admin Panel**: Filament-based admin panel for ticket management
- **Status Management**: Ticket status tracking (Pending, In Progress, Closed)

## Requirements

- PHP 8.2 or higher
- Composer
- Node.js and npm
- Database (MySQL, PostgreSQL, or SQLite)

## Installation

1. **Clone the repository and install dependencies:**

```bash
composer install
npm install
```

2. **Configure environment:**

```bash
cp .env.example .env
php artisan key:generate
```

Update `.env` with your database credentials and mail settings.

3. **Configure Queue:**

The system uses database queues. In your `.env` file, ensure:

```
QUEUE_CONNECTION=database
```

4. **Run migrations and seeders:**

```bash
php artisan migrate
php artisan db:seed
```

This will create:
- Admin user (email: `admin@example.com`, password: `password`)
- Sample projects
- Sample donations

5. **Create storage link:**

```bash
php artisan storage:link
```

6. **Build assets:**

```bash
npm run build
# Or for development:
npm run dev
```

7. **Start queue worker:**

```bash
php artisan queue:work
```

Keep this running in a separate terminal to process email notifications.

## Usage

### Public Ticket Creation

Visit/Navigate to `/tickets/create` to access the public ticket creation form built with Vue.js.

### Admin Panel

1. Access the Filament admin panel at `/admin`
2. Login with:
   - Email: `admin@example.com`
   - Password: `password`
3. Navigate to "Tickets" to view and manage all tickets
4. Use Dropdown to change the status of the tickets

## Architecture

### Code Organization

- **Services**: Business logic is contained in service classes (`app/Services/`)
- **Controllers**: Thin controllers that delegate to services
- **Traits**: Reusable polymorphic relationship trait (`app/Traits/HasTickets.php`)
- **Enums**: PHP enums for ticket statuses (`app/Enums/TicketStatus.php`)
- **Request Validation**: Form request classes for validation
- **Jobs**: Queued jobs for email notifications
- **Mail**: Mailable classes for email templates

### Key Components

- **TicketService**: Handles ticket creation logic
- **TicketStatusService**: Handles ticket status updates and notifications
- **HasTickets Trait**: Provides polymorphic relationship for Project and Donation models
- **TicketResource**: Filament resource for admin panel

## Email Configuration

Configure your mail settings in `.env`:

## Queue Processing

The system uses database queues for email notifications. Make sure to run:

```bash
php artisan queue:work
```

For production, consider using a process manager like Supervisor to keep the queue worker running.

## API Endpoints

- `GET /api/projects` - Get list of projects
- `GET /api/donations` - Get list of donations
- `POST /api/tickets` - Create a new ticket

## Development

### Code Style

The project follows PSR-12 coding standards and includes PHPDoc annotations throughout and usage of DRY principles.
