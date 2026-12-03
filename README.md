# Orchardpost

Open Orchardpost when the farm in Osaka needs Farm Forecasting handled beside payroll, vendors, and the week's cash.

![Dashboard of Orchardpost](docs/screenshots/dashboard.svg)

Farm Forecasting is the agriculture desk Orchardpost runs in Osaka, Japan. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in JPY. Tax is seeded as Consumption tax at 10%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Orchardpost
- Admin at `/admin` with a dashboard that counts every book in JPY
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `ORCH-0541`
- Three roles: owner, lead, and floor
- Sample rows that name Orchardpost and are not the rows of another app
- Chat on the public site
- Japan profile: JPY, Consumption tax 10%, timezone Asia/Tokyo, locale ja_JP, address 641 Midosuji
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Orchardpost uses Farm Forecasting to keep the day's work in Osaka: the main record, the people who pay, the money in JPY, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, Consumption tax, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `ORCH-0541`

This copy is seeded for Japan (JPY, Consumption tax 10%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Orchardpost only.

## Books

### Farm Forecasting

Table `b0541_record`.

- **Field** (`field_code`, string)
- **Crop or herd** (`crop_name`, string)
- **Field note** (`field_note`, text)
- **Owner** (`owner_name`, string)
- **Priority** (`priority_band`, select)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Farm Forecasting record 1 · Hana Sato Orchardpost · Orchardpost · 719.00
- Farm Forecasting record 2 · Kenji Suzuki Orchardpost · Orchardpost · 743.00
- Farm Forecasting record 3 · Mei Sato Orchardpost · Orchardpost · 767.00
- Farm Forecasting record 4 · Sora Suzuki Orchardpost · Orchardpost · 791.00

### Accounts · Farm Forecasting

Table `b0541_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Account note** (`account_note`, text)
- **Opened** (`opened_on`, date)
- **Priority** (`priority_band`, select)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Farm Forecasting party 1 · Minh Sato Orchardpost · Orchardpost · 730.00
- Farm Forecasting party 2 · Aya Suzuki Orchardpost · Orchardpost · 754.00
- Farm Forecasting party 3 · Wei Sato Orchardpost · Orchardpost · 778.00
- Farm Forecasting party 4 · Haruto Suzuki Orchardpost · Orchardpost · 802.00

### Money · Orchardpost

Table `b0541_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Method** (`method_name`, select)
- **Reference** (`reference_code`, string)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Farm Forecasting cash 1 · Linh Sato Orchardpost · Orchardpost · 741.00
- Farm Forecasting cash 2 · Jiwoo Suzuki Orchardpost · Orchardpost · 765.00
- Farm Forecasting cash 3 · An Sato Orchardpost · Orchardpost · 789.00
- Farm Forecasting cash 4 · Riku Suzuki Orchardpost · Orchardpost · 813.00

### Crew · Osaka

Table `b0541_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Hours this week** (`hours_week`, int)
- **Skill** (`skill_name`, string)
- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Farm Forecasting crew 1 · Hana Sato Orchardpost · Orchardpost · 752.00
- Farm Forecasting crew 2 · Kenji Suzuki Orchardpost · Orchardpost · 776.00
- Farm Forecasting crew 3 · Mei Sato Orchardpost · Orchardpost · 800.00
- Farm Forecasting crew 4 · Sora Suzuki Orchardpost · Orchardpost · 824.00

### Suppliers · Farm Forecasting

Table `b0541_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Minimum order** (`min_order`, int)
- **Quality ok** (`quality_ok`, bool)
- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Farm Forecasting supply 1 · Minh Sato Orchardpost · Orchardpost · 763.00
- Farm Forecasting supply 2 · Aya Suzuki Orchardpost · Orchardpost · 787.00
- Farm Forecasting supply 3 · Wei Sato Orchardpost · Orchardpost · 811.00
- Farm Forecasting supply 4 · Haruto Suzuki Orchardpost · Orchardpost · 835.00

### Diary · Orchardpost

Table `b0541_diary`.

- **Entry** (`entry_title`, string)
- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **Cost impact** (`cost_impact`, decimal)

Sample rows already loaded:

- Farm Forecasting diary 1 · Linh Sato Orchardpost · Orchardpost · 774.00
- Farm Forecasting diary 2 · Jiwoo Suzuki Orchardpost · Orchardpost · 798.00
- Farm Forecasting diary 3 · An Sato Orchardpost · Orchardpost · 822.00
- Farm Forecasting diary 4 · Riku Suzuki Orchardpost · Orchardpost · 846.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Orchardpost Owner | admin@example.com | password | Every book, settings, and users |
| Hana Sato Orchardpost | manager@farm-forecasting.test | password | Money, crew, and suppliers |
| Kenji Suzuki Orchardpost | staff@farm-forecasting.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Farm Forecasting**. The first sample already there is “Farm Forecasting record 1 · Hana Sato Orchardpost · Orchardpost”.
3. The lead checks **Money · Orchardpost** and marks what was paid.
4. Crew changes go on **Crew · Osaka**. Supplier changes go on **Suppliers · Farm Forecasting**.
5. The day closes with a line on **Diary · Orchardpost**.
6. Settings is where the owner changes the logo, the Japan tax, or the JPY label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Orchardpost.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Orchardpost uses it for the desk assistant: draft a reply, summarize **Diary · Orchardpost**, or turn a agriculture note into a customer message in the language of Japan.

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

Orchardpost uses it when a JPY document has to print in the script Osaka actually uses. An invoice prefix `ORCH-0541`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Farm Forecasting stay readable in the local script. A post, a knowledge article, or a record title from **Farm Forecasting** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Orchardpost in Osaka
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this agriculture desk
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

