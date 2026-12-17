# Wandie CMS — API Guide (v1)

There are two APIs:

| API | Host | Who | Section |
|---|---|---|---|
| **Site API** `/api/v1` | each site's own host | site users and apps (website front-ends, mobile apps, integrations) | §1–§3 |
| **Platform API** `/api/platform/v1` | the central domain only | platform admins and their tools | §4 |

Every endpoint is in the **Postman collection** `documentation/postman/wandie-cms.postman_collection.json` (see §6).

The site API is **per tenant**: every call goes to the tenant's own host, and the tenant is identified from that host, the same way as for the website.

```
https://acme.wandiecms.com/api/v1/...
https://www.acme.com/api/v1/...        (custom domain)
```

Calls to a central domain, or to an unknown host, return **404**. Calls to a suspended tenant return **403**.

---

## 1. Authentication (Sanctum personal access tokens)

### Get a token
```http
POST /api/v1/auth/token
Content-Type: application/json
Accept: application/json

{ "email": "admin@acme.com", "password": "secret", "device_name": "mobile-app",
  "abilities": ["blogs:write", "settings:read"], "expires_in_days": 90 }
```
`abilities` and `expires_in_days` are optional. Without `abilities` the token gets `*` (everything the user's permissions allow).
`201 Created`
```json
{
  "success": true,
  "status_code": 201,
  "message": "Token created.",
  "data": {
    "token": "3|wcms_Qm9…",
    "token_type": "Bearer",
    "user": { "id": 1, "first_name": "Site", "last_name": "Administrator", "email": "admin@acme.com", "username": "admin", "roles": ["Super Admin"], "created_at": "…" }
  }
}
```
Wrong credentials return `422`, with `errors.email`. The endpoint is throttled to 10 requests per minute.

Tokens start with `wcms_` after the id (older tokens without it keep working), so a leaked token is easy to spot and secret scanners can look for it. Super Admins can also create and revoke tokens in the admin under **Super Admin → API Access & Tokens**. Tokens with an expiry date are flagged there in their last 7 days, and the site's Super Admins are emailed once; tokens are deleted 30 days after they expire. Deleting a user revokes their tokens.

Responses to requests that carry a token are sent with `Cache-Control: no-store, private`: never cache them in a shared cache or CDN.

### Token abilities
A token never allows more than the user's permissions; abilities narrow it further.

| Ability | Allows |
|---|---|
| `*` | everything the user's permissions allow (default) |
| `content:read` / `content:write` | all website content. Read = drafts, inactive and trashed records (`?status=`) |
| `{module}:read` / `{module}:write` | one content or back-office module, e.g. `blogs:write`, `products:read` |
| `admin:read` / `admin:write` | the whole back office (`/api/v1/admin`) |
| `settings:read` / `settings:write` | website settings, contact information, footer, background, mission & vision |
| `reports:read` | stock reports and the projects analytics dashboard |

An unknown ability is refused with 422.

### Use it
```http
GET /api/v1/me
Authorization: Bearer 3|Qm9…
Accept: application/json
```

### Revoke it
`DELETE /api/v1/auth/token` (with the bearer token) revokes the current token. `GET /api/v1/auth/tokens` lists the user's tokens (never the secret part) and `DELETE /api/v1/auth/tokens/{id}` revokes one, e.g. for a lost device. Resetting a user's password from the platform revokes all of that user's tokens.

**Isolation:** tokens are stored in the tenant's own `personal_access_tokens` table, so a token issued by `acme` returns `401` on every other tenant.

## 2. Endpoints

### Account
| Method | Path | Auth | Description |
|---|---|---|---|
| POST | `/api/v1/auth/token` | — | Issue a token |
| DELETE | `/api/v1/auth/token` | Bearer | Revoke the current token |
| GET | `/api/v1/me` | Bearer | The authenticated user and this token's abilities |
| GET | `/api/v1/auth/tokens` | Bearer | The user's tokens |
| DELETE | `/api/v1/auth/tokens/{id}` | Bearer | Revoke one of them |

### Site and pages
| Method | Path | Description |
|---|---|---|
| GET | `/api/v1/site` | Name, profile, SEO defaults, branding, contact details, social links, footer |
| GET | `/api/v1/modules` | The content modules switched on for this site, with their filters |
| GET | `/api/v1/pages` | Website pages that are switched on |
| GET | `/api/v1/pages/{page}` | A page's hero section and calls to action |
| GET | `/api/v1/about` | Background, mission & vision, current goal, core values |
| GET | `/api/v1/geography/{type}` | Shared geography lookups (read-only): `countries`, `districts`, `counties`, `sub_counties`, `parishes`, `villages`. `?search=`, `?parent=<id>`, `?per_page` ≤ 500 |
| GET | `/api/v1/geography/{type}/{id}` | One row |

### Content modules
Each module has the same endpoints:

| Method | Path | Auth |
|---|---|---|
| GET | `/api/v1/{module}` | — (list: `?page`, `?per_page` ≤ 100, `?search`, `?filter[x]=`, `?sort=col` / `-col`, `?status=`) |
| GET | `/api/v1/{module}/{slug-or-id}` | — (`?status=`) |
| POST | `/api/v1/{module}` | Bearer + ability `{module}:write` (or `content:write`) + permission `{perm}-create` |
| PUT/PATCH | `/api/v1/{module}/{id}` | same, `{perm}-edit`. Fields you leave out keep their value |
| DELETE | `/api/v1/{module}/{id}` | same, `{perm}-delete`. Moves the record to the trash |
| PATCH | `/api/v1/{module}/{id}/toggle` | same, `{perm}-edit`. Switches `is_active` on/off |
| PATCH | `/api/v1/{module}/{id}/restore` | same, `{perm}-restore`. Takes a record out of the trash |
| DELETE | `/api/v1/{module}/{id}/force-delete` | same, `{perm}-force-delete`. Deletes a **trashed** record and its files for good; 409 while other records use it |
| POST | `/api/v1/{module}/{id}/duplicate` | same, `{perm}-create`. Copies the record as the admin list's copy button does (new title, slug and files; the copy starts switched off). 201 with the copy |

Visitors only see active records (plus each module's own rule, e.g. published blogs, running sliders). A switched-off module returns 404; a plan without API writes returns 403.

**Editors (headless admin):** `?status=` on the list and show endpoints returns what visitors cannot see:

| `status` | Returns |
|---|---|
| `public` (default) | what visitors see. No token needed |
| `all` | every record not in the trash, drafts and inactive included |
| `inactive` | switched-off records only |
| `trashed` | the trash |

Anything but `public` needs a bearer token with `{module}:read`, `content:read` (or a write ability) and the permission `{perm}-list`; without a token it returns 401. An unknown status returns 422.

| Section | Modules (`{module}`) | Filters |
|---|---|---|
| Pages | `page-heroes` (read-only here, key = page; edit them under `/api/v1/admin/page-heroes`), `call-to-actions` | `page` |
| About | `goals`, `core-values`, `objectives`, `milestones`, `impact-statistics`, `how-we-work`, `departments` | — |
| Services | `services`, `service-categories` | `category`, `featured` |
| Programs | `programs`, `program-categories` | `category` |
| Projects | `projects`, `project-categories` | `category`, `progress`, `featured` |
| Blog | `blogs`, `blog-categories`, `blog-sub-categories` | `category`, `sub_category`, `featured` |
| Team | `team-members`, `team-member-categories` | `category`, `department`, `leadership` |
| Events | `events`, `event-categories` | `category`, `when` (`upcoming` / `past`) |
| Gallery | `gallery` (photos), `gallery-albums` | `album` |
| Videos | `videos`, `video-categories` | `category`, `featured` |
| Resources | `resources`, `resource-categories` | `category` |
| Testimonials | `testimonials` | `featured` |
| Partners | `partners`, `partner-categories` | `category`, `type` |
| FAQs | `faqs`, `faq-categories` | `category` |
| Sliders / Banners | `sliders`, `slider-placements`, `banners`, `banner-placements` | `placement` |
| Engagement | `announcements` | `pinned` |
| Contact / Config | `areas-of-operation`, `social-links` | — |

Files are sent as `multipart/form-data` fields with the same names as in the admin (`image`, `photo`, `featured_image`, ...).

`GET /api/v1/resources/{slug|id}/download` answers a resource's file and adds one to its `download_count`. Link to it instead of `file`, which is not counted. `?sort=-download_count` lists the most downloaded first.

### Contact feedback (public, rate limited)
| Method | Path | Description |
|---|---|---|
| GET | `/api/v1/contact-feedback/subjects` | Allowed subjects |
| POST | `/api/v1/contact-feedback` | `name`, `phone`, `email?`, `subject`, `message` |

### Volunteering (public, rate limited)
| Method | Path | Description |
|---|---|---|
| POST | `/api/v1/volunteering/applications` | `full_name`, `email`, `phone`, ... `cv_file?` (multipart) |

### Shop (public, rate limited)
| Method | Path | Description |
|---|---|---|
| GET | `/api/v1/shop/products` | Products to sell. `?page`, `?per_page` ≤ 100, `?search`, `?sort=name\|-name\|price\|-price\|newest`, `?filter[category]=<slug>`, `filter[brand]=<id>`, `filter[min_price]`, `filter[max_price]`, `filter[on_sale]=1`, `filter[in_stock]=1` |
| GET | `/api/v1/shop/products/{id}` | One product (`p12`) with its gallery and up to four `related` products |
| GET | `/api/v1/shop/categories` · `/shop/brands` | Those that have products to sell, with how many |
| GET | `/api/v1/shop/catalog` | Everything in one call: categories, products, "popular" row, payment methods |
| POST | `/api/v1/shop/cart` | New cart, with `items[{id: "p12", qty}]?`. Answers its `key`, which the front-end keeps. All cart calls answer the whole cart with today's prices |
| GET · DELETE | `/api/v1/shop/cart/{key}` | See / empty the cart. 404 once it was ordered or untouched for 30 days |
| POST | `/api/v1/shop/cart/{key}/items` | `id`, `qty`: adds to the quantity in the cart |
| PATCH · DELETE | `/api/v1/shop/cart/{key}/items/{id}` | `qty`: sets the quantity / takes the product out |
| GET | `/api/v1/shop/checkout` | Delivery and payment methods for the checkout page, and whether ordering is `open` |
| POST | `/api/v1/shop/orders` | `customer{...}`, `delivery`, `payment`, `cart` (its key) or `items[{id: "p12", qty}]`, `return_url?`. Prices come from the database. Answers `order`, `access_key` and, for online methods, `payment_url` (the provider's page: send the customer there). The cart is deleted once ordered, and kept when placing fails. 409 when the same cart is already being ordered |
| POST | `/api/v1/shop/orders/track` | `number`, `email`: the order and its `access_key`, for a customer who lost it |
| POST | `/api/v1/shop/orders/{number}/cancel` | Body `key`. Only while the order is pending, unpaid and no online payment is open; 409 otherwise |
| GET | `/api/v1/shop/orders/{number}?key=` | The order and its payment status. 404 unless `key` is the order's `access_key` |
| POST | `/api/v1/shop/orders/{number}/pay` | Body `key`. Starts the online payment again and returns `payment_url`. 422 not an online order, 409 already paid, 410 cancelled or online payment off, 502 provider error |
| POST | `/api/v1/shop/quotations` | `customer{name, phone, type, notes, ...}` |

`return_url` must be on the site's `frontend_url` or one of its domains. After paying, the customer comes back to `return_url?order=<number>&payment=paid|pending|failed`; without it they land on the site's thank-you page.

### Back office (`/api/v1/admin/...`, token always required)
Every back-office module has the same endpoints:

| Method | Path | Permission |
|---|---|---|
| GET | `/api/v1/admin/{module}` | `{perm}-list` (list: `?page`, `?per_page`, `?search`, `?filter[x]=`, `?sort`) |
| GET | `/api/v1/admin/{module}/{id}` | `{perm}-show` |
| POST | `/api/v1/admin/{module}` | `{perm}-create` |
| PUT/PATCH | `/api/v1/admin/{module}/{id}` | `{perm}-edit` (fields you leave out keep their value) |
| DELETE | `/api/v1/admin/{module}/{id}` | `{perm}-delete` |
| GET | `/api/v1/admin/{module}?status=trashed` | the admin screen's trash permission (modules with a trash) |
| PATCH | `/api/v1/admin/{module}/{id}/restore` | the restore permission |
| DELETE | `/api/v1/admin/{module}/{id}/force-delete` | the force-delete permission. Only trashed records; 409 while other records use it |
| POST | `/api/v1/admin/{module}/{id}/duplicate` | the admin copy button's permission (modules that have one). 201 with the copy |
| PATCH | `/api/v1/admin/{module}/{id}/toggle` | `{perm}-edit`. Flips `is_active`, like the switch on the admin list (modules whose `actions` include `toggle`: `discount-categories`) |

`GET /api/v1/admin/modules` lists, per module, the actions it offers (`actions`) and whether it has a trash (`trash`).

The token needs the ability `{module}:read` / `{module}:write`, or `admin:read` / `admin:write` for every module, and the user needs the same permission as the admin screen. A module whose section is switched off (or not in the plan) returns 404.

| Section | Modules | Notes |
|---|---|---|
| Inventory | `brands`, `units`, `parent-product-categories`, `product-categories`, `product-sub-categories`, `products`, `stock-reconciliations`, `discount-categories`, `product-discounts` | products: `?filter[stock]=low\|out`; reconciliations: create and delete only. `discount-categories`: `PATCH {id}/toggle` switches one on or off. `product-discounts`: a record is a product with a discount; create takes `product_id`, delete takes the discount off; `?filter[status]=running\|scheduled\|ended` |
| Purchasing | `suppliers`, `purchases` | |
| Sales | `clients`, `orders`, `quotations`, `payment-methods`, `payments` | orders and quotations: status and notes only (edit, delete). `payments`: Flutterwave payments, see [Payments](#payments-flutterwave) |
| Organisation | `branches`, `staff-positions` | |
| Engagement | `contact-inquiries`, `volunteer-applications` | status and notes only. `GET volunteer-applications/{id}/cv` answers the CV file (`volunteer-application-show`); `has_cv` says whether there is one |
| Projects | `projects` (analytics: `GET /api/v1/admin/projects/dashboard`), `project-categories`, `project-tasks`, `project-task-categories`, `project-expenses`, `project-expense-categories`, `project-payment-deposits`, `project-statuses`, `project-staff-payment-budgets`, `project-staff-payments` | projects: `?filter[mine]=1` = the user's projects. Statuses: one name per type, a status in use cannot be deleted (409) |
| Website configuration | `seo` | SEO details of one page: create with `target` = `"<type>:<id>"` (e.g. `blog:12`); one record per page; `og_image` as a file |
| Administration | `users`, `roles` | users: `password` + `confirm-password`, `pin`, `roles` (names); adding one counts against the plan's user limit. Only a Super Admin may give or change the Super Admin role; you cannot delete yourself or the last Super Admin. Roles: `permission` = ids or names; a role still given to users cannot be deleted (409) |

Other back-office endpoints:

| Method | Path | Description |
|---|---|---|
| GET | `/api/v1/admin/modules` | Modules this user may list, with filters and actions |
| GET | `/api/v1/admin/dashboard` | The admin dashboard's cards, charts and lists, built from the modules this user can reach |
| GET | `/api/v1/admin/module-switches` | Activate Modules: every sidebar item and whether it is on. Admins only, ability `settings:read` |
| PUT/PATCH | `/api/v1/admin/module-switches` | PUT `{modules: [keys]}` = exactly these on; PATCH `{on: [], off: []}` changes only those. Ability `settings:write` |
| GET | `/api/v1/admin/projects/dashboard` | The Projects analytics dashboard as JSON: `overview`, `tasks`, `finance`, `distribution`, `trends` (12 months), `project_managers`, `staff`, `lists`. Permission `projects-dashboard`; ability `projects:read`, `reports:read` or `admin:read` |
| PATCH | `/api/v1/admin/discount-categories/{id}/toggle` | Switch a discount category on or off. `discount-category-edit` |
| PATCH | `/api/v1/admin/project-tasks/{id}/status` | `status_id`: move a task on the board (a terminal status marks it completed). `project-task-edit` |
| GET | `/api/v1/admin/products/export` | Every product as CSV (the import template). `product-create` |
| POST | `/api/v1/admin/products/import` | `csv_file` (multipart): creates or updates products and variants; answers the counts and notes. `product-create` |
| GET | `/api/v1/admin/settings` | Settings groups this user may read, their fields and whether they may edit them |
| GET | `/api/v1/admin/settings/{group}` | `website`, `contact`, `footer`, `background`, `seo` (site-wide SEO defaults), `mission-vision`. Ability `settings:read`, permission `{prefix}-list` |
| PUT/PATCH | `/api/v1/admin/settings/{group}` | Ability `settings:write`, permission `{prefix}-edit`. Only the fields sent are saved. Images (`logo`, `footer_logo`, `favicon`, `mission_image`, …) as multipart files; `remove_<field>=1` clears one. Files need `POST` with `_method=PATCH` |
| GET | `/api/v1/admin/page-heroes` | Every website page with its hero (null when not set), active or not |
| PUT/PATCH | `/api/v1/admin/page-heroes/{page}` | Change one page's hero. PATCH keeps fields left out; PUT is the whole form. Ability `page-heroes:write` or `content:write`, permission `page-hero-edit` |
| GET | `/api/v1/admin/reports/stock` | Stock reports this user may see (ability `reports:read` or `admin:read`) |
| GET | `/api/v1/admin/reports/stock/{report}` | `sheet`, `movements`, `valuation`, `by-branch`, `expiry`, `running-low`, `out-of-stock`. Filters as on the Stores screens: `parent_category_id`, `category_id`, `brand_id`, `branch_id`, `product_id`, `date_from`, `date_to` |

### Payments (Flutterwave)
Payments taken through Flutterwave (the admin's **Payments > Make a payment** screen). Only a **Super Admin** or **Admin** may use them, as on the admin screen. Ability `payments:read` / `payments:write` (or `admin:read` / `admin:write`).

| Method | Path | Description |
|---|---|---|
| GET | `/api/v1/admin/payments` | List. `?filter[status]=pending\|paid\|failed\|cancelled`, `?filter[type]=`, `?filter[created_by]=`, `?search=` (name, email, phone, reference), `?sort=-customer_amount` |
| GET | `/api/v1/admin/payments/{id}` | One payment |
| POST | `/api/v1/admin/payments` | Start a payment: `name`, `email`, `amount` (UGX), `phone?`, `payment_type?`, `customer_message?`, `return_url?`. 201 with `payment` and `payment_url`. 502 when Flutterwave refuses (the attempt is saved with status `failed`, in `errors.payment`). Throttled to 20 a minute |
| POST | `/api/v1/admin/payments/{id}/verify` | Ask Flutterwave for the payment's state again (by its reference) and save it. 502 when Flutterwave cannot be reached |

```http
POST /api/v1/admin/payments
Authorization: Bearer 3|Qm9…
Content-Type: application/json

{ "name": "Jane Doe", "email": "jane@example.com", "phone": "0772000000", "amount": 50000,
  "payment_type": "Membership", "return_url": "https://app.acme.com/payments/done" }
```
`201 Created`
```json
{
  "success": true,
  "status_code": 201,
  "message": "Payment started.",
  "data": {
    "payment": {
      "id": 12, "reference": "flw_1765…", "transaction_id": null, "status": "pending",
      "amount": 50000, "currency": "UGX", "payment_options": "mobilemoneyuganda", "payment_type": "Membership",
      "customer": { "name": "Jane Doe", "email": "jane@example.com", "phone": "0772000000" },
      "message": null, "return_url": "https://app.acme.com/payments/done", "verified_at": null,
      "created_by": { "id": 1, "name": "Jane Doe" }, "updated_by": { "id": 1, "name": "Jane Doe" }, "created_at": "…", "updated_at": "…"
    },
    "payment_url": "https://checkout.flutterwave.com/v3/hosted/pay/…",
    "redirect": "https://checkout.flutterwave.com/v3/hosted/pay/…"
  }
}
```

Flow:
1. Send the payer to `payment_url`.
2. Flutterwave brings them back to the site (`/admin/rave/callback`). The site confirms the transaction with Flutterwave. It never trusts the query string: the reference, the full amount and the currency must match.
3. With `return_url`, the payer is sent on to `return_url?reference=<reference>&payment=paid|pending|failed|cancelled`. Without it, they land on the website's home page with a message, as before. `return_url` must be on the site's `frontend_url` or one of its domains (422 otherwise).
4. Read the payment (`GET /payments/{id}`) or call `POST /payments/{id}/verify` to get the confirmed status. Do not rely on the `payment` value in the return address.

`status`: `pending` (sent to Flutterwave), `paid` (confirmed; `transaction_id` and `verified_at` are set, and it never changes again), `failed`, `cancelled`. Payments are never edited or deleted through the API.

Shop orders paid online (Pesapal) use the public shop endpoints above (`POST /shop/orders`, `GET /shop/orders/{number}`, `POST /shop/orders/{number}/pay`). The provider's return and notification addresses (`/payments/{gateway}/return`, `/payments/{gateway}/ipn`) are called by the provider, not by API clients.

Logic: `app/Services/Admin/<Section>/<Module>RecordService.php` (extends `AdminRecordService`). Settings: `app/Services/Admin/Configuration/SettingsService.php`; hero sections: `PageHeroService::saveHero()`. Projects dashboard: `app/Services/Admin/Projects/ProjectDashboardService.php`. Flutterwave payments: `app/Services/Payments/FlutterwavePaymentService.php` (with `Admin/Sales/CustomerPaymentRecordService.php`). The admin screens call the same code. Where the admin already had a service (e.g. `ProductService`), the API calls it, so both save records the same way.

The legacy JWT endpoints (`/api/v1/login`, `/register`, `/profile`, `/branches`) have been removed. Use Sanctum tokens.

## 3. Conventions

### Envelope
Every v1 response uses `App\Services\Api\ApiResponse`:

```json
{ "success": true|false, "status_code": 200, "message": "…", "data": {…}, "meta": {…}, "errors": {…} }
```
- `data` is omitted when there is nothing to return.
- `meta.pagination` (`current_page`, `per_page`, `total`, `last_page`) is added automatically when you pass a paginated `ResourceCollection`.
- `errors` (field → messages) appears only on validation-style errors.

### Status codes
| Code | When |
|---|---|
| 200 / 201 | OK / created |
| 401 | Missing, invalid or other-tenant token |
| 403 | Tenant suspended, or the user lacks permission |
| 404 | Unknown site or record, switched-off module |
| 405 | The module does not offer this action through the API |
| 409 | A record still used by others cannot be deleted for good |
| 422 | Validation failed |
| 429 | Rate limit. Without a token: 60 per minute per visitor per site (`API_RATE_LIMIT`). With a token: 300 per minute per token (`API_TOKEN_RATE_LIMIT`), and 600 per minute for all token calls from one address (`API_TOKEN_IP_RATE_LIMIT`). The `Retry-After` header says when to try again |
| 502 | The payment provider (Flutterwave, Pesapal) refused or could not be reached |

### Naming and format
- Paths: plural kebab nouns (`/api/v1/blog-posts`, `/api/v1/blog-posts/{slug}`).
- JSON keys are `snake_case`. Dates are ISO-8601 (`toIso8601String()`).
- Who saved it: records carry `created_by` and `updated_by` as `{ "id": 1, "name": "Jane Doe" }`, or null when no signed-in user saved them (e.g. a public form). Orders and quotations only have `updated_by`: customers place them. Public endpoints return them too, so only the id and name are given (`App\Services\Api\RecordUsers`).
- Files and images are returned as **absolute URLs**.
- Only expose fields through a Resource (`app/Http/Resources/V1/*`). Never return a model directly.
- Lists are paginated (`?page=`, `?per_page=` up to 100). Filters use `?filter[field]=value`, sorting uses `?sort=-created_at`.

### Versioning
- Breaking changes go into `/api/v2` with new controllers in `Api/V2` and new Resources in `Resources/V2`. v1 stays until its clients have migrated.
- Adding fields or endpoints is **not** breaking and can ship in v1.

## 4. Platform API (`/api/platform/v1`)

For platform admins (`central_users`) and their tools, e.g. a billing system that creates a site when a customer pays. Served **only on the central domains** (`CENTRAL_DOMAINS`); on a site host it returns 404.

```http
POST https://wandiecms.com/api/platform/v1/auth/token
{ "email": "ops@wandiecms.com", "password": "…", "device_name": "billing", "abilities": ["tenants:write"], "expires_in_days": 30 }
```

- Tokens are stored in the **central** `personal_access_tokens` table and use the `platform-api` guard (Sanctum, provider `central_users`). A platform token gets 401 on every site API, and a site token gets 401 here.
- Disabled platform accounts (`is_active = false`) cannot get a token, and their existing tokens get 403.
- Abilities: `*` (default), `tenants:read`, `tenants:write`, `geography:read`, `geography:write`, `audit:read`. A write ability includes read.
- Every change made through this API or the console is written to the **activity log** (`platform_audit_logs`): who, what, which site, when. Only the route and its parameters are kept, never request bodies.

| Method | Path | Ability | Description |
|---|---|---|---|
| GET | `/signup/check?subdomain=` | — (public) | Is the address free? Only when `SIGNUP_ENABLED=true` (else 404) |
| POST | `/signup` | — (public) | `name`, `subdomain`, `email`, `terms`. 202 with `data.id` and status `awaiting_approval`: **nothing is created until a platform admin approves it** (platform admins are emailed). The address is held meanwhile. Throttled 3 per 10 minutes |
| GET | `/signup/{id}` | — (public) | Progress and a `message` for the person: `awaiting_approval`, `rejected`, `pending` (approved, being created), `ready` (with `login_url`), `email_failed` (site made, email not sent) or `failed` |
| POST | `/auth/token` | — | Issue a token (throttled 10/min) |
| DELETE | `/auth/token` | any | Revoke the current token |
| GET | `/me` | any | The platform admin and this token's abilities |
| GET | `/auth/tokens` | any | This admin's tokens (no secrets); `current` marks the one in use |
| DELETE | `/auth/tokens/{id}` | any | Revoke one of your own tokens, e.g. a leaked one |
| GET | `/audit` | audit:read | Activity log. `?filter[tenant]`, `filter[action]` (starts with), `filter[via]=console\|api\|system`, `filter[user]`, `filter[from]`, `filter[to]`, `per_page` ≤ 200 |
| GET | `/signups` | tenants:read | Self-service sign-ups with status, error, plan and review (`reviewed_by`, `reviewed_at`, `review_note`). `?filter[status]=awaiting_approval\|rejected\|pending\|ready\|email_failed\|failed`, `?search` |
| POST | `/signups/{id}/approve` | tenants:write | `plan?` (default `SIGNUP_PLAN`), `note?`. 202: the site is created in the background and the sign-in details emailed. 422 when already reviewed or the address was taken meanwhile |
| POST | `/signups/{id}/reject` | tenants:write | `reason?` (emailed to the person), `notify?` (default true; false for obvious spam). Frees the address. 422 when already reviewed |
| GET | `/plans` | tenants:read | Plans and their limits |
| GET | `/tenants` | tenants:read | `?search=` (id or name), `?filter[status]=active\|suspended`, `?filter[plan]=`, `?per_page` ≤ 100 |
| POST | `/tenants` | tenants:write | Requests a site: `name`, `subdomain`, `admin_email`, `admin_name?` (default "Site Administrator"), `admin_password?` (8+ characters with letters and numbers; generated and emailed when omitted), `custom_domain?`, `send_credentials?`. **Nothing is created yet**: answers 202 with the request, which waits for approval like every new site (`POST /signups/{id}/approve`). The site, its database and its only user, the Super Admin, are then created in the background. 422 when the subdomain or custom domain is already on the platform or requested |
| GET | `/tenants/{id}` | tenants:read | Domains, pending domains with their DNS record, webhook secret, plan limits, usage |
| PUT/PATCH | `/tenants/{id}` | tenants:write | `name`, `plan`, `contact_email`, `frontend_url`, `webhook_url`; fields left out keep their value |
| POST | `/tenants/{id}/suspend` · `/activate` | tenants:write | Suspended sites answer 403 on the website, admin and API |
| POST | `/tenants/{id}/usage` | tenants:write | Collect usage figures now (normally hourly) |
| DELETE | `/tenants/{id}` | tenants:write | Body `confirm_id` = the id. Drops the database and deletes its uploads and private files (legacy imports are only detached). Backups are kept |
| POST | `/tenants/{id}/domains` | tenants:write | `domain`. Returns the TXT record to create (`data.dns_record`) |
| POST | `/tenants/{id}/domains/{domain}/verify` | tenants:write | 422 until the TXT record is found; then the domain is live |
| DELETE | `/tenants/{id}/domains/{domain}` | tenants:write | Remove a live or pending domain (a site keeps at least one) |
| POST | `/tenants/{id}/webhook/rotate` · `/webhook/test` | tenants:write | New webhook secret / send a `content.test` event |
| POST | `/tenants/{id}/reset-password` | tenants:write | `email?` (default: first Super Admin), `send_email?`. Revokes that user's site tokens |
| GET | `/tenants/{id}/backups` | tenants:read | Backups, newest first |
| POST | `/tenants/{id}/backups` | tenants:write | Create a backup now |
| GET | `/tenants/{id}/backups/{name}` | tenants:read | Download the zip |
| POST | `/tenants/{id}/backups/{name}/restore` | tenants:write | Body `confirm_id`. A safety backup is made first |
| GET | `/geography/{type}` · `/geography/{type}/{id}` | geography:read | `countries`, `districts`, `counties`, `sub_counties`, `parishes`, `villages`; `?search`, `?parent`, `?per_page` ≤ 500 |
| POST · PUT/PATCH · DELETE | `/geography/{type}[/{id}]` | geography:write | Names are unique within their parent; a row with children cannot be deleted (422) |

Logic is shared with the platform console: `App\Services\Platform\SignupService` (sign-up), `TenantManager` (provision, settings, webhooks, password reset), `TenantProvisioner`, `DomainManager`, `TenantBackups`, `TenantUsage`, `GeographyService`. Controllers: `app/Http/Controllers/Api/Platform/`. Routes: `routes/platform_api.php`. Output: `App\Http\Resources\Platform\TenantResource`.

## 5. Where the code lives

| Layer | Folder | Role |
|---|---|---|
| Routes | `routes/api.php` | One line per module, grouped by section: `Route::content('blogs', Blog\BlogController::class)` |
| Controllers | `app/Http/Controllers/Api/V1/<Section>/` | Thin: call a service, return `ApiResponse`. Module controllers only name their service |
| Services | `app/Services/Website/<Section>/` | All logic: queries, visibility, filters, saving, uploads, shop and form handling. The built-in website uses the same services |
| Base | `app/Services/Website/Content/ContentService.php` | Shared list/find/create/update/delete; `ContentRegistry` lists every module |
| Back office | `app/Services/Admin/<Section>/`, `app/Http/Controllers/Api/V1/Admin/<Section>/` | `AdminRecordService` / `AdminApiController`; `AdminRegistry` lists every module; routes via `Route::records()` |
| Validation | `app/Http/Requests/Cms/` (content, shared with the admin), `app/Http/Requests/Website/` (public forms) | |
| Output | `app/Http/Resources/V1/ContentResource.php` | Absolute file URLs, internal columns hidden |

## 6. Adding a content module (checklist)

1. **Service** `app/Services/Website/<Section>/<Module>Service.php` extending `ContentService` (or `CategoryService`). Set `$key`, `$model`, `$module`, `$request`, and as needed `$with`, `$filters`, `$search`, `$sortable`, `$uploads`, `$folder`. Override `publicScope()` for extra visibility rules.
2. **Register** it in `ContentRegistry::SERVICES` (feeds `/modules`, webhooks and usage figures).
3. **Controller** `app/Http/Controllers/Api/V1/<Section>/<Module>Controller.php`: extend `ContentApiController` and set `protected string $service = <Module>Service::class;`.
4. **Route** `Route::content('<key>', <Section>\<Module>Controller::class);` in `routes/api.php`.
5. **Permissions** come from `config/website_modules.php` (`permission` => `{perm}-create`, `-edit`, `-delete`).
6. **Test** at least: one tenant reads only its own records, unauthenticated write → 401, wrong-tenant token → 401.
7. **Document** it in the table above and regenerate the Postman collection (§7).

For anything that is not a content module (a page, a form), add a method to a service in the right section and a small controller in the matching `Api/V1/<Section>` folder.

## 7. Postman collection

`documentation/postman/` holds:

| File | What |
|---|---|
| `wandie-cms.postman_collection.json` | Every endpoint of both APIs: 0. Platform, 1. Account, 2. Website content, 3. Contact feedback, 4. Volunteering, 5. Shop, 6. Back office |
| `wandie-cms.local.postman_environment.json` | Herd: `http://demo.wandiecms.test/api/v1` and `http://wandiecms.test/api/platform/v1` |
| `wandie-cms.production.postman_environment.json` | Template for production hosts |

How it works:
- **Get a token** and **Get a platform token** save the tokens into collection variables; every other request uses them (the platform folder uses `platform_token`).
- **Create** requests save the new id (e.g. `blogs_id`, `admin_products_id`, `geo_districts_id`, `tenant_id`), so Show, Update, Toggle, Restore and Delete act on that record.
- A collection-level test checks the response envelope on every response.
- Request bodies and the field tables in each description come from the validation rules that really run.

Regenerate it after any API change (it reads the rules from a site's database; `--tenant` picks which):

```bash
php artisan api:postman [--tenant=demo] [--base-url=...] [--platform-url=...]
```

### API Docs page in the admin

**Super Admin > API Docs** (`/admin/api-docs` on each site) shows the site API to the client: one page per module with its endpoints, fields, request samples and example responses. `App\Services\Api\Docs\ApiDocs` reads it from the collection above (without folder 0), so regenerating the collection updates the page. `ApiResponseExamples` makes the example responses; the token, form, order and product CSV ones are written by hand in `writtenExample()`, so change them there when those answers change.
