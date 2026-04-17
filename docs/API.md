# School Management System API

Base URL:

- `http://localhost:8000/api/v1`

Authentication model:

- Login with email and password to obtain a bearer token.
- Include `Authorization: Bearer <token>` for protected routes.
- Admin role is required for create, update, and delete operations.

## Endpoints

### POST /auth/login

Request body:

```json
{
  "email": "admin@atlasacademy.local",
  "password": "Admin123!"
}
```

Success response (200):

```json
{
  "message": "Login successful.",
  "token_type": "Bearer",
  "access_token": "plain-text-token",
  "user": {
    "id": 1,
    "name": "Admin User",
    "email": "admin@atlasacademy.local",
    "role": "admin"
  }
}
```

### POST /auth/logout

Headers:

- `Authorization: Bearer <token>`

Success response (200):

```json
{
  "message": "Logged out successfully."
}
```

### GET /students

Headers:

- `Authorization: Bearer <token>`

Query params:

- `search` (optional)
- `per_page` (optional, max 50)

Success response (200):

- Laravel paginated JSON payload with `data`, `links`, and `meta`.

### GET /students/{id}

Headers:

- `Authorization: Bearer <token>`

Success response (200):

```json
{
  "data": {
    "id": 1,
    "student_number": "STU-0001",
    "first_name": "Rina",
    "last_name": "Pratama",
    "email": "rina@example.com",
    "phone": "+62-812-3456-7890",
    "date_of_birth": "2010-07-12T00:00:00.000000Z",
    "gender": "female",
    "address": "Bandung",
    "enrollment_date": "2023-07-17T00:00:00.000000Z",
    "status": "active",
    "created_at": "2026-04-17T10:00:00.000000Z",
    "updated_at": "2026-04-17T10:00:00.000000Z"
  }
}
```

### POST /students

Admin only.

Headers:

- `Authorization: Bearer <token>`

Request body:

```json
{
  "student_number": "STU-1105",
  "first_name": "Nadia",
  "last_name": "Putri",
  "email": "nadia.putri@example.com",
  "phone": "+62-812-1111-2222",
  "date_of_birth": "2011-03-20",
  "gender": "female",
  "address": "Jakarta",
  "enrollment_date": "2025-07-11",
  "status": "active"
}
```

Success response (201):

```json
{
  "message": "Student created successfully.",
  "data": {
    "id": 30,
    "student_number": "STU-1105"
  }
}
```

### PUT /students/{id}

Admin only.

Headers:

- `Authorization: Bearer <token>`

Request body:

- Same schema as create endpoint.

Success response (200):

```json
{
  "message": "Student updated successfully.",
  "data": {
    "id": 30,
    "student_number": "STU-1105"
  }
}
```

### DELETE /students/{id}

Admin only.

Headers:

- `Authorization: Bearer <token>`

Success response (204):

- Empty response body.
