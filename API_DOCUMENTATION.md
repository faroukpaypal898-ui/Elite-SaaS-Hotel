# API Documentation

The Elite SaaS Hotel provides a robust REST API for integrating mobile apps, booking widgets, and external CRMs.

## Authentication

All API requests (except public endpoints) must be authenticated using **Laravel Sanctum**.

1. Obtain a token by posting credentials to `/api/login`.
2. Include the token in the `Authorization` header of subsequent requests:
   ```http
   Authorization: Bearer {your-token-here}
   ```

## Base URL

In development: `http://localhost:8000/api/v1`

## Key Endpoints

### 🏨 Properties & Rooms
- `GET /api/v1/properties` - List properties for the authenticated tenant.
- `GET /api/v1/rooms` - List available rooms.

### 📅 Bookings
- `POST /api/v1/bookings` - Create a new reservation.
- `GET /api/v1/bookings/{id}` - Retrieve booking details.

### 👥 Guests
- `GET /api/v1/guests` - List registered guests.

## Rate Limiting

The API is rate-limited to 60 requests per minute by default. If you exceed this limit, the API will respond with a `429 Too Many Requests` status code.
