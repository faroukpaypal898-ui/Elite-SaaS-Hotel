# Environment Setup

The `.env` file is critical for configuring how Elite SaaS Hotel runs in your specific environment. **Never commit your `.env` file to version control.**

## Database Configuration

We support MySQL, PostgreSQL, and SQLite.
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=elite_hotel
DB_USERNAME=root
DB_PASSWORD=
```

## Payment Gateways

You will need API keys for Stripe and PayPal to process payments.
```env
STRIPE_KEY=your-stripe-public-key
STRIPE_SECRET=your-stripe-secret-key

PAYPAL_CLIENT_ID=your-paypal-client-id
PAYPAL_SECRET=your-paypal-secret
PAYPAL_MODE=sandbox # Use 'live' for production
```

## WebSockets / Reverb

For real-time functionality (chat, booking alerts), Laravel Reverb is used.
```env
REVERB_APP_ID=my-app-id
REVERB_APP_KEY=my-app-key
REVERB_APP_SECRET=my-app-secret
REVERB_HOST="localhost"
REVERB_PORT=8080
REVERB_SCHEME=http
```

## Mail Server

Configure SMTP to send invoices and registration emails.
```env
MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```
