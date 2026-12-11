# NerdCard

Digital business card application with secure user authentication (MFA: email + authenticator app), an admin portal to CRUD users and set permissions, per-user subfolder cards (`domain.com/<user-name>`), multiple cards per user with a default, and editable profile picture, contact information, and user-defined QR code.

## Stack

- PHP + MySQL (backend/server side)
- HTML/CSS3/JS (frontend)

## Install

```bash
composer install
```

Create `.env` from `.env.example` and configure your database credentials.

## Run

Serve the `public/` directory with PHP's built-in server:

```bash
php -S localhost:8000 -t public
```

## Test

```bash
php tests/CardTest.php
```

## License

[MIT](LICENSE)
