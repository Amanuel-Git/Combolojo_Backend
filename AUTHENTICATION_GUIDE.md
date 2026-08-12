# Authentication & Role-Based Authorization System

## Overview

This document outlines the complete authentication and role-based authorization system for the Combolojo application.

## Architecture

### User Roles

The system supports three main user roles:

1. **Admin** - Full system access to manage all users, venues, events, bookings, and games
2. **Owner** - Property owner who can create and manage their own venues and view bookings
3. **User** - Regular user who can browse venues, book venues, create/join events and games

### Database Structure

#### Users Table
- `id` - Primary key
- `name` - User full name
- `email` - Unique email address
- `phone_number` - Unique phone number
- `phone_country_code` - Country code for phone
- `phone_country_iso` - ISO code for country
- `password` - Hashed password
- `role` - User role (`user`, `owner`, `admin`) - Default: `user`
- `email_verified_at` - Email verification timestamp
- `phone_verified_at` - Phone verification timestamp
- `otp_code` - One-time password for authentication
- `otp_expires_at` - OTP expiration timestamp
- `otp_attempts` - Failed OTP attempts counter
- `otp_last_attempt_at` - Last OTP attempt timestamp
- `created_at`, `updated_at`, `deleted_at` - Timestamps

#### Venues Table
- `id` - Primary key
- `name` - Venue name
- `description` - Venue description
- `location` - Venue location address
- `latitude`, `longitude` - GPS coordinates
- `capacity` - Maximum capacity
- `price_per_hour` - Hourly rental price
- `owner_id` - Foreign key to users (owner)
- `image_url` - Image URL
- `is_active` - Active status
- `created_at`, `updated_at`, `deleted_at` - Timestamps

#### Bookings Table
- `id` - Primary key
- `venue_id` - Foreign key to venues
- `user_id` - Foreign key to users
- `start_time` - Booking start time
- `end_time` - Booking end time
- `status` - Booking status (`pending`, `confirmed`, `cancelled`, `completed`)
- `total_price` - Total booking price
- `notes` - Additional notes
- `created_at`, `updated_at`, `deleted_at` - Timestamps

#### Events Table
- `id` - Primary key
- `name` - Event name
- `description` - Event description
- `start_date` - Event start datetime
- `end_date` - Event end datetime
- `location` - Event location
- `organizer_id` - Foreign key to users (organizer)
- `capacity` - Maximum participants
- `image_url` - Image URL
- `is_active` - Active status
- `created_at`, `updated_at`, `deleted_at` - Timestamps

#### Event Participants Table (Many-to-Many)
- `id` - Primary key
- `event_id` - Foreign key to events
- `user_id` - Foreign key to users
- `created_at`, `updated_at` - Timestamps
- **Unique constraint**: `(event_id, user_id)`

#### Games Table
- `id` - Primary key
- `name` - Game name
- `description` - Game description
- `start_time` - Game start datetime
- `end_time` - Game end datetime
- `venue_id` - Foreign key to venues (optional)
- `organizer_id` - Foreign key to users (organizer)
- `max_players` - Maximum players allowed
- `image_url` - Image URL
- `sport_type` - Type of sport
- `is_active` - Active status
- `created_at`, `updated_at`, `deleted_at` - Timestamps

#### Game Players Table (Many-to-Many)
- `id` - Primary key
- `game_id` - Foreign key to games
- `user_id` - Foreign key to users
- `created_at`, `updated_at` - Timestamps
- **Unique constraint**: `(game_id, user_id)`

## Authentication Flow

### 1. Registration
**Endpoint**: `POST /api/auth/register`
- User provides email and phone number
- System sends OTP to email
- OTP valid for 10 minutes

### 2. OTP Verification
**Endpoint**: `POST /api/auth/verify-otp`
- User submits email and 6-digit OTP
- Maximum 5 failed attempts per 30-minute window
- Returns authentication token (Sanctum)

### 3. Profile Completion
**Endpoint**: `POST /api/auth/complete-profile` (after OTP verification)
- User sets name and password
- Account becomes fully active

### 4. Login
**Endpoint**: `POST /api/auth/login`
- Email and password authentication
- Returns token and user info with `redirect_url` based on role:
  - Admin → `/admin/dashboard`
  - Owner → `/owner/dashboard`
  - User → `/user/dashboard`

### 5. Logout
**Endpoint**: `POST /api/auth/logout`
- Requires authentication
- Invalidates current token

### 6. Get Current User
**Endpoint**: `GET /api/auth/me`
- Requires authentication
- Returns full user profile with role info

## Authorization Middleware

### Middleware Stack

1. **AuthenticateMiddleware** - Ensures user is authenticated
2. **AdminMiddleware** - Ensures user has admin role
3. **OwnerMiddleware** - Ensures user has owner role
4. **UserMiddleware** - Ensures user has user role
5. **RoleMiddleware** - Flexible role checking (usage: `middleware('role:admin,owner')`)

### Middleware Registration

All middleware registered in `app/Http/Kernel.php`:
```php
protected $middlewareAliases = [
    'auth' => \App\Http\Middleware\Authenticate::class,
    'admin' => \App\Http\Middleware\AdminMiddleware::class,
    'owner' => \App\Http\Middleware\OwnerMiddleware::class,
    'user' => \App\Http\Middleware\UserMiddleware::class,
    'auth.required' => \App\Http\Middleware\AuthenticateMiddleware::class,
    'role' => \App\Http\Middleware\RoleMiddleware::class,
];
```

## Authorization Policies

Authorization policies define what actions users can perform on resources.

### VenuePolicy
- **view** - Anyone can view active venues
- **create** - Only owners and admins can create venues
- **update** - Only the owner or admin can update
- **delete** - Only the owner or admin can delete
- **restore** - Only the owner or admin can restore
- **forceDelete** - Only admin can permanently delete

### EventPolicy
- **view** - Anyone can view active events
- **create** - Any authenticated user can create events
- **update** - Only organizer or admin can update
- **delete** - Only organizer or admin can delete
- **join** - Users can join if active, not full, and not the organizer
- **leave** - Users can leave if they've joined and aren't the organizer

### BookingPolicy
- **view** - User, venue owner, or admin can view
- **create** - Any authenticated user can create bookings
- **update** - Only the user who made the booking can update (if pending)
- **cancel** - Booking user, venue owner, or admin can cancel
- **confirm** - Venue owner or admin can confirm pending bookings
- **delete** - Only admin can delete bookings

### GamePolicy
- **view** - Anyone can view active games
- **create** - Any authenticated user can create games
- **update** - Only organizer or admin can update
- **delete** - Only organizer or admin can delete
- **join** - Users can join if active, not full, and not the organizer
- **leave** - Users can leave if they've joined and aren't the organizer

## API Routes Structure

### Public Routes (No Authentication)

```
GET    /api/venues              - List active venues
GET    /api/venues/{id}         - View venue details
GET    /api/events              - List active events
GET    /api/events/{id}         - View event details
GET    /api/games               - List active games
GET    /api/games/{id}          - View game details

POST   /api/auth/register       - Register user
POST   /api/auth/send-otp       - Send OTP
POST   /api/auth/verify-otp     - Verify OTP
POST   /api/auth/login          - Login user
```

### Protected Routes (Authentication Required)

#### Authentication Routes
```
POST   /api/auth/logout         - Logout user (auth)
GET    /api/auth/me             - Get current user (auth)
POST   /api/auth/complete-profile - Complete profile (auth)
```

#### Admin Routes `/api/admin/*` (Admin Only)
```
GET    /api/admin/dashboard           - Admin dashboard stats
GET    /api/admin/users               - List all users
GET    /api/admin/users/{id}          - Get user details
PUT    /api/admin/users/{id}/role     - Update user role
GET    /api/admin/venues              - List all venues
POST   /api/admin/venues              - Create venue
PUT    /api/admin/venues/{id}         - Update venue
DELETE /api/admin/venues/{id}         - Delete venue
GET    /api/admin/bookings            - List all bookings
POST   /api/admin/bookings/{id}/confirm - Confirm booking
POST   /api/admin/bookings/{id}/cancel  - Cancel booking
DELETE /api/admin/bookings/{id}       - Delete booking
POST   /api/admin/events              - Create event
PUT    /api/admin/events/{id}         - Update event
DELETE /api/admin/events/{id}         - Delete event
POST   /api/admin/games               - Create game
PUT    /api/admin/games/{id}          - Update game
DELETE /api/admin/games/{id}          - Delete game
```

#### Owner Routes `/api/owner/*` (Owner Only)
```
GET    /api/owner/dashboard       - Owner dashboard stats
GET    /api/owner/venues          - List owner's venues
POST   /api/owner/venues          - Create venue
PUT    /api/owner/venues/{id}     - Update venue
DELETE /api/owner/venues/{id}     - Delete venue
GET    /api/owner/bookings        - List bookings for owner's venues
POST   /api/owner/bookings/{id}/confirm - Confirm booking
POST   /api/owner/bookings/{id}/cancel  - Cancel booking
```

#### User Routes `/api/user/*` (User Only)
```
GET    /api/user/dashboard        - User dashboard stats
GET    /api/user/bookings         - List user's bookings
POST   /api/user/bookings         - Create booking
GET    /api/user/bookings/{id}    - Get booking details
PUT    /api/user/bookings/{id}    - Update booking
POST   /api/user/bookings/{id}/cancel - Cancel booking
GET    /api/user/events           - List user's events
POST   /api/user/events           - Create event
PUT    /api/user/events/{id}      - Update event
DELETE /api/user/events/{id}      - Delete event
GET    /api/user/games            - List user's games
POST   /api/user/games            - Create game
PUT    /api/user/games/{id}       - Update game
DELETE /api/user/games/{id}       - Delete game
```

#### Authenticated User Routes (Any Authenticated User)
```
POST   /api/events/{id}/join      - Join an event
POST   /api/events/{id}/leave     - Leave an event
GET    /api/my-events             - Get my events
POST   /api/games/{id}/join       - Join a game
POST   /api/games/{id}/leave      - Leave a game
GET    /api/my-games              - Get my games
GET    /api/bookings              - Get my bookings
POST   /api/bookings              - Create booking
GET    /api/bookings/{id}         - Get booking details
PUT    /api/bookings/{id}         - Update booking
POST   /api/bookings/{id}/cancel  - Cancel booking
GET    /api/my-venues             - Get my venues (owners)
```

## Security Implementation

### Frontend vs Backend Authorization

- **Frontend**: Hide unauthorized menus and actions (UX)
- **Backend**: All authorization is enforced on the server (Security)

Every API endpoint verifies:
1. User is authenticated (has valid token)
2. User has required role (if role-protected)
3. User has permission to perform action (via policies)

### Token Management

- Uses Laravel Sanctum for token authentication
- Tokens created on successful login/OTP verification
- Tokens invalidated on logout
- Tokens can be revoked programmatically

### Password Security

- Passwords hashed with bcrypt
- Minimum 8 characters required
- Password confirmation required on setup

### OTP Security

- 6-digit OTP generated randomly
- OTP valid for 10 minutes
- Maximum 5 failed attempts per 30-minute window
- Prevents brute force attacks

## Key Models & Methods

### User Model
```php
$user->isAdmin()           // Check if admin
$user->isOwner()           // Check if owner
$user->isUser()            // Check if regular user
$user->isPhoneVerified()   // Check phone verification
$user->isEmailVerified()   // Check email verification
$user->isProfileComplete() // Check profile completion
```

### Venue Model
```php
$venue->owner()            // Get owner (User)
$venue->bookings()         // Get all bookings
$venue->isOwnedBy($user)   // Check if user owns venue
$venue->isAvailable($start, $end) // Check availability
```

### Event Model
```php
$event->organizer()        // Get organizer (User)
$event->participants()     // Get all participants
$event->isOrganizedBy($user) // Check if user organized
$event->isFull()          // Check if event is full
$event->hasUserJoined($user) // Check if user joined
```

### Booking Model
```php
$booking->venue()          // Get associated venue
$booking->user()           // Get booking user
$booking->isOwnedBy($user) // Check if user owns booking
$booking->getStatus()      // Get booking status
$booking->calculatePrice() // Calculate total price
```

### Game Model
```php
$game->venue()             // Get associated venue
$game->organizer()         // Get organizer (User)
$game->players()           // Get all players
$game->isOrganizedBy($user) // Check if user organized
$game->isFull()           // Check if game is full
$game->hasUserJoined($user) // Check if user joined
```

## Error Responses

### Unauthenticated (401)
```json
{
    "success": false,
    "message": "Unauthenticated. Please login to continue.",
    "error": "Unauthenticated",
    "redirect_url": "/login"
}
```

### Insufficient Permissions (403)
```json
{
    "success": false,
    "message": "Admin access required to perform this action.",
    "error": "Insufficient permissions",
    "data": {
        "your_role": "user",
        "required_role": "admin"
    }
}
```

### Not Found (404)
```json
{
    "success": false,
    "message": "Resource not found"
}
```

### Validation Error (422)
```json
{
    "success": false,
    "message": "Validation failed",
    "errors": {
        "field_name": ["Error message"]
    }
}
```

## Database Migrations

Run migrations in order:
```bash
php artisan migrate
```

Migrations created:
- `2026_08_06_000001_create_venues_table.php`
- `2026_08_06_000002_create_events_table.php`
- `2026_08_06_000003_create_event_participants_table.php`
- `2026_08_06_000004_create_bookings_table.php`
- `2026_08_06_000005_create_games_table.php`
- `2026_08_06_000006_create_game_players_table.php`

## Frontend Integration Tips

### Handling Redirects After Login

The login endpoint returns a `redirect_url` based on user role:

```javascript
// Frontend code
const response = await fetch('/api/auth/login', {...});
const data = await response.json();

if (data.success) {
    // Store token
    localStorage.setItem('token', data.token);
    // Redirect based on role
    window.location.href = data.redirect_url; // /admin/dashboard, /owner/dashboard, or /user/dashboard
}
```

### Making Authenticated Requests

```javascript
// Add token to all API requests
const headers = {
    'Authorization': `Bearer ${localStorage.getItem('token')}`,
    'Content-Type': 'application/json'
};

fetch('/api/user/bookings', { headers });
```

### Handling Unauthorized Access

When user tries to access unauthorized resource:

```javascript
if (response.status === 403) {
    // Show permission denied message
    // Redirect to dashboard appropriate for their role
}

if (response.status === 401) {
    // Token expired or invalid
    // Clear localStorage and redirect to login
    localStorage.removeItem('token');
    window.location.href = '/login';
}
```

### Check User Permissions in Frontend

```javascript
const user = response.data.user;

if (user.isAdmin) {
    // Show admin menu
}

if (user.isOwner) {
    // Show owner menu
}

if (user.isUser) {
    // Show user menu
}
```

## Testing

### Test Admin Access
```bash
# Create user with admin role
php artisan tinker
>>> $user = User::first();
>>> $user->role = 'admin';
>>> $user->save();

# Make request with token
GET /api/admin/dashboard
Authorization: Bearer {token}
```

### Test Owner Access
```bash
# Test creating venue as owner
POST /api/owner/venues
Authorization: Bearer {owner_token}
Content-Type: application/json

{
    "name": "Sports Court",
    "location": "Downtown",
    "capacity": 100,
    "price_per_hour": 50.00
}
```

### Test User Access
```bash
# Test creating booking as user
POST /api/user/bookings
Authorization: Bearer {user_token}
Content-Type: application/json

{
    "venue_id": 1,
    "start_time": "2026-08-15 10:00:00",
    "end_time": "2026-08-15 12:00:00"
}
```

## Common Issues & Solutions

### Issue: User can access admin routes
- **Check**: Verify user role in database
- **Fix**: Update middleware to ensure role checking

### Issue: Bookings showing for wrong user
- **Check**: Verify booking creation includes `user_id`
- **Fix**: Ensure controller sets `user_id` from `$request->user()->id`

### Issue: Token not working
- **Check**: Verify Sanctum is installed and configured
- **Check**: Ensure token is passed in Authorization header
- **Fix**: Re-create token or check token expiration

### Issue: CORS errors
- **Check**: Verify CorsMiddleware is applied
- **Check**: Check CORS configuration in config/cors.php
- **Fix**: Ensure frontend URL is in allowed origins

## Next Steps

1. Run migrations: `php artisan migrate`
2. Test authentication endpoints
3. Create test users with different roles
4. Implement frontend authentication flow
5. Set up frontend routing based on user role
6. Test all protected endpoints
7. Implement real-time notifications (optional)
8. Add activity logging (optional)
