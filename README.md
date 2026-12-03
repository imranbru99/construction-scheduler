# Kindredforge

In Bangkok, Kindredforge runs Construction Scheduler as the daily book of the site, from the first quote to the paid invoice.

![Dashboard of Kindredforge](docs/screenshots/dashboard.svg)

Construction Scheduler is the construction desk Kindredforge runs in Bangkok, Thailand. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in THB. Tax is seeded as VAT at 7%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Kindredforge
- Admin at `/admin` with a dashboard that counts every book in THB
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `KIND-0226`
- Three roles: owner, lead, and floor
- Sample rows that name Kindredforge and are not the rows of another app
- Chat on the public site
- Thailand profile: THB, VAT 7%, timezone Asia/Bangkok, locale th_TH, address 326 Sukhumvit
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Kindredforge uses Construction Scheduler to keep the day's work in Bangkok: the main record, the people who pay, the money in THB, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `KIND-0226`

This copy is seeded for Thailand (THB, VAT 7%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Kindredforge only.

## Books

### Construction Scheduler

Table `b0226_record`.

- **Job code** (`job_code`, string)
- **Site** (`site_name`, string)
- **Percent done** (`percent_done`, int)
- **Priority** (`priority_band`, select)
- **Window start** (`window_start`, datetime)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Construction Scheduler record 1 · Hana Suzuki Kindredforge · Kindredforge · 4334.00
- Construction Scheduler record 2 · Kenji Sato Kindredforge · Kindredforge · 4358.00
- Construction Scheduler record 3 · Mei Suzuki Kindredforge · Kindredforge · 4382.00
- Construction Scheduler record 4 · Sora Sato Kindredforge · Kindredforge · 4406.00

### Accounts · Construction Scheduler

Table `b0226_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Channel** (`channel_name`, string)
- **Condition** (`condition_note`, text)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Construction Scheduler party 1 · Minh Suzuki Kindredforge · Kindredforge · 4345.00
- Construction Scheduler party 2 · Aya Sato Kindredforge · Kindredforge · 4369.00
- Construction Scheduler party 3 · Wei Suzuki Kindredforge · Kindredforge · 4393.00
- Construction Scheduler party 4 · Haruto Sato Kindredforge · Kindredforge · 4417.00

### Money · Kindredforge

Table `b0226_cash`.

- **Payer** (`payer_name`, string)
- **Due** (`due_on`, date)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)
- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)

Sample rows already loaded:

- Construction Scheduler cash 1 · Linh Suzuki Kindredforge · Kindredforge · 4356.00
- Construction Scheduler cash 2 · Jiwoo Sato Kindredforge · Kindredforge · 4380.00
- Construction Scheduler cash 3 · An Suzuki Kindredforge · Kindredforge · 4404.00
- Construction Scheduler cash 4 · Riku Sato Kindredforge · Kindredforge · 4428.00

### Crew · Bangkok

Table `b0226_crew`.

- **Role title** (`role_title`, string)
- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Construction Scheduler crew 1 · Hana Suzuki Kindredforge · Kindredforge · 4367.00
- Construction Scheduler crew 2 · Kenji Sato Kindredforge · Kindredforge · 4391.00
- Construction Scheduler crew 3 · Mei Suzuki Kindredforge · Kindredforge · 4415.00
- Construction Scheduler crew 4 · Sora Sato Kindredforge · Kindredforge · 4439.00

### Suppliers · Construction Scheduler

Table `b0226_supply`.

- **Item** (`item_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Contract until** (`contract_until`, date)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Construction Scheduler supply 1 · Minh Suzuki Kindredforge · Kindredforge · 4378.00
- Construction Scheduler supply 2 · Aya Sato Kindredforge · Kindredforge · 4402.00
- Construction Scheduler supply 3 · Wei Suzuki Kindredforge · Kindredforge · 4426.00
- Construction Scheduler supply 4 · Haruto Sato Kindredforge · Kindredforge · 4450.00

### Diary · Kindredforge

Table `b0226_diary`.

- **Location** (`location_name`, string)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Next step** (`next_step`, string)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Construction Scheduler diary 1 · Linh Suzuki Kindredforge · Kindredforge · 4389.00
- Construction Scheduler diary 2 · Jiwoo Sato Kindredforge · Kindredforge · 4413.00
- Construction Scheduler diary 3 · An Suzuki Kindredforge · Kindredforge · 4437.00
- Construction Scheduler diary 4 · Riku Sato Kindredforge · Kindredforge · 4461.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Kindredforge Owner | admin@example.com | password | Every book, settings, and users |
| Hana Suzuki Kindredforge | manager@construction-scheduler.test | password | Money, crew, and suppliers |
| Kenji Sato Kindredforge | staff@construction-scheduler.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Construction Scheduler**. The first sample already there is “Construction Scheduler record 1 · Hana Suzuki Kindredforge · Kindredforge”.
3. The lead checks **Money · Kindredforge** and marks what was paid.
4. Crew changes go on **Crew · Bangkok**. Supplier changes go on **Suppliers · Construction Scheduler**.
5. The day closes with a line on **Diary · Kindredforge**.
6. Settings is where the owner changes the logo, the Thailand tax, or the THB label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Kindredforge.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Kindredforge uses it for the desk assistant: draft a reply, summarize **Diary · Kindredforge**, or turn a construction note into a customer message in the language of Thailand.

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

Kindredforge uses it when a THB document has to print in the script Bangkok actually uses. An invoice prefix `KIND-0226`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Construction Scheduler stay readable in the local script. A post, a knowledge article, or a record title from **Construction Scheduler** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Kindredforge in Bangkok
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this construction desk
- Print a Unicode PDF of a record in THB
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Thailand and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

