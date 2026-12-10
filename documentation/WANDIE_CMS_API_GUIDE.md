# Wandie CMS — API Guide (v1)

The API is **per tenant**: every call goes to the tenant's own host, and the tenant is identified from that host, the same way as for the website.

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

{ "email": "admin@acme.com", "password": "secret", "device_name": "mobile-app" }
```
`201 Created`
```json
{
  "success": true,
  "status_code": 201,
  "message": "Token created.",
  "data": {
    "token": "3|Qm9…",
    "token_type": "Bearer",
    "user": { "id": 1, "first_name": "Site", "last_name": "Administrator", "email": "admin@acme.com", "username": "admin", "roles": ["Super Admin"], "created_at": "…" }
  }
}
```
Wrong credentials return `422`, with `errors.email`. The endpoint is throttled to 10 requests per minute.

### Use it
```http
GET /api/v1/me
Authorization: Bearer 3|Qm9…
Accept: application/json
```

### Revoke it
`DELETE /api/v1/auth/token` (with the bearer token) revokes the current token.

**Isolation:** tokens are stored in the tenant's own `personal_access_tokens` table, so a token issued by `acme` returns `401` on every other tenant.

## 2. Endpoints

| Method | Path | Auth | Description |
|---|---|---|---|
| POST | `/api/v1/auth/token` | — | Issue a token |
| DELETE | `/api/v1/auth/token` | Bearer | Revoke the current token |
| GET | `/api/v1/me` | Bearer | The authenticated user (`UserResource`) |
| GET | `/api/v1/site` | — | Public site details (`SiteResource`): name, tagline, logo, contact, SEO defaults |

`GET /api/v1/site` example:
```json
{
  "success": true, "status_code": 200, "message": "OK",
  "data": {
    "tenant_id": "acme",
    "name": "Acme Ltd",
    "tagline": null,
    "logo": "https://acme.wandiecms.com/uploads/website/logo.png",
    "contact": { "email": "info@acme.com", "phones": "…", "address": "…", "website": "…" },
    "seo": { "title": "…", "description": "…", "keywords": "…" }
  }
}
```

### Deprecated: legacy JWT endpoints
`POST /api/v1/login`, `register`, `logout`, `refresh`, `GET /api/v1/profile`, and `/api/v1/branches…` (JWT `auth:api`).

- These are kept only for existing clients and **will be removed in roadmap phase 5**.
- Tokens now carry a `tenant` claim, and `tenant.jwt` rejects tokens from another tenant.
- They require `JWT_SECRET` to be set.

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
| 404 | Unknown site or record |
| 422 | Validation failed |
| 429 | Rate limit (`api` limiter: 60 per minute per tenant+user, or per tenant+IP) |

### Naming and format
- Paths: plural kebab nouns (`/api/v1/blog-posts`, `/api/v1/blog-posts/{slug}`).
- JSON keys are `snake_case`. Dates are ISO-8601 (`toIso8601String()`).
- Files and images are returned as **absolute URLs**.
- Only expose fields through a Resource (`app/Http/Resources/V1/*`). Never return a model directly.
- Lists are paginated (`?page=`, `?per_page=` up to 100). Filters use `?filter[field]=value`, sorting uses `?sort=-created_at`.

### Versioning
- Breaking changes go into `/api/v2` with new controllers in `Api/V2` and new Resources in `Resources/V2`. v1 stays until its clients have migrated.
- Adding fields or endpoints is **not** breaking and can ship in v1.

## 4. Adding an endpoint (checklist)

1. **Route** in `routes/api.php`, inside the existing tenancy group and the `v1` prefix:
   ```php
   Route::get('/blog-posts', [BlogPostController::class, 'index'])->name('blog-posts.index');
   ```
   Put write endpoints inside `auth:sanctum`, and check token abilities when needed (`$request->user()->tokenCan('blogs:write')`).
2. **Controller** in `app/Http/Controllers/Api/V1/`. Keep it thin and reuse the existing service or model scope (e.g. the same query the website uses).
3. **Resource** in `app/Http/Resources/V1/`. Make URLs absolute and never include internal columns (`created_by`, soft-delete flags).
4. **Respond** with `ApiResponse::success(BlogPostResource::collection($paginator))`.
5. **Authorise** with spatie permissions, using the same permission names as the back office (`blog-list`, `blog-create`, …).
6. **Test** at least: one tenant can read only its own records, unauthenticated write → 401, wrong tenant token → 401.
7. **Document** it in this file's endpoint table.
