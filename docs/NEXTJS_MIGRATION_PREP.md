# Next.js Preparation & API Standardization Roadmap
### School ERP Multi-Tenant SaaS (Target Scale: 10,000+ Schools)
**Prepared By:** Senior SaaS Architect

---

## 🎯 Objective
To completely decouple the current monolithic Laravel Blade frontend into a highly scalable, stateless, API-first architecture designed to interface seamlessly with a future Next.js application (and subsequent mobile applications).

---

## 📂 1. Folder Restructuring
Your Laravel application must physically separate API responses from Web responses, with a pure focus on Service and DTO layers.

```text
app/
├── Domains/                     # The new home for logic (DDD)
│   ├── StudentManagement/
│   │   ├── Actions/             # e.g., EnrollStudentAction.php
│   │   ├── DTOs/                # e.g., StudentRegistrationData.php
│   │   ├── Models/              # Student.php
│   │   ├── Repositories/        # StudentRepository.php
│   │   └── Services/            # StudentEnrollmentService.php
│
├── Http/
│   ├── Controllers/
│   │   ├── Api/
│   │   │   └── V1/              # Versioned API Controllers ONLY
│   │   │       ├── AuthController.php
│   │   │       └── StudentController.php
│   │   └── Web/                 # Legacy Blade Controllers (to be deprecated)
│   │
│   ├── Requests/                # FormRequests for validation
│   └── Resources/               # Eloquent API Resources
│       └── V1/
│           └── StudentResource.php
```

---

## ✅ 2. Refactor Checklist (The "API-First" Rules)

- [ ] **No Business Logic in Controllers:** Controllers must NOT contain `if/else` business rules or `User::create()`. They only receive a Request, build a DTO, pass it to an Action/Service, and return an API Resource.
- [ ] **Strict DTO Usage:** Replace `$request->all()` with Data Transfer Objects. (Use `spatie/data-transfer-object` or `spatie/laravel-data`).
- [ ] **Versioned APIs:** All routes live in `routes/api_v1.php` and are prefixed with `/api/v1/`. Never change V1; if a breaking change is needed, build V2.
- [ ] **Complete API-First Separation:** Rip out any `return view()` or `redirect()` calls from the target API controllers.
- [ ] **Repository Layer:** Abstract database queries. Controllers call Repositories for reads, and Actions/Services for writes.

---

## 📡 3. API Standard Format
A strict, unified JSON response format is critical for Next.js to reliably parse data, handle errors, and show toast notifications.

### 🟢 Success Response (200 OK / 201 Created)
Always return data wrapped in a `data` key (Laravel's `JsonResource` does this by default). Include standard `message` and `status` fields.

```json
{
  "status": "success",
  "message": "Student successfully enrolled.",
  "data": {
    "id": "9b1deb4d-3b7d-4bad-9bdd-2b0d7b3dcb6d",
    "name": "John Doe",
    "admission_number": "ADM-2026-001"
  },
  "meta": {
    "timestamp": "2026-02-21T23:55:00Z"
  }
}
```

### 🔴 Error Response (400 / 422 / 500)
Standardize error structures so the frontend can automatically map them to form fields.

```json
{
  "status": "error",
  "message": "The given data was invalid.",
  "errors": {
    "email": [
      "The email has already been taken."
    ],
    "password": [
      "The password must be at least 8 characters."
    ]
  },
  "code": "VALIDATION_FAILED"
}
```

---

## 🔐 4. Authentication Flow Diagram Explanation (Sanctum SPA)

For a Next.js application operating on the same top-level domain (e.g., frontend on `app.schoolerp.com`, backend on `api.schoolerp.com`), you should use **Laravel Sanctum's SPA Authentication (Cookie-based)** rather than raw token exchange.

This prevents XSS token theft because the frontend never physically handles the token string.

### The Flow:
1. **CSRF Initialization:**
   * Next.js makes a `GET` request to `api.schoolerp.com/sanctum/csrf-cookie`.
   * Laravel returns a `XSRF-TOKEN` cookie. Next.js (Axios/Fetch) automatically attaches this cookie to all subsequent requests.
2. **Login Attempt:**
   * Next.js sends a `POST` to `/api/v1/login` with `email` and `password` and the CSRF cookie.
   * Laravel validates credentials securely.
3. **Session Establishment:**
   * Laravel responds with a `laravel_session` cookie (HttpOnly, Secure, SameSite=Lax).
   * **Crucial:** The Next.js client *does not receive a string token* in the JSON body.
4. **Subsequent API Calls:**
   * Next.js requests `/api/v1/students`.
   * The browser automatically sends the `laravel_session` cookie.
   * Laravel's `auth:sanctum` middleware validates the cookie and logs the user in statelessly.
5. **Mobile Architecture Difference:**
   * Mobile Apps (React Native/Flutter) cannot use cookies easily. For them, Next.js calls `/api/v1/mobile/login`, and Laravel *will* return a raw Bearer token using `$user->createToken('mobile')->plainTextToken`.
