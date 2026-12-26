<p align="center"><img src="docs/assets/banner.svg" alt="Renew-Fit, a fitness membership portal" width="100%"></p>

Renew-Fit is a fitness membership portal where members register and follow their membership, and staff manage member records.

> **About this project:** This is a reconstructed portfolio demonstration based on surviving project descriptions, not the original recovered source code. It was rebuilt with AI assistance. All members, prices and dates are sample data.

<p align="center"><img src="docs/assets/divider.svg" alt="" width="100%"></p>

## Features

| Who | What they can do |
| :-- | :-- |
| **Visitors** | View the membership plans and register |
| **Members** | Sign in and check their plan, status and membership dates |
| **Staff** | Search and filter members, edit details, activate, renew, suspend and restore memberships |

Forms are checked in the browser and on the server, and the layout works on desktop and mobile.

## Technology stack

| Layer | Tools |
| :-- | :-- |
| Interface | HTML, CSS, JavaScript |
| Backend | PHP with PDO |
| Database | MySQL or MariaDB |
| Tests | Plain PHP scripts |

## Architecture

```mermaid
%%{init: {'theme':'base','themeVariables':{'primaryColor':'#FCE8EE','primaryBorderColor':'#D9849C','primaryTextColor':'#4F4855','lineColor':'#8E8792','secondaryColor':'#EEE9F8','tertiaryColor':'#FFF8F0'}}}%%
flowchart LR
    A[Browser] --> B[PHP pages in public]
    B --> C[Validation and sign-in checks]
    B --> D[Member and plan repositories]
    D --> E[(MySQL database)]
    B --> F[Shared views]
```

## Membership statuses

| Status | Meaning | Staff can |
|---|---|---|
| Pending | Registered, not yet activated | Activate |
| Active | Within the membership period | Renew, suspend |
| Expired | End date has passed | Renew |
| Suspended | On hold | Lift the suspension |

"Expired" is worked out from the end date, so no scheduled job is needed.

## Setup

Requirements: PHP 8.1 or newer with `pdo_mysql` and `mbstring`, and MySQL 8 or MariaDB 10.5 or newer.

1. Create a database and a user for the app:

   ```sql
   CREATE DATABASE renewfit CHARACTER SET utf8mb4;
   CREATE USER 'renewfit'@'localhost' IDENTIFIED BY 'choose-a-password';
   GRANT ALL ON renewfit.* TO 'renewfit'@'localhost';
   ```

2. Load the tables and sample data:

   ```bash
   mysql -u root -p renewfit < database/schema.sql
   mysql -u root -p renewfit < database/seed.sql
   ```

3. Copy `config/config.example.php` to `config/config.php` and enter your database password.
4. Create a staff account. You will be asked for a password:

   ```bash
   php bin/create-staff.php admin "Front Desk"
   ```

5. Start the app and open http://127.0.0.1:8000

   ```bash
   php -S 127.0.0.1:8000 -t public
   ```

With XAMPP or a similar server, point the document root at the `public` folder. The app uses root-relative links, so it will not work from a subfolder.

Sample members have no passwords and cannot sign in. Register a new account to try the member side.

## Tests

```bash
php tests/validation_test.php
```

The end-to-end test needs the app running against a **test database**, because it adds a member. Create a staff account named `tester`, then:

```bash
STAFF_PASSWORD='the-tester-password' php tests/app_test.php http://127.0.0.1:8000
```

## Project structure

```text
bin/        command-line script for staff accounts
config/     database connection and example settings
database/   schema and sample data
public/     pages, admin pages, CSS, JavaScript and images
src/        repositories, validation, authentication and helpers
views/      shared header, footer, plan card and form fields
docs/       README artwork
tests/      validation and end-to-end tests
```

## Security measures

- Passwords are hashed with `password_hash`
- Database queries with user input use prepared statements
- Forms are protected with CSRF tokens
- Output is HTML-escaped
- Member and staff pages check the signed-in role

## Limitations

This is a demonstration, not a production system.

- No online payments, email verification or password reset
- The sign-in attempt limit is stored per browser session, so it does not stop a determined attacker
- Changing a member's plan does not recalculate the current period
- No history of renewals or staff changes
