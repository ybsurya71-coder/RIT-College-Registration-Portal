# RIT College Registration Portal

A PHP + MySQL full-stack starter for Rajeev Institute of Technology, Hassan.

## Requirements
- PHP 8.1+
- MySQL 8+
- Composer (optional; only needed if you install a PDF library)
- VS Code

## Run on macOS
1. Install PHP and MySQL (Homebrew: `brew install php mysql`).
2. Start MySQL: `brew services start mysql`
3. Create the database:
   ```bash
   mysql -u root -p < database/college_registration.sql
   ```
4. Copy `config/config.example.php` to `config/config.php` and update database credentials.
5. From this folder run:
   ```bash
   php -S localhost:8000
   ```
6. Open http://localhost:8000

## Admin setup
For safety, create the first admin with:
```bash
php scripts/create_admin.php
```
Follow the prompts. Do not use the sample password in production.

## Important
- This is an academic project starter. Before public deployment, configure HTTPS, mail delivery, backups, rate limiting, malware scanning for uploads, privacy notices and production-grade error logging.
- College facts, course availability, eligibility, fees, placements, contact details and images must be verified against the official RIT website before publication. Unverified information is deliberately not fabricated.
- Email delivery is not configured in this starter; connect an SMTP provider before production.
- PDF receipt uses a print-friendly HTML page. A PDF library can be added later if required.


## Visual update
- Homepage hero uses a campus photograph published on the official RIT website.
- Department cards use representative subject photographs from Unsplash; they are illustrative and are not represented as photographs of RIT laboratories.
- Official institute facts and address should be rechecked on https://rithassan.ac.in/ before public deployment.
- Create `config/config.php` from `config/config.example.php` and enter your local MySQL credentials. Do not upload real credentials to a public repository.
