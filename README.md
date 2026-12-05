
# Laravel Mail Diagnostics

A practical Laravel Artisan command for inspecting mail configuration and testing email delivery.

## Features

- Inspect the default mailer.
- List configured mailers and transports.
- Check sender email configuration.
- Test email delivery using a selected mailer.
- Validate recipient email addresses.
- Display mail delivery errors.
- Avoid exposing SMTP passwords or API credentials.

## Requirements

- PHP 8.2 or later
- Laravel 11, 12, or 13
- A configured Laravel mailer

## Installation

Copy the command file into:

`app/Console/Commands/DiagnoseMail.php`

Laravel automatically discovers commands in the `app/Console/Commands` directory.

## Usage

### Inspect mail configuration

```bash
php artisan mail:diagnose
```

### Send a test email

```bash
php artisan mail:diagnose --send-test --to=you@example.com
```

### Test a specific mailer

```bash
php artisan mail:diagnose --mailer=smtp --send-test --to=you@example.com
```

### Inspect another configured mailer

```bash
php artisan mail:diagnose --mailer=postmark
```

## Example Output

```text
Mail Diagnostics

Default Mailer: smtp

Mailer      Transport    Status
smtp        smtp         Configured
log         log          Configured

Sender: hello@example.com

Mail configuration inspection completed.
```

A successful send test confirms that Laravel handed the message to the configured mail transport without reporting an exception. It does not guarantee inbox delivery.

## Common Problems

### SMTP connection refused

Check the SMTP host, port, firewall, and server availability.

### Authentication failed

Verify the SMTP username and password.

### Incorrect sender address

Check `MAIL_FROM_ADDRESS` and the provider's sender verification requirements.

### Emails are not arriving

Check spam folders, provider delivery logs, DNS records, and domain authentication.

### Configuration changes are not applied

Review `config/mail.php` and refresh cached configuration when appropriate.

## Environment Variables

Typical SMTP configuration:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=your-username
MAIL_PASSWORD=your-password
MAIL_FROM_ADDRESS=hello@example.com
MAIL_FROM_NAME="${APP_NAME}"
```

Never commit real credentials or `.env` files to GitHub.

## Safety Notes

- Configuration inspection does not send email.
- Email delivery tests require an explicit recipient.
- Test emails are sent to the address supplied by the operator.
- Credentials are never printed by the command.
- Use a test mailbox when checking production configuration.

## Testing

```bash
php artisan test --filter=MailDiagnosticsTest
```

## Project Structure

```text
app/
└── Console/
    └── Commands/
        └── DiagnoseMail.php

tests/
└── Feature/
    └── MailDiagnosticsTest.php
```

## References

- [Laravel Mail Documentation](https://laravel.com/docs/13.x/mail)
- [Laravel Artisan Documentation](https://laravel.com/docs/13.x/artisan)

## License

MIT
