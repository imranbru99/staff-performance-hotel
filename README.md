# Kindredmill

For hospitality in Istanbul, Kindredmill uses Staff Performance Hotel instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Kindredmill](docs/screenshots/dashboard.svg)

Staff Performance Hotel is the hospitality desk Kindredmill runs in Istanbul, Turkey. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in TRY. Tax is seeded as KDV at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Kindredmill
- Admin at `/admin` with a dashboard that counts every book in TRY
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `KIND-0576`
- Three roles: owner, lead, and floor
- Sample rows that name Kindredmill and are not the rows of another app
- Chat on the public site
- Turkey profile: TRY, KDV 20%, timezone Europe/Istanbul, locale tr_TR, address 676 Istiklal Caddesi
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Kindredmill uses Staff Performance Hotel to keep the day's work in Istanbul: the main record, the people who pay, the money in TRY, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, KDV, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `KIND-0576`

This copy is seeded for Turkey (TRY, KDV 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Kindredmill only.

## Books

### Staff Performance Hotel

Table `b0576_record`.

- **Folio** (`folio_no`, string)
- **Room** (`room_code`, string)
- **Checked in** (`checked_in`, bool)
- **Priority** (`priority_band`, select)
- **Condition** (`condition_note`, text)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Staff Performance Hotel record 1 · Omar Qureshi Kindredmill · Kindredmill · 1384.00
- Staff Performance Hotel record 2 · Layla Haddad Kindredmill · Kindredmill · 1408.00
- Staff Performance Hotel record 3 · Hassan Qureshi Kindredmill · Kindredmill · 1432.00
- Staff Performance Hotel record 4 · Yara Haddad Kindredmill · Kindredmill · 1456.00

### Accounts · Staff Performance Hotel

Table `b0576_party`.

- **Guest** (`guest_name`, string)
- **Folio** (`folio_no`, string)
- **Nights** (`nights`, int)
- **Priority** (`priority_band`, select)
- **Handler** (`handler_name`, string)
- **Window start** (`window_start`, datetime)

Sample rows already loaded:

- Staff Performance Hotel party 1 · Karim Qureshi Kindredmill · Kindredmill · 1395.00
- Staff Performance Hotel party 2 · Hiba Haddad Kindredmill · Kindredmill · 1419.00
- Staff Performance Hotel party 3 · Samir Qureshi Kindredmill · Kindredmill · 1443.00
- Staff Performance Hotel party 4 · Dina Haddad Kindredmill · Kindredmill · 1467.00

### Money · Kindredmill

Table `b0576_cash`.

- **Money record** (`money_title`, string)
- **Due** (`due_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Money state** (`money_state`, select)
- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)

Sample rows already loaded:

- Staff Performance Hotel cash 1 · Rashid Qureshi Kindredmill · Kindredmill · 1406.00
- Staff Performance Hotel cash 2 · Salma Haddad Kindredmill · Kindredmill · 1430.00
- Staff Performance Hotel cash 3 · Farid Qureshi Kindredmill · Kindredmill · 1454.00
- Staff Performance Hotel cash 4 · Amira Haddad Kindredmill · Kindredmill · 1478.00

### Crew · Istanbul

Table `b0576_crew`.

- **Person** (`crew_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Station** (`station_name`, string)
- **Review** (`review_on`, date)
- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Staff Performance Hotel crew 1 · Omar Qureshi Kindredmill · Kindredmill · 1417.00
- Staff Performance Hotel crew 2 · Layla Haddad Kindredmill · Kindredmill · 1441.00
- Staff Performance Hotel crew 3 · Hassan Qureshi Kindredmill · Kindredmill · 1465.00
- Staff Performance Hotel crew 4 · Yara Haddad Kindredmill · Kindredmill · 1489.00

### Suppliers · Staff Performance Hotel

Table `b0576_supply`.

- **Supplier** (`supplier_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Supplier contact** (`contact_name`, string)
- **Ships from** (`warehouse_name`, string)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Staff Performance Hotel supply 1 · Karim Qureshi Kindredmill · Kindredmill · 1428.00
- Staff Performance Hotel supply 2 · Hiba Haddad Kindredmill · Kindredmill · 1452.00
- Staff Performance Hotel supply 3 · Samir Qureshi Kindredmill · Kindredmill · 1476.00
- Staff Performance Hotel supply 4 · Dina Haddad Kindredmill · Kindredmill · 1500.00

### Diary · Kindredmill

Table `b0576_diary`.

- **Entry** (`entry_title`, string)
- **Location** (`location_name`, string)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)

Sample rows already loaded:

- Staff Performance Hotel diary 1 · Rashid Qureshi Kindredmill · Kindredmill · 1439.00
- Staff Performance Hotel diary 2 · Salma Haddad Kindredmill · Kindredmill · 1463.00
- Staff Performance Hotel diary 3 · Farid Qureshi Kindredmill · Kindredmill · 1487.00
- Staff Performance Hotel diary 4 · Amira Haddad Kindredmill · Kindredmill · 1511.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Kindredmill Owner | admin@example.com | password | Every book, settings, and users |
| Omar Qureshi Kindredmill | manager@staff-performance-hotel.test | password | Money, crew, and suppliers |
| Layla Haddad Kindredmill | staff@staff-performance-hotel.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Staff Performance Hotel**. The first sample already there is “Staff Performance Hotel record 1 · Omar Qureshi Kindredmill · Kindredmill”.
3. The lead checks **Money · Kindredmill** and marks what was paid.
4. Crew changes go on **Crew · Istanbul**. Supplier changes go on **Suppliers · Staff Performance Hotel**.
5. The day closes with a line on **Diary · Kindredmill**.
6. Settings is where the owner changes the logo, the Turkey tax, or the TRY label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Kindredmill.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Kindredmill uses it for the desk assistant: draft a reply, summarize **Diary · Kindredmill**, or turn a hospitality note into a customer message in the language of Turkey.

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

Kindredmill uses it when a TRY document has to print in the script Istanbul actually uses. An invoice prefix `KIND-0576`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Staff Performance Hotel stay readable in the local script. A post, a knowledge article, or a record title from **Staff Performance Hotel** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Kindredmill in Istanbul
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this hospitality desk
- Print a Unicode PDF of a record in TRY
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Turkey and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

