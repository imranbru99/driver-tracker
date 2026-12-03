# Cedarline

Open Cedarline when the fleet in Singapore needs Driver Tracker handled beside payroll, vendors, and the week's cash.

![Dashboard of Cedarline](docs/screenshots/dashboard.svg)

Driver Tracker is the transport desk Cedarline runs in Singapore, Singapore. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in SGD. Tax is seeded as GST at 9%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Cedarline
- Admin at `/admin` with a dashboard that counts every book in SGD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `CEDA-0453`
- Three roles: owner, lead, and floor
- Sample rows that name Cedarline and are not the rows of another app
- Chat on the public site
- Singapore profile: SGD, GST 9%, timezone Asia/Singapore, locale en_SG, address 553 Orchard Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Cedarline uses Driver Tracker to keep the day's work in Singapore: the main record, the people who pay, the money in SGD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `CEDA-0453`

This copy is seeded for Singapore (SGD, GST 9%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Cedarline only.

## Books

### Driver Tracker

Table `b0453_record`.

- **Unit** (`unit_code`, string)
- **Plate** (`plate_no`, string)
- **Delivered** (`delivered`, bool)
- **Run note** (`run_note`, text)
- **Opened** (`opened_on`, date)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Driver Tracker record 1 · Hana Park Cedarline · Cedarline · 3847.00
- Driver Tracker record 2 · Kenji Kim Cedarline · Cedarline · 3871.00
- Driver Tracker record 3 · Mei Park Cedarline · Cedarline · 3895.00
- Driver Tracker record 4 · Sora Kim Cedarline · Cedarline · 3919.00

### Accounts · Driver Tracker

Table `b0453_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Account note** (`account_note`, text)
- **External reference** (`external_ref`, string)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Driver Tracker party 1 · Minh Park Cedarline · Cedarline · 3858.00
- Driver Tracker party 2 · Aya Kim Cedarline · Cedarline · 3882.00
- Driver Tracker party 3 · Wei Park Cedarline · Cedarline · 3906.00
- Driver Tracker party 4 · Haruto Kim Cedarline · Cedarline · 3930.00

### Money · Cedarline

Table `b0453_cash`.

- **Currency** (`currency_code`, string)
- **Money note** (`money_note`, text)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Driver Tracker cash 1 · Linh Park Cedarline · Cedarline · 3869.00
- Driver Tracker cash 2 · Jiwoo Kim Cedarline · Cedarline · 3893.00
- Driver Tracker cash 3 · An Park Cedarline · Cedarline · 3917.00
- Driver Tracker cash 4 · Riku Kim Cedarline · Cedarline · 3941.00

### Crew · Singapore

Table `b0453_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Skill** (`skill_name`, string)

Sample rows already loaded:

- Driver Tracker crew 1 · Hana Park Cedarline · Cedarline · 3880.00
- Driver Tracker crew 2 · Kenji Kim Cedarline · Cedarline · 3904.00
- Driver Tracker crew 3 · Mei Park Cedarline · Cedarline · 3928.00
- Driver Tracker crew 4 · Sora Kim Cedarline · Cedarline · 3952.00

### Suppliers · Driver Tracker

Table `b0453_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Next delivery** (`next_delivery`, date)
- **Supply note** (`supply_note`, text)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Driver Tracker supply 1 · Minh Park Cedarline · Cedarline · 3891.00
- Driver Tracker supply 2 · Aya Kim Cedarline · Cedarline · 3915.00
- Driver Tracker supply 3 · Wei Park Cedarline · Cedarline · 3939.00
- Driver Tracker supply 4 · Haruto Kim Cedarline · Cedarline · 3963.00

### Diary · Cedarline

Table `b0453_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)

Sample rows already loaded:

- Driver Tracker diary 1 · Linh Park Cedarline · Cedarline · 3902.00
- Driver Tracker diary 2 · Jiwoo Kim Cedarline · Cedarline · 3926.00
- Driver Tracker diary 3 · An Park Cedarline · Cedarline · 3950.00
- Driver Tracker diary 4 · Riku Kim Cedarline · Cedarline · 3974.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Cedarline Owner | admin@example.com | password | Every book, settings, and users |
| Hana Park Cedarline | manager@driver-tracker.test | password | Money, crew, and suppliers |
| Kenji Kim Cedarline | staff@driver-tracker.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Driver Tracker**. The first sample already there is “Driver Tracker record 1 · Hana Park Cedarline · Cedarline”.
3. The lead checks **Money · Cedarline** and marks what was paid.
4. Crew changes go on **Crew · Singapore**. Supplier changes go on **Suppliers · Driver Tracker**.
5. The day closes with a line on **Diary · Cedarline**.
6. Settings is where the owner changes the logo, the Singapore tax, or the SGD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Cedarline.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Cedarline uses it for the desk assistant: draft a reply, summarize **Diary · Cedarline**, or turn a transport note into a customer message in the language of Singapore.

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

Cedarline uses it when a SGD document has to print in the script Singapore actually uses. An invoice prefix `CEDA-0453`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Driver Tracker stay readable in the local script. A post, a knowledge article, or a record title from **Driver Tracker** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Cedarline in Singapore
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this transport desk
- Print a Unicode PDF of a record in SGD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Singapore and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

