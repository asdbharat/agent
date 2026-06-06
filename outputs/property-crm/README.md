# Property Sales CRM

A modern, mobile-friendly PHP 8/MySQL starter CRM for real estate sales teams. It replaces paper diaries with digital customer capture, follow-up tracking, property matching, and rule-based lead intelligence.

## Quick Start

1. Create a MySQL database named `property_crm`.
2. Import `database/schema.sql`.
3. Copy `config/env.example.php` to `config/env.php` and update your database credentials.
4. Run from this folder:

```bash
php -S localhost:8080
```

5. Open `http://localhost:8080`.

Default login after importing the schema:

- Email: `admin@propertycrm.local`
- Password: `Admin@12345`

## Included Modules

- Secure authentication with roles
- Dashboard action center
- Customer 360 profile
- Customer notes, family, preferences, and scoring
- Property management
- Follow-up tracking
- Communications timeline
- Site visits, loans, payments, documents schema
- Reports foundation
- Rule-based lead scoring and property matching services

## Project Structure

```text
assets/
  css/app.css
  js/app.js
config/
  database.php
  env.example.php
  session.php
database/
  schema.sql
includes/
  auth.php
  csrf.php
  footer.php
  functions.php
  header.php
  sidebar.php
services/
  LeadScoringService.php
  PropertyMatchingService.php
customers/
properties/
followups/
reports/
dashboard.php
index.php
login.php
logout.php
```
