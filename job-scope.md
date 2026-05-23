# PayPal PHP Gateway Repository — Full Job Scope

Objective:
Rebuild the legacy PayPal payment integration into a clean standalone PHP 5.6-compatible repository for showcase and reusable integration.

Analyze old project files:
- payment-process-new.php
- lib/paypal.class.php
- thankyou-paypal.php

Ignore:
- GKash
- MOLPay
- iPay88
- Offline payment
- Webcash

Repository name:
paypal-php

Requirements:
- PHP 5.6 compatible
- No Composer dependency required
- No framework dependency
- Clean reusable structure
- Similar style to Lazada/Shopee/TikTok API repos

--------------------------------------------------
TARGET REPOSITORY STRUCTURE
--------------------------------------------------

paypal-php/
├── bootstrap.php
├── config/
│   ├── paypal.php
│   └── paypal.example.php
├── src/
│   ├── PayPalClient.php
│   ├── PayPalCheckout.php
│   ├── PayPalIpnHandler.php
│   ├── PayPalResponse.php
│   └── Support/
│       ├── Logger.php
│       └── HttpClient.php
├── public/
│   ├── index.php
│   ├── checkout.php
│   ├── ipn.php
│   ├── return.php
│   ├── cancel.php
│   ├── success.php
│   └── failed.php
├── examples/
│   ├── simple-checkout.php
│   ├── ipn-example.php
│   └── order-integration.php
├── cache/
├── logs/
├── README.md
├── LICENSE
└── .gitignore

--------------------------------------------------
SENSITIVE CONFIG REQUIREMENT
--------------------------------------------------

Move all hardcoded PayPal variables into:

config/paypal.php

Do NOT hardcode credentials anywhere in source files.

Support:
- sandbox/live environment
- PayPal business email / merchant email
- notify_url
- return_url
- cancel_url
- currency
- configurable PayPal endpoint
- configurable log path

Support optional:
config/paypal.local.php

Priority:
1. paypal.local.php
2. paypal.php

--------------------------------------------------
PAYMENT FEATURES
--------------------------------------------------

Support:
1. PayPal checkout form generation
2. Auto-submit redirect to PayPal
3. PayPal return page
4. PayPal cancel page
5. PayPal IPN validation
6. Payment status parsing
7. Optional processing fee logic from legacy code if found

--------------------------------------------------
CHECKOUT FORM REQUIREMENT
--------------------------------------------------

Build reusable PayPal payment request form generator.

Support:
- item name
- item description
- quantity
- amount
- currency
- order ID / invoice ID
- customer name
- customer email
- custom parameter
- notify_url
- return_url
- cancel_url

--------------------------------------------------
IPN VALIDATION
--------------------------------------------------

Implement PayPal IPN validation.

Flow:
1. Receive IPN POST data
2. Send data back to PayPal with cmd=_notify-validate
3. Check PayPal response:
   - VERIFIED
   - INVALID
4. Validate:
   - receiver email
   - payment status
   - currency
   - amount
   - invoice/order ID

Do NOT directly update database.

Return structured response array/object.

--------------------------------------------------
STRUCTURED IPN RESPONSE
--------------------------------------------------

Example response:

[
    'success' => true,
    'verified' => true,
    'payment_status' => 'Completed',
    'order_id' => 'ORDER1001',
    'transaction_id' => 'PAYPAL_TXN_ID',
    'amount' => '10.00',
    'currency' => 'MYR',
    'payer_email' => 'customer@example.com',
    'raw' => []
]

--------------------------------------------------
IMPORTANT — SAMPLE FRONTEND REQUIRED
--------------------------------------------------

Build a FULL WORKING SAMPLE PAYMENT FLOW.

Provide a demo frontend page where user can input:

- Name
- Email
- Phone
- Item/Product Name
- Item Description
- Quantity
- Item Total
- Extra Charges
- Final Amount
- Order ID

Optional fields:
- Address
- Remark
- Custom parameter

--------------------------------------------------
FRONTEND FLOW REQUIRED
--------------------------------------------------

Flow:

1. User opens sample checkout form
2. User fills form
3. Submit payment
4. Auto redirect to PayPal
5. Complete or cancel payment
6. PayPal sends IPN to ipn.php
7. Validate IPN
8. Save IPN log
9. Redirect user to:
   - success.php
   - failed.php
   - cancel.php

--------------------------------------------------
SUCCESS PAGE REQUIRED
--------------------------------------------------

success.php must display:

- Payment success message
- Order ID
- Transaction ID if available
- Amount
- Currency
- Customer name
- Payment status
- Raw response/debug info optional

--------------------------------------------------
FAILED PAGE REQUIRED
--------------------------------------------------

failed.php must display:

- Payment failed message
- Status code
- Order ID
- Error details if available

--------------------------------------------------
CANCEL PAGE REQUIRED
--------------------------------------------------

cancel.php must display:

- Payment cancelled message
- Order ID if available
- Link back to checkout

--------------------------------------------------
LOGGING
--------------------------------------------------

Implement lightweight logger.

Support:
- IPN logs
- error logs
- debug logs
- daily log file

--------------------------------------------------
SECURITY
--------------------------------------------------

Implement:
- IPN verification with PayPal
- receiver email validation
- amount validation
- currency validation
- order ID validation
- sanitization
- replay protection helper

README must mention:
- do not commit real merchant credentials
- use local config override
- add sensitive config into .gitignore
- never trust return.php alone for order confirmation
- final order confirmation should happen only after VERIFIED IPN

--------------------------------------------------
README.md REQUIREMENTS
--------------------------------------------------

Document:
- installation
- configuration
- sandbox setup
- checkout flow
- IPN flow
- return/cancel flow
- frontend sample usage
- troubleshooting
- security notes
- legacy file mapping

--------------------------------------------------
LEGACY FILE MAPPING
--------------------------------------------------

Example:

Old File
→ New Component

lib/paypal.class.php
→ src/PayPalClient.php

payment-process-new.php
→ src/PayPalCheckout.php

thankyou-paypal.php
→ public/return.php

--------------------------------------------------
VALIDATION REQUIRED
--------------------------------------------------

After completion:

1. Run php -l against all PHP files
2. Verify no syntax errors
3. Verify sandbox checkout flow
4. Verify IPN validation works
5. Verify sample frontend works
6. Verify success/failed/cancel flow
7. Verify logging works

--------------------------------------------------
FINAL DELIVERABLES
--------------------------------------------------

Provide:
- complete repository
- all source files
- README.md
- sample frontend
- IPN demo
- php lint results
- security notes
- migration notes