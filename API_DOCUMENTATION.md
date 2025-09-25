# Multi-Guard Authentication API Documentation

## Overview
This Laravel application implements a multi-guard authentication system using Laravel Passport with 4 separate guards:
- **Users** - Regular users of the application
- **Admins** - Administrative users
- **Stores** - Store owners/managers
- **Deliveries** - Delivery personnel

Each guard has its own:
- Database table
- Model
- Authentication controller
- API routes with unique prefixes

## Setup Instructions

### 1. Install Dependencies
```bash
composer install
```

### 2. Environment Configuration
Copy `.env.example` to `.env` and configure your database:
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Database Setup
Run migrations to create all necessary tables:
```bash
php artisan migrate
```

### 4. Passport Installation
Install Passport and create encryption keys:
```bash
php artisan passport:install
```

This will create the encryption keys needed to generate secure access tokens. Save the generated client IDs and secrets.

### 5. Create Personal Access Client (Optional)
If you want to use personal access tokens:
```bash
php artisan passport:client --personal
```

## API Endpoints

### Base URL
```
http://your-domain.com/api
```

### Authentication Headers
For protected routes, include the Bearer token in the Authorization header:
```
Authorization: Bearer YOUR_ACCESS_TOKEN
Content-Type: application/json
```

---

## 1. Users API

### Register User
**Endpoint:** `POST /api/users/register`  
**Authentication:** Not required

**Request Body:**
```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```

**Response (201):**
```json
{
    "success": true,
    "message": "User registered successfully",
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "created_at": "2024-01-01T00:00:00.000000Z",
            "updated_at": "2024-01-01T00:00:00.000000Z"
        },
        "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJS..."
    }
}
```

### Login User
**Endpoint:** `POST /api/users/login`  
**Authentication:** Not required

**Request Body:**
```json
{
    "email": "john@example.com",
    "password": "password123"
}
```

**Response (200):**
```json
{
    "success": true,
    "message": "Login successful",
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com"
        },
        "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJS..."
    }
}
```

### Logout User
**Endpoint:** `POST /api/users/logout`  
**Authentication:** Required (Bearer token)

**Response (200):**
```json
{
    "success": true,
    "message": "Successfully logged out"
}
```

---

## 2. Admins API

### Register Admin
**Endpoint:** `POST /api/admins/register`  
**Authentication:** Not required

**Request Body:**
```json
{
    "name": "Admin Name",
    "email": "admin@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```

**Response:** Similar to User registration

### Login Admin
**Endpoint:** `POST /api/admins/login`  
**Authentication:** Not required

**Request Body:**
```json
{
    "email": "admin@example.com",
    "password": "password123"
}
```

**Response:** Similar to User login

### Logout Admin
**Endpoint:** `POST /api/admins/logout`  
**Authentication:** Required (Bearer token)

**Response:** Similar to User logout

---

## 3. Stores API

### Register Store
**Endpoint:** `POST /api/stores/register`  
**Authentication:** Not required

**Request Body:**
```json
{
    "name": "Store Owner Name",
    "store_name": "My Store",
    "email": "store@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```

**Note:** `store_name` is optional

**Response (201):**
```json
{
    "success": true,
    "message": "Store registered successfully",
    "data": {
        "store": {
            "id": 1,
            "name": "Store Owner Name",
            "store_name": "My Store",
            "email": "store@example.com",
            "created_at": "2024-01-01T00:00:00.000000Z",
            "updated_at": "2024-01-01T00:00:00.000000Z"
        },
        "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJS..."
    }
}
```

### Login Store
**Endpoint:** `POST /api/stores/login`  
**Authentication:** Not required

**Request Body:**
```json
{
    "email": "store@example.com",
    "password": "password123"
}
```

**Response:** Similar to Store registration (without password)

### Logout Store
**Endpoint:** `POST /api/stores/logout`  
**Authentication:** Required (Bearer token)

**Response:** Similar to User logout

---

## 4. Deliveries API

### Register Delivery
**Endpoint:** `POST /api/deliveries/register`  
**Authentication:** Not required

**Request Body:**
```json
{
    "name": "Delivery Person Name",
    "phone": "+1234567890",
    "email": "delivery@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```

**Note:** `phone` is optional

**Response (201):**
```json
{
    "success": true,
    "message": "Delivery registered successfully",
    "data": {
        "delivery": {
            "id": 1,
            "name": "Delivery Person Name",
            "phone": "+1234567890",
            "email": "delivery@example.com",
            "created_at": "2024-01-01T00:00:00.000000Z",
            "updated_at": "2024-01-01T00:00:00.000000Z"
        },
        "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJS..."
    }
}
```

### Login Delivery
**Endpoint:** `POST /api/deliveries/login`  
**Authentication:** Not required

**Request Body:**
```json
{
    "email": "delivery@example.com",
    "password": "password123"
}
```

**Response:** Similar to Delivery registration (without password)

### Logout Delivery
**Endpoint:** `POST /api/deliveries/logout`  
**Authentication:** Required (Bearer token)

**Response:** Similar to User logout

---

## Error Responses

### Validation Error (422)
```json
{
    "success": false,
    "errors": {
        "email": [
            "The email field is required."
        ],
        "password": [
            "The password field must be at least 8 characters."
        ]
    }
}
```

### Invalid Credentials (401)
```json
{
    "success": false,
    "message": "Invalid credentials"
}
```

### Unauthenticated (401)
```json
{
    "message": "Unauthenticated."
}
```

---

## Testing with Postman/Insomnia

### Testing Registration
1. Set method to `POST`
2. Set URL to `http://your-domain.com/api/{guard}/register` (replace {guard} with users/admins/stores/deliveries)
3. Set `Content-Type` header to `application/json`
4. Add the JSON body with required fields
5. Send the request

### Testing Login
1. Set method to `POST`
2. Set URL to `http://your-domain.com/api/{guard}/login`
3. Set `Content-Type` header to `application/json`
4. Add email and password in JSON body
5. Send the request
6. Save the returned token for authenticated requests

### Testing Logout
1. Set method to `POST`
2. Set URL to `http://your-domain.com/api/{guard}/logout`
3. Add `Authorization` header with value `Bearer YOUR_TOKEN`
4. Set `Content-Type` header to `application/json`
5. Send the request

---

## Security Notes

1. **Password Requirements:** Minimum 8 characters, must be confirmed during registration
2. **Token Expiration:** 
   - Access tokens expire in 7 days
   - Refresh tokens expire in 30 days
   - Personal access tokens expire in 6 months
3. **Email Uniqueness:** Each email must be unique within its guard's table
4. **HTTPS:** Always use HTTPS in production to protect tokens and credentials

---

## Troubleshooting

### "Unauthenticated" Error
- Ensure you're including the Bearer token in the Authorization header
- Check if the token has expired
- Verify you're using the correct guard's token

### "Invalid credentials" Error
- Double-check email and password
- Ensure the user exists in the correct table (users/admins/stores/deliveries)
- Password must match the hashed password in the database

### Migration Errors
- Ensure database is properly configured in `.env`
- Run `php artisan migrate:fresh` to reset all tables (WARNING: This will delete all data)

### Passport Installation Issues
- Run `php artisan passport:install --force` to regenerate keys
- Clear cache: `php artisan config:clear && php artisan cache:clear`
