# AI Business Assistant SaaS

A Laravel 12 multi-tenant lead-management MVP for coaching centres, real estate teams, travel agencies, restaurants and small businesses.

## What is included

- Business workspaces with membership-based tenant isolation.
- Login and workspace registration.
- Public enquiry form links, lead capture, search, pipeline status, intent, priority and lead score.
- OpenAI-powered lead analysis and suggested replies (queued; requires an API key).
- Follow-up scheduling with queued email reminders.
- Daily AI sales reports generated from per-business lead aggregates.
- Encrypted WhatsApp Cloud API credentials and queued outbound text messages.
- Starter, Professional and Business monthly plan records.

AI analysis, WhatsApp messaging, follow-up email and daily reports require configured credentials and a running queue worker. Subscription plans and records are present, but billing checkout is not connected because a payment provider was not specified. Configure your legal basis, consent, privacy notice, retention, and provider terms before sending customer information to external services.

## Requirements

- PHP 8.2+
- Composer
- Node.js and npm
- MySQL 8+

## Setup

1. Create a MySQL database named `ai_business_assistant`.
2. Copy `.env.example` to `.env` and set database credentials, then run:

```bash
composer install
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
```

Set `OPENAI_API_KEY` to enable AI lead analysis and reports. Choose the model with `OPENAI_MODEL` if needed. Lead enquiry text is sent to OpenAI when this integration is enabled; review your privacy obligations and obtain any required customer consent.

For WhatsApp outbound messaging, register and configure a Meta WhatsApp Business Platform app, then enter its phone-number ID and access token in **Workspace → WhatsApp**. The access token is encrypted in the database. Collect customer opt-in and comply with Meta’s message/template rules.

## Run workers and scheduler

Run the app and queue worker in separate terminals:

```bash
php artisan serve
php artisan queue:work
```

Run the scheduler locally with `php artisan schedule:work`. Production deployments must also run Laravel’s scheduler every minute. It queues due follow-up reminders each minute and daily sales reports at 6:00 PM in the application timezone. Configure `MAIL_*` settings to deliver reminder emails; the default mail driver logs them.

## Tests

```bash
php artisan test
```

The test environment uses in-memory SQLite regardless of the local MySQL configuration.

## Subscription revenue examples

Illustrative gross recurring subscription revenue: ₹4,990 for 10 Starter customers, ₹9,990 for 10 Professional customers, ₹19,980 for 20 Professional customers and ₹39,980 for 40 Professional customers. These figures exclude API, hosting, support, taxes and other expenses.
