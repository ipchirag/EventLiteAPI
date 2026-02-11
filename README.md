# EventLite API

Production-quality REST API for Events & Bookings built with Laravel 12.

## 🚀 Features

- **Authentication**: Sanctum Token-based (Personal Access Tokens).
- **Role-based Access**: Admin (CRUD Events) and User (Book Events).
- **Concurrency Control**: DB transactions and row locking for event bookings.
- **Documentation**: OpenAPI 3 (Swagger) integrated.

---

## 🛠 Setup Instructions

1. **Clone the repository**
2. **Install dependencies**:
   ```bash
   composer install
   ```
3. **Configure Environment**:
   ```bash
   cp .env.example .env
   # Update DB_DATABASE, DB_USERNAME, DB_PASSWORD
   ```
4. **Generate App Key**:
   ```bash
   php artisan key:generate
   ```
5. **Run Migrations & Seeds**:
   ```bash
   php artisan migrate:fresh --seed
   ```
6. **Generate Swagger Docs**:
   ```bash
   php artisan l5-swagger:generate
   ```

---

## 🔑 Default Credentials

- **Admin**:
  - Email: `admin@example.com`
  - Password: `password`
- **Users**:
  - Email: `john@example.com` / `jane@example.com`
  - Password: `password`

---

## 📗 API Documentation

View the interactive documentation at:
`http://your-domain.com/api/documentation`

---

## � Authentication
The API uses **Laravel Sanctum** for secure authentication. You can obtain a Bearer token by logging in with valid credentials.

### Obtaining a Bearer Token
To obtain a token, send a `POST` request to the `/api/auth/login` endpoint with your email and password. The API will return a `token` in the response body.

### �📡 Example API Usage (CURL)

#### 1. Obtain Token (Login)
```bash
curl -X POST http://localhost:8000/api/auth/login \
     -H "Content-Type: application/json" \
     -H "Accept: application/json" \
     -d '{"email":"admin@example.com", "password":"password"}'
```
**Response Example:**
```json
{
  "data": {
    "user": { ... },
    "token": "4|8uvqlclzBTK4FKvGucT25lBAR6PDS85ANXpqrTZH02928254"
  }
}
```

#### 2. Use Token for Protected Routes
Include the token in the `Authorization` header of your requests:
```bash
curl -X GET http://localhost:8000/api/me/bookings \
     -H "Authorization: Bearer YOUR_TOKEN_HERE" \
     -H "Accept: application/json"
```

---

## 🏗 Coding Standards

- Strict typing
- Route Model Binding
- Form Request Validation
- API Resources for response consistency
- Concurrency protection via `lockForUpdate()`
