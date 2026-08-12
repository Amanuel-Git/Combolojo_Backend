# API Endpoints Quick Reference

## Base URL
```
/api
```

## Authentication Endpoints

### Register / Send OTP
```
POST /auth/register
POST /auth/send-otp
```
Body:
```json
{
    "email": "user@example.com",
    "phone": "+251912345678",
    "countryCode": "+251",
    "countryIso": "ET"
}
```

### Verify OTP
```
POST /auth/verify-otp
```
Body:
```json
{
    "email": "user@example.com",
    "otp": "123456"
}
```

### Complete Profile (after OTP verification)
```
POST /auth/complete-profile
Authorization: Bearer {token}
```
Body:
```json
{
    "name": "John Doe",
    "password": "password123",
    "password_confirmation": "password123"
}
```

### Login
```
POST /auth/login
```
Body:
```json
{
    "email": "user@example.com",
    "password": "password123"
}
```

### Get Current User
```
GET /auth/me
Authorization: Bearer {token}
```

### Logout
```
POST /auth/logout
Authorization: Bearer {token}
```

---

## Venue Endpoints

### List Venues (Public)
```
GET /venues
GET /venues?page=1&per_page=15
```

### View Venue Details (Public)
```
GET /venues/{id}
```

### Get My Venues (Owner)
```
GET /my-venues
Authorization: Bearer {token}
```

### Create Venue (Owner/Admin)
```
POST /owner/venues
Authorization: Bearer {token}
```
or
```
POST /admin/venues
Authorization: Bearer {token}
```
Body:
```json
{
    "name": "Sports Hall",
    "description": "Indoor sports facility",
    "location": "Downtown",
    "latitude": 9.0320,
    "longitude": 38.7469,
    "capacity": 100,
    "price_per_hour": 50.00,
    "image_url": "https://example.com/image.jpg",
    "is_active": true
}
```

### Update Venue (Owner/Admin)
```
PUT /owner/venues/{id}
Authorization: Bearer {token}
```
or
```
PUT /admin/venues/{id}
Authorization: Bearer {token}
```

### Delete Venue (Owner/Admin)
```
DELETE /owner/venues/{id}
Authorization: Bearer {token}
```
or
```
DELETE /admin/venues/{id}
Authorization: Bearer {token}
```

---

## Booking Endpoints

### Get My Bookings (User)
```
GET /user/bookings
Authorization: Bearer {token}
```
or
```
GET /bookings
Authorization: Bearer {token}
```

### View Booking Details (User/Owner/Admin)
```
GET /bookings/{id}
Authorization: Bearer {token}
```

### Create Booking (User)
```
POST /user/bookings
Authorization: Bearer {token}
```
or
```
POST /bookings
Authorization: Bearer {token}
```
Body:
```json
{
    "venue_id": 1,
    "start_time": "2026-08-15 10:00:00",
    "end_time": "2026-08-15 12:00:00",
    "notes": "Need for sports event"
}
```

### Update Booking (User - if pending)
```
PUT /user/bookings/{id}
Authorization: Bearer {token}
```
or
```
PUT /bookings/{id}
Authorization: Bearer {token}
```

### Cancel Booking (User/Owner/Admin)
```
POST /bookings/{id}/cancel
Authorization: Bearer {token}
```

### Confirm Booking (Owner of venue/Admin)
```
POST /admin/bookings/{id}/confirm
Authorization: Bearer {token}
```
or
```
POST /owner/bookings/{id}/confirm
Authorization: Bearer {token}
```

### Delete Booking (Admin only)
```
DELETE /admin/bookings/{id}
Authorization: Bearer {token}
```

---

## Event Endpoints

### List Events (Public)
```
GET /events
GET /events?page=1&per_page=15
```

### View Event Details (Public)
```
GET /events/{id}
```

### Get My Events (User)
```
GET /user/events
Authorization: Bearer {token}
```
or
```
GET /my-events
Authorization: Bearer {token}
```

### Create Event (Any Authenticated User)
```
POST /events
Authorization: Bearer {token}
```
or
```
POST /user/events
Authorization: Bearer {token}
```
Body:
```json
{
    "name": "Basketball Tournament",
    "description": "Annual basketball championship",
    "start_date": "2026-08-20 09:00:00",
    "end_date": "2026-08-22 18:00:00",
    "location": "Downtown Sports Center",
    "capacity": 50,
    "image_url": "https://example.com/event.jpg",
    "is_active": true
}
```

### Update Event (Organizer/Admin)
```
PUT /events/{id}
Authorization: Bearer {token}
```
or
```
PUT /user/events/{id}
Authorization: Bearer {token}
```
or
```
PUT /admin/events/{id}
Authorization: Bearer {token}
```

### Delete Event (Organizer/Admin)
```
DELETE /events/{id}
Authorization: Bearer {token}
```
or
```
DELETE /user/events/{id}
Authorization: Bearer {token}
```
or
```
DELETE /admin/events/{id}
Authorization: Bearer {token}
```

### Join Event (User)
```
POST /events/{id}/join
Authorization: Bearer {token}
```

### Leave Event (User)
```
POST /events/{id}/leave
Authorization: Bearer {token}
```

---

## Game Endpoints

### List Games (Public)
```
GET /games
GET /games?page=1&per_page=15
```

### View Game Details (Public)
```
GET /games/{id}
```

### Get My Games (User)
```
GET /user/games
Authorization: Bearer {token}
```
or
```
GET /my-games
Authorization: Bearer {token}
```

### Create Game (Any Authenticated User)
```
POST /games
Authorization: Bearer {token}
```
or
```
POST /user/games
Authorization: Bearer {token}
```
Body:
```json
{
    "name": "Weekend Soccer",
    "description": "Casual soccer game",
    "start_time": "2026-08-18 17:00:00",
    "end_time": "2026-08-18 19:00:00",
    "venue_id": 1,
    "max_players": 10,
    "image_url": "https://example.com/game.jpg",
    "sport_type": "Football",
    "is_active": true
}
```

### Update Game (Organizer/Admin)
```
PUT /games/{id}
Authorization: Bearer {token}
```
or
```
PUT /user/games/{id}
Authorization: Bearer {token}
```
or
```
PUT /admin/games/{id}
Authorization: Bearer {token}
```

### Delete Game (Organizer/Admin)
```
DELETE /games/{id}
Authorization: Bearer {token}
```
or
```
DELETE /user/games/{id}
Authorization: Bearer {token}
```
or
```
DELETE /admin/games/{id}
Authorization: Bearer {token}
```

### Join Game (User)
```
POST /games/{id}/join
Authorization: Bearer {token}
```

### Leave Game (User)
```
POST /games/{id}/leave
Authorization: Bearer {token}
```

---

## Dashboard Endpoints

### Admin Dashboard
```
GET /admin/dashboard
Authorization: Bearer {token}
```

### Owner Dashboard
```
GET /owner/dashboard
Authorization: Bearer {token}
```

### User Dashboard
```
GET /user/dashboard
Authorization: Bearer {token}
```

### Admin: List All Users
```
GET /admin/users
Authorization: Bearer {token}
```

### Admin: Get User Details
```
GET /admin/users/{id}
Authorization: Bearer {token}
```

### Admin: Update User Role
```
PUT /admin/users/{id}/role
Authorization: Bearer {token}
```
Body:
```json
{
    "role": "owner"
}
```

### Admin: List All Venues
```
GET /admin/venues
Authorization: Bearer {token}
```

### Admin: List All Bookings
```
GET /admin/bookings
Authorization: Bearer {token}
```

### Owner: List Owner's Bookings
```
GET /owner/bookings
Authorization: Bearer {token}
```

---

## Response Format

### Success Response
```json
{
    "success": true,
    "message": "Operation completed successfully",
    "data": {
        // Response data
    }
}
```

### Error Response
```json
{
    "success": false,
    "message": "Error message",
    "error": "Error type"
}
```

### Paginated Response
```json
{
    "success": true,
    "data": {
        "data": [...],
        "current_page": 1,
        "from": 1,
        "to": 15,
        "total": 100,
        "per_page": 15,
        "last_page": 7,
        "path": "/api/venues"
    }
}
```

---

## HTTP Status Codes

- **200** - OK (Successful GET, PUT, PATCH)
- **201** - Created (Successful POST)
- **204** - No Content (Successful DELETE)
- **400** - Bad Request (Invalid data)
- **401** - Unauthorized (No/Invalid token)
- **403** - Forbidden (Insufficient permissions)
- **404** - Not Found (Resource doesn't exist)
- **409** - Conflict (Resource conflict, e.g., venue not available)
- **422** - Unprocessable Entity (Validation errors)
- **429** - Too Many Requests (Rate limit exceeded)
- **500** - Internal Server Error

---

## Examples

### Complete Authentication Flow

#### 1. Register
```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "email": "user@example.com",
    "phone": "+251912345678",
    "countryCode": "+251",
    "countryIso": "ET"
  }'
```

#### 2. Verify OTP (check email for OTP)
```bash
curl -X POST http://localhost:8000/api/auth/verify-otp \
  -H "Content-Type: application/json" \
  -d '{
    "email": "user@example.com",
    "otp": "123456"
  }'
```

#### 3. Complete Profile (use token from step 2)
```bash
curl -X POST http://localhost:8000/api/auth/complete-profile \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{
    "name": "John Doe",
    "password": "password123",
    "password_confirmation": "password123"
  }'
```

#### 4. Login
```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "user@example.com",
    "password": "password123"
  }'
```

#### 5. Get Current User
```bash
curl -X GET http://localhost:8000/api/auth/me \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

#### 6. Create Booking
```bash
curl -X POST http://localhost:8000/api/bookings \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{
    "venue_id": 1,
    "start_time": "2026-08-15 10:00:00",
    "end_time": "2026-08-15 12:00:00",
    "notes": "Sports event"
  }'
```

---

## Important Notes

1. **Authentication**: All protected endpoints require `Authorization: Bearer {token}` header
2. **Role-based Access**: Routes under `/admin/*`, `/owner/*`, and `/user/*` are restricted by role
3. **Pagination**: Default 15 items per page, use `?page=X&per_page=Y` to customize
4. **Time Format**: All times must be in `Y-m-d H:i:s` format (e.g., `2026-08-15 10:00:00`)
5. **Validation**: Refer to Form Request classes for validation rules
6. **Backend Authorization**: All authorization is enforced on the backend, not just frontend
