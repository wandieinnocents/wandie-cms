# WANDIE-BI Website Designs

Website CMS Manager 


```bash
php artisan migrate --seed
npm install
npm run dev
```

Open the app at `APP_URL`. The public website is a separate front-end that reads the API (`/api/v1`), so `/` on a client site only shows a placeholder page (`resources/views/site/landing.blade.php`) with a link to the site's Front-end URL.

The seeders create the default data and a Super Admin user (see `database/seeders/CreateAdminUserSeeder.php`). Change that password after the first login.

## Roles and modules

- Roles and permissions use `spatie/laravel-permission`.
- Admins and Super Admins turn optional modules on or off at **Settings > Activate Modules** (`/settings/activate_modules`).
- Super Admins manage environment settings at `/environment_settings`.

## Website management (CMS)

36 website modules sit alongside the business modules, grouped in the sidebar as Website Content, Organization, Website Configuration and Engagement.

- `config/website_modules.php` lists every module with its permission category id, permission prefix and route. The seeder, hub pages and sidebar read it.
- Admin pages are under `/cms` (`routes/cms.php`). Views are in `resources/views/backend/pages_backend/<module>/`.
- There are no public pages here: `routes/website_public.php` only has the placeholder page and the online payment addresses. Content is read through the API.
- Turn modules on or off at Settings > Activate Modules. Turning one off blocks its URLs as well as its menu link.
- Every module, core and website, is listed in `PermissionCategoryTableSeeder` and its permissions in `PermissionTableSeeder`. Adding a website module means adding it to `config/website_modules.php` and to both seeders under the same id.
- Register or update modules and permissions with `php artisan db:seed --class=PermissionCategoryTableSeeder` then `php artisan db:seed --class=PermissionTableSeeder`. Both are safe to rerun: activation choices are kept, and only newly created permissions are given to Super Admin and Admin.

## Website demo content

Demo content for the whole website is supplied by `App\Services\Website\WebsiteDemoDataSeeder`: the homepage Hero Section and Call To Action, About Us (background, mission and vision, goals, core values, How We Work), departments, milestones, impact statistics, areas of operation, services, testimonials, blog, programs, objectives, team, partners, FAQs, events, announcements, resource categories, photo gallery, projects, videos, the product catalogue, page heroes and placements, the homepage slideshow, contact details, social links and the footer (company details in Website Settings are only filled where empty). It only fills the database: the website always reads its content from the tables, which you can then edit in the admin. Migrations only create tables; run this manually when you want demo data:

```bash
php artisan website:seed-demo
```

- Safe to run again: it creates what is missing and updates its own records when the content changes, without duplicates. Records added in the admin are never changed or deleted, and images uploaded in the admin are kept.
- `--only=homepage,about` seeds only some modules (`homepage`, `about`, `organization`, `services`, `testimonials`, `blogs`, `programs`, `objectives`, `team`, `partners`, `faqs`, `events`, `announcements`, `resources`, `gallery`, `projects`, `videos`, `products`, `sliders`, `payments`, `branding`, `contact`, `site`).
- `--missing-only` creates missing records and leaves existing ones unchanged (use this once administrators have edited the content).
- The content itself is in `app/Services/Website/DemoContent/` (one class per module). To reuse it in another project, edit those classes and run the command.

## API documentation

```bash
php artisan api:postman
```

Generates the Postman collection and its local and production environments in `documentation/postman/`. It reads the endpoints and the validation rules from the code, so the documented fields match what the API accepts.

- **When to run it:** after any change to the API (a new module or endpoint, or changed fields or validation rules). Commit the updated files.
- **What uses it:** Postman, for sending and testing requests, and the **API Docs** page in each site's admin (**Super Admin > API Docs**). The page shows the new endpoints and fields once the updated files are deployed.
- **Needs at least one site:** the rules are read from a site's database. `--tenant=demo` picks which one (default: the first site).

The written guide is `documentation/WANDIE_CMS_API_GUIDE.md`.

## Queue

`QUEUE_CONNECTION=database` stores queued work in the `queue_jobs` table. The `jobs` table belongs to the Jobs business module.

```bash
php artisan queue:work
```



## Useful commands

```bash
php artisan migrate:fresh --seed
php artisan website:seed-demo
php artisan api:postman   # regenerate the Postman collection, which the API Docs page reads
php artisan db:seed --class=PermissionCategoryTableSeeder
php artisan db:seed --class=PermissionTableSeeder
make update_existing_instance
```


## Testing

```bash
php artisan test
```

Laravel Dusk:

```bash
php artisan migrate:fresh --seed --env=dusk.local
php artisan dusk
php artisan dusk tests/Browser/LoginTest.php --filter=test_user_can_login
```

## Tools used

- Signature pad, user activity logs, log viewer (`arcanedev/log-viewer`)
- DomPDF / mPDF for documents
- Chart.js for charts
