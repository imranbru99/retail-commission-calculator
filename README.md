# Ivorylane

Ivorylane keeps Retail Commission Calculator on one screen so a retail team in Osaka can see jobs, stock, and cash together.

![Dashboard of Ivorylane](docs/screenshots/dashboard.svg)

Retail Commission Calculator is the retail desk Ivorylane runs in Osaka, Japan. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in JPY. Tax is seeded as Consumption tax at 10%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Ivorylane
- Admin at `/admin` with a dashboard that counts every book in JPY
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `IVOR-0035`
- Three roles: owner, lead, and floor
- Sample rows that name Ivorylane and are not the rows of another app
- Chat on the public site
- Japan profile: JPY, Consumption tax 10%, timezone Asia/Tokyo, locale ja_JP, address 135 Midosuji
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Ivorylane uses Retail Commission Calculator to keep the day's work in Osaka: the main record, the people who pay, the money in JPY, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, Consumption tax, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `IVOR-0035`

This copy is seeded for Japan (JPY, Consumption tax 10%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Ivorylane only.

## Books

### Retail Commission Calculator

Table `b0035_record`.

- **Counter** (`counter_name`, string)
- **SKU** (`sku_code`, string)
- **Aisle** (`aisle_code`, string)
- **Sold on** (`sold_on`, date)
- **Reference** (`reference_code`, string)
- **Handler** (`handler_name`, string)

Sample rows already loaded:

- Retail Commission Calculator record 1 · Hana Tan · Ivorylane · 705.00
- Retail Commission Calculator record 2 · Kenji Pham · Ivorylane · 729.00
- Retail Commission Calculator record 3 · Mei Tan · Ivorylane · 753.00
- Retail Commission Calculator record 4 · Sora Pham · Ivorylane · 777.00

### Accounts · Retail Commission Calculator

Table `b0035_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Preferred aisle** (`preferred_aisle`, string)
- **Customer since** (`since_on`, date)
- **Account note** (`account_note`, text)

Sample rows already loaded:

- Retail Commission Calculator party 1 · Minh Tan · Ivorylane · 716.00
- Retail Commission Calculator party 2 · Aya Pham · Ivorylane · 740.00
- Retail Commission Calculator party 3 · Wei Tan · Ivorylane · 764.00
- Retail Commission Calculator party 4 · Haruto Pham · Ivorylane · 788.00

### Money · Ivorylane

Table `b0035_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Paid** (`paid_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Retail Commission Calculator cash 1 · Linh Tan · Ivorylane · 727.00
- Retail Commission Calculator cash 2 · Jiwoo Pham · Ivorylane · 751.00
- Retail Commission Calculator cash 3 · An Tan · Ivorylane · 775.00
- Retail Commission Calculator cash 4 · Riku Pham · Ivorylane · 799.00

### Crew · Osaka

Table `b0035_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)
- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Retail Commission Calculator crew 1 · Hana Tan Ivorylane · Ivorylane · 738.00
- Retail Commission Calculator crew 2 · Kenji Pham Ivorylane · Ivorylane · 762.00
- Retail Commission Calculator crew 3 · Mei Tan Ivorylane · Ivorylane · 786.00
- Retail Commission Calculator crew 4 · Sora Pham Ivorylane · Ivorylane · 810.00

### Suppliers · Retail Commission Calculator

Table `b0035_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Minimum order** (`min_order`, int)

Sample rows already loaded:

- Retail Commission Calculator supply 1 · Minh Tan Ivorylane · Ivorylane · 749.00
- Retail Commission Calculator supply 2 · Aya Pham Ivorylane · Ivorylane · 773.00
- Retail Commission Calculator supply 3 · Wei Tan Ivorylane · Ivorylane · 797.00
- Retail Commission Calculator supply 4 · Haruto Pham Ivorylane · Ivorylane · 821.00

### Diary · Ivorylane

Table `b0035_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **What happened** (`entry_body`, text)
- **Minutes** (`minutes_spent`, int)

Sample rows already loaded:

- Retail Commission Calculator diary 1 · Linh Tan Ivorylane · Ivorylane · 760.00
- Retail Commission Calculator diary 2 · Jiwoo Pham Ivorylane · Ivorylane · 784.00
- Retail Commission Calculator diary 3 · An Tan Ivorylane · Ivorylane · 808.00
- Retail Commission Calculator diary 4 · Riku Pham Ivorylane · Ivorylane · 832.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Ivorylane Owner | admin@example.com | password | Every book, settings, and users |
| Hana Tan Ivorylane | manager@retail-commission-calculator.test | password | Money, crew, and suppliers |
| Kenji Pham Ivorylane | staff@retail-commission-calculator.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Retail Commission Calculator**. The first sample already there is “Retail Commission Calculator record 1 · Hana Tan · Ivorylane”.
3. The lead checks **Money · Ivorylane** and marks what was paid.
4. Crew changes go on **Crew · Osaka**. Supplier changes go on **Suppliers · Retail Commission Calculator**.
5. The day closes with a line on **Diary · Ivorylane**.
6. Settings is where the owner changes the logo, the Japan tax, or the JPY label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Ivorylane.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Ivorylane uses it for the desk assistant: draft a reply, summarize **Diary · Ivorylane**, or turn a retail note into a customer message in the language of Japan.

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

Ivorylane uses it when a JPY document has to print in the script Osaka actually uses. An invoice prefix `IVOR-0035`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Retail Commission Calculator stay readable in the local script. A post, a knowledge article, or a record title from **Retail Commission Calculator** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Ivorylane in Osaka
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in JPY
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Japan and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

