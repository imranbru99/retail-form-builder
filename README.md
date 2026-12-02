# Kindredworks

Retail Form Builder at Kindredworks is how a Nairobi shop opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Kindredworks](docs/screenshots/dashboard.svg)

Retail Form Builder is the retail desk Kindredworks runs in Nairobi, Kenya. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in KES. Tax is seeded as VAT at 16%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Kindredworks
- Admin at `/admin` with a dashboard that counts every book in KES
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `KIND-0076`
- Three roles: owner, lead, and floor
- Sample rows that name Kindredworks and are not the rows of another app
- Chat on the public site
- Kenya profile: KES, VAT 16%, timezone Africa/Nairobi, locale en_KE, address 176 Kenyatta Avenue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Kindredworks uses Retail Form Builder to keep the day's work in Nairobi: the main record, the people who pay, the money in KES, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `KIND-0076`

This copy is seeded for Kenya (KES, VAT 16%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Kindredworks only.

## Books

### Retail Form Builder

Table `b0076_record`.

- **Counter** (`counter_name`, string)
- **SKU** (`sku_code`, string)
- **Aisle** (`aisle_code`, string)
- **Reference** (`reference_code`, string)
- **Amount** (`money_amount`, decimal)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Retail Form Builder record 1 · Amara Mwangi · Kindredworks · 1484.00
- Retail Form Builder record 2 · Chika Okeke · Kindredworks · 1508.00
- Retail Form Builder record 3 · Kwame Mwangi · Kindredworks · 1532.00
- Retail Form Builder record 4 · Amina Okeke · Kindredworks · 1556.00

### Accounts · Retail Form Builder

Table `b0076_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Opted in** (`opted_in`, bool)
- **Shopper note** (`shopper_note`, text)
- **Opened** (`opened_on`, date)

Sample rows already loaded:

- Retail Form Builder party 1 · Jelani Mwangi · Kindredworks · 1495.00
- Retail Form Builder party 2 · Zuri Okeke · Kindredworks · 1519.00
- Retail Form Builder party 3 · Kofi Mwangi · Kindredworks · 1543.00
- Retail Form Builder party 4 · Ayo Okeke · Kindredworks · 1567.00

### Money · Kindredworks

Table `b0076_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Money state** (`money_state`, select)
- **Reference** (`reference_code`, string)
- **Late fee** (`late_fee`, decimal)

Sample rows already loaded:

- Retail Form Builder cash 1 · Imani Mwangi · Kindredworks · 1506.00
- Retail Form Builder cash 2 · Thabo Okeke · Kindredworks · 1530.00
- Retail Form Builder cash 3 · Nia Mwangi · Kindredworks · 1554.00
- Retail Form Builder cash 4 · Sefu Okeke · Kindredworks · 1578.00

### Crew · Nairobi

Table `b0076_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Station** (`station_name`, string)
- **Review** (`review_on`, date)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Retail Form Builder crew 1 · Amara Mwangi Kindredworks · Kindredworks · 1517.00
- Retail Form Builder crew 2 · Chika Okeke Kindredworks · Kindredworks · 1541.00
- Retail Form Builder crew 3 · Kwame Mwangi Kindredworks · Kindredworks · 1565.00
- Retail Form Builder crew 4 · Amina Okeke Kindredworks · Kindredworks · 1589.00

### Suppliers · Retail Form Builder

Table `b0076_supply`.

- **Supplier** (`supplier_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Preferred** (`preferred`, bool)
- **Supplier contact** (`contact_name`, string)
- **Quality ok** (`quality_ok`, bool)

Sample rows already loaded:

- Retail Form Builder supply 1 · Jelani Mwangi Kindredworks · Kindredworks · 1528.00
- Retail Form Builder supply 2 · Zuri Okeke Kindredworks · Kindredworks · 1552.00
- Retail Form Builder supply 3 · Kofi Mwangi Kindredworks · Kindredworks · 1576.00
- Retail Form Builder supply 4 · Ayo Okeke Kindredworks · Kindredworks · 1600.00

### Diary · Kindredworks

Table `b0076_diary`.

- **Entry** (`entry_title`, string)
- **Owner** (`owner_name`, string)
- **Follow up** (`follow_up_on`, date)
- **What happened** (`entry_body`, text)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)

Sample rows already loaded:

- Retail Form Builder diary 1 · Imani Mwangi Kindredworks · Kindredworks · 1539.00
- Retail Form Builder diary 2 · Thabo Okeke Kindredworks · Kindredworks · 1563.00
- Retail Form Builder diary 3 · Nia Mwangi Kindredworks · Kindredworks · 1587.00
- Retail Form Builder diary 4 · Sefu Okeke Kindredworks · Kindredworks · 1611.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Kindredworks Owner | admin@example.com | password | Every book, settings, and users |
| Amara Mwangi Kindredworks | manager@retail-form-builder.test | password | Money, crew, and suppliers |
| Chika Okeke Kindredworks | staff@retail-form-builder.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Retail Form Builder**. The first sample already there is “Retail Form Builder record 1 · Amara Mwangi · Kindredworks”.
3. The lead checks **Money · Kindredworks** and marks what was paid.
4. Crew changes go on **Crew · Nairobi**. Supplier changes go on **Suppliers · Retail Form Builder**.
5. The day closes with a line on **Diary · Kindredworks**.
6. Settings is where the owner changes the logo, the Kenya tax, or the KES label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Kindredworks.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Kindredworks uses it for the desk assistant: draft a reply, summarize **Diary · Kindredworks**, or turn a retail note into a customer message in the language of Kenya.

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

Kindredworks uses it when a KES document has to print in the script Nairobi actually uses. An invoice prefix `KIND-0076`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Retail Form Builder stay readable in the local script. A post, a knowledge article, or a record title from **Retail Form Builder** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Kindredworks in Nairobi
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in KES
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Kenya and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

