# paypal-php

Standalone PHP 5.6-compatible PayPal checkout and IPN integration demo, designed with a modular payment processing flow, transaction verification handling, and payment callback support.

## What this repo covers

- Checkout form generation
- Auto-submit redirect to PayPal
- Return, cancel, success, and failed pages
- IPN validation against PayPal
- Local logging
- File-based order snapshots for demo purposes

## Installation

1. Copy the repository into your web root, or host it under `http://localhost/paypal-api`.
2. Create `config/paypal.local.php` from `config/paypal.example.php`.
3. Set your PayPal sandbox or live merchant email, endpoint, and URLs.
4. Make sure `cache/` and `logs/` are writable by PHP.

## Configuration

Use `config/paypal.local.php` for secrets and environment-specific values.

Priority order:

1. `config/paypal.local.php`
2. `config/paypal.php`

Do not commit real merchant credentials. Keep them in the local override file.

## Sample checkout flow

Open:

`/paypal-api/public/index.php`

Fill in the form and submit it.

The flow is:

1. User submits checkout form.
2. `public/checkout.php` builds the PayPal POST fields.
3. The browser auto-submits to PayPal.
4. PayPal returns the buyer to `public/return.php`.
5. PayPal sends IPN to `public/ipn.php`.
6. `public/ipn.php` validates the message and stores a local order snapshot.
7. `public/success.php` can show the verified payment details.

## IPN flow

The IPN handler performs:

- `cmd=_notify-validate` round-trip verification
- receiver email validation
- payment status validation
- amount validation
- currency validation
- invoice/order ID validation
- replay protection using a local cache file

Do not treat `return.php` alone as proof of payment. Final confirmation should be based on a verified IPN.

## Frontend sample usage

The demo checkout page supports:

- Name
- Email
- Phone
- Item/product name
- Item description
- Quantity
- Item total
- Extra charges
- Final amount
- Order ID
- Optional address
- Optional remark
- Optional custom parameter

## Legacy Flow Refactoring

- Refactored legacy PayPal gateway logic into dedicated service classes for API communication and IPN verification handling.
- Migrated payment checkout processing into standalone public checkout endpoints.
- Separated successful payment return handling into dedicated success and return response pages.
- Isolated failed or cancelled transaction flows into dedicated payment status endpoints.

## Troubleshooting

- If PayPal does not return to your site, verify the `return_url` and `cancel_url` in `config/paypal.local.php`.
- If IPN validation fails, check `logs/paypal-YYYY-MM-DD.log`.
- If local order details do not appear, confirm that `cache/orders` is writable.
- If you are testing live payments, switch the endpoint and IPN endpoint from sandbox to live in local config.

## Security notes

- Never commit real merchant credentials.
- Use the local config override for secrets.
- Never rely on browser return alone for order confirmation.
- Confirm payment only after a verified IPN.
- Keep logging enabled during sandbox testing, then tune log retention for production.

