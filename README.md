# My API

Laravel 8 API powering the test API platform. It captures lead
submissions, manages agent applications, and exposes admin authentication flows with
JWT tokens. Every submission endpoint persists data and triggers the appropriate email
notifications so the operations team and prospects stay informed.

## Features

-   Coverage request intake with company email alerts
-   Contact form with automatic acknowledgement to the sender
-   Agent onboarding workflow including confirmation emails
-   Newsletter subscription storage with duplicate detection
-   Admin-only login that returns short-lived JWT tokens
-   Authenticated password reset endpoint for the seeded admin user
-   Centralised email templating via Blade views

## Getting Started

### Prerequisites

-   PHP 8.0+ (Laravel 8 compatible)
-   Composer 2+
-   MySQL (or any database supported by Laravel)
-   Node/npm if you plan to compile frontend assets (optional)

### Installation

1. Clone the repository:
    ```bash
    git clone https://github.com/Jayjtech/website-api.git
    cd website-api
    ```
2. Install PHP dependencies:
    ```bash
    composer install
    ```
3. Copy the environment template and update values:
    ```bash
    cp .env.example .env
    ```
4. Generate the Laravel application key:
    ```bash
    php artisan key:generate
    ```
5. Configure your database connection in `.env` (`DB_*` variables).
6. Run migrations to create all tables (including the new request models):
    ```bash
    php artisan migrate
    ```
7. Seed the default administrator account (credentials pulled from `ADMIN_EMAIL` /
   `ADMIN_PASSWORD` or their defaults):
    ```bash
    php artisan db:seed
    ```
8. Start the local development server:
    ```bash
    php artisan serve
    ```

## Configuration Notes

Set or verify the following environment variables:

-   `APP_NAME` – referenced in outgoing emails.
-   `COMPANY_EMAIL` – recipient for coverage-request notifications (defaults to
    `admin@klord.com`).
-   `ADMIN_EMAIL` / `ADMIN_PASSWORD` – credentials for the seeded admin account.
-   `JWT_SECRET` – optional override for the JWT signing key (falls back to `APP_KEY`).
-   Mail transport settings (`MAIL_MAILER`, `MAIL_HOST`, etc.) to ensure emails send.

## API Reference

A detailed endpoint-by-endpoint guide (request payloads, responses, auth flow) lives in
[`API.md`](API.md). Share it with frontend consumers for integration details.

### Core Endpoints Summary

| Method | Endpoint                        | Description                                |
| ------ | ------------------------------- | ------------------------------------------ |
| POST   | `/api/coverage-request`         | Store coverage request & notify company    |
| GET    | `/api/coverage-requests`        | List coverage requests (newest first)      |
| PATCH  | `/api/coverage-requests/{id}/status` | Update coverage request status             |
| POST   | `/api/contact`                  | Store contact message & email sender       |
| GET    | `/api/contact-messages`         | List contact messages                      |
| POST   | `/api/become-an-agent`          | Submit agent application & email applicant |
| GET    | `/api/become-an-agent`          | List agent applications                    |
| PATCH  | `/api/become-an-agent/{id}/status` | Update agent application status            |
| POST   | `/api/subscribe-to-newsletters` | Create newsletter subscription             |
| POST   | `/api/admin/login`              | Issue JWT for admin                        |
| POST   | `/api/admin/reset-password`     | Update admin password (JWT required)       |

## Emails

The API leverages Blade templates under `resources/views/mail_templates` and uses the
`MailSender` trait to dispatch messages. Ensure your mail settings are configured before
hitting endpoints that send emails.

## Testing

Run the bundled tests with:

```bash
php artisan test
```

## Contributing

1. Fork the repo and create a feature branch.
2. Make your changes with tests where applicable.
3. Run `php artisan test` before opening a pull request.

## License

This project uses the [MIT License](LICENSE) unless otherwise noted.
