# Quietdock

Quietdock's Customer Segment Wholesale is the wholesale record: a customer, a job, a price, and the person who did the work.

![Dashboard of Quietdock](docs/screenshots/dashboard.svg)

Customer Segment Wholesale is the wholesale desk Quietdock runs in Johannesburg, South Africa. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in ZAR. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Quietdock
- Admin at `/admin` with a dashboard that counts every book in ZAR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `QUIE-0815`
- Three roles: owner, lead, and floor
- Sample rows that name Quietdock and are not the rows of another app
- Chat on the public site
- South Africa profile: ZAR, VAT 15%, timezone Africa/Johannesburg, locale en_ZA, address 915 Rivonia Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Quietdock uses Customer Segment Wholesale to keep the day's work in Johannesburg: the main record, the people who pay, the money in ZAR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `QUIE-0815`

This copy is seeded for South Africa (ZAR, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Quietdock only.

## Books

### Customer Segment Wholesale

Table `b0815_record`.

- **Order number** (`order_no`, string)
- **Account** (`account_name`, string)
- **Channel** (`channel_name`, string)
- **Window start** (`window_start`, datetime)
- **Tax** (`tax_amount`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Customer Segment Wholesale record 1 · Amara Osei Quietdock · Quietdock · 1125.00
- Customer Segment Wholesale record 2 · Chika Boateng Quietdock · Quietdock · 1149.00
- Customer Segment Wholesale record 3 · Kwame Osei Quietdock · Quietdock · 1173.00
- Customer Segment Wholesale record 4 · Amina Boateng Quietdock · Quietdock · 1197.00

### Accounts · Customer Segment Wholesale

Table `b0815_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Location** (`location_name`, string)
- **Quantity** (`quantity_count`, int)
- **Handler** (`handler_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Customer Segment Wholesale party 1 · Jelani Osei Quietdock · Quietdock · 1136.00
- Customer Segment Wholesale party 2 · Zuri Boateng Quietdock · Quietdock · 1160.00
- Customer Segment Wholesale party 3 · Kofi Osei Quietdock · Quietdock · 1184.00
- Customer Segment Wholesale party 4 · Ayo Boateng Quietdock · Quietdock · 1208.00

### Money · Quietdock

Table `b0815_cash`.

- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)
- **Issued** (`issued_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)

Sample rows already loaded:

- Customer Segment Wholesale cash 1 · Imani Osei Quietdock · Quietdock · 1147.00
- Customer Segment Wholesale cash 2 · Thabo Boateng Quietdock · Quietdock · 1171.00
- Customer Segment Wholesale cash 3 · Nia Osei Quietdock · Quietdock · 1195.00
- Customer Segment Wholesale cash 4 · Sefu Boateng Quietdock · Quietdock · 1219.00

### Crew · Johannesburg

Table `b0815_crew`.

- **Badge** (`badge_code`, string)
- **Language** (`language_name`, string)
- **Shift** (`shift_name`, select)
- **Active** (`active_crew`, bool)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)

Sample rows already loaded:

- Customer Segment Wholesale crew 1 · Amara Osei Quietdock · Quietdock · 1158.00
- Customer Segment Wholesale crew 2 · Chika Boateng Quietdock · Quietdock · 1182.00
- Customer Segment Wholesale crew 3 · Kwame Osei Quietdock · Quietdock · 1206.00
- Customer Segment Wholesale crew 4 · Amina Boateng Quietdock · Quietdock · 1230.00

### Suppliers · Customer Segment Wholesale

Table `b0815_supply`.

- **Currency** (`currency_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Customer Segment Wholesale supply 1 · Jelani Osei Quietdock · Quietdock · 1169.00
- Customer Segment Wholesale supply 2 · Zuri Boateng Quietdock · Quietdock · 1193.00
- Customer Segment Wholesale supply 3 · Kofi Osei Quietdock · Quietdock · 1217.00
- Customer Segment Wholesale supply 4 · Ayo Boateng Quietdock · Quietdock · 1241.00

### Diary · Quietdock

Table `b0815_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Closed** (`closed_flag`, bool)
- **File reference** (`attachment_ref`, string)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Customer Segment Wholesale diary 1 · Imani Osei Quietdock · Quietdock · 1180.00
- Customer Segment Wholesale diary 2 · Thabo Boateng Quietdock · Quietdock · 1204.00
- Customer Segment Wholesale diary 3 · Nia Osei Quietdock · Quietdock · 1228.00
- Customer Segment Wholesale diary 4 · Sefu Boateng Quietdock · Quietdock · 1252.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Quietdock Owner | admin@example.com | password | Every book, settings, and users |
| Amara Osei Quietdock | manager@customer-segment-wholesale.test | password | Money, crew, and suppliers |
| Chika Boateng Quietdock | staff@customer-segment-wholesale.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Customer Segment Wholesale**. The first sample already there is “Customer Segment Wholesale record 1 · Amara Osei Quietdock · Quietdock”.
3. The lead checks **Money · Quietdock** and marks what was paid.
4. Crew changes go on **Crew · Johannesburg**. Supplier changes go on **Suppliers · Customer Segment Wholesale**.
5. The day closes with a line on **Diary · Quietdock**.
6. Settings is where the owner changes the logo, the South Africa tax, or the ZAR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Quietdock.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Quietdock uses it for the desk assistant: draft a reply, summarize **Diary · Quietdock**, or turn a wholesale note into a customer message in the language of South Africa.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Quietdock uses it when a ZAR document has to print in the script Johannesburg actually uses. An invoice prefix `QUIE-0815`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Customer Segment Wholesale stay readable in the local script. A post, a knowledge article, or a record title from **Customer Segment Wholesale** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Quietdock in Johannesburg
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this wholesale desk
- Print a Unicode PDF of a record in ZAR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for South Africa and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

