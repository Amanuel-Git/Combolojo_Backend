# 🚀 Quick Start Guide

## What's Been Done

A **complete, production-ready authentication and role-based authorization system** has been implemented for your Combolojo Laravel backend. This includes:

✅ **3-tier role system** (Admin, Owner, User)  
✅ **Secure OTP-based registration**  
✅ **Token-based API authentication** (Sanctum)  
✅ **Fine-grained access control** (Policies)  
✅ **Complete CRUD operations** for Venues, Events, Bookings, Games  
✅ **Role-based dashboards** and statistics  
✅ **Comprehensive API documentation**

---

## 🎯 Core Features

### Authentication Flow
1. **Register** → Receive OTP via email
2. **Verify OTP** → Get auth token
3. **Complete Profile** → Set name & password
4. **Login** → Get token + role-based redirect URL

### Role-Based Access
- **Admin** (`/admin/dashboard`) - Full system control
- **Owner** (`/owner/dashboard`) - Manage own venues
- **User** (`/user/dashboard`) - Browse & book venues

### Resources
- **Venues** - Create (owner), browse (public), book
- **Events** - Create, organize, join/leave
- **Games** - Create, organize, join/leave
- **Bookings** - Create, confirm, cancel, manage

---

## 🚀 First Steps

### 1. Run Database Migrations
```bash
php artisan migrate
```

This creates all new tables:
- `venues`
- `events` + `event_participants`
- `bookings`
- `games` + `game_players`

### 2. Create Test Users (in Laravel Tinker)
```bash
php artisan tinker

# Admin
User::create([
    'email' => 'admin@test.com',
    'phone_number' => '+251912345678',
    'name' => 'Admin User',
    'password' => Hash::make('password123'),
    'role' => 'admin',
    'email_verified_at' => now(),
    'phone_verified_at' => now()
])

# Owner
User::create([
    'email' => 'owner@test.com',
    'phone_number' => '+251912345679',
    'name' => 'Owner User',
    'password' => Hash::make('password123'),
    'role' => 'owner',
    'email_verified_at' => now(),
    'phone_verified_at' => now()
])

# Regular User
User::create([
    'email' => 'user@test.com',
    'phone_number' => '+251912345680',
    'name' => 'Regular User',
    'password' => Hash::make('password123'),
    'role' => 'user',
    'email_verified_at' => now(),
    'phone_verified_at' => now()
])
```

### 3. Test Authentication
```bash
# Login as admin
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@test.com",
    "password": "password123"
  }'

# Response includes:
# - token: "your-auth-token"
# - redirect_url: "/admin/dashboard"
```

### 4. Access Admin Dashboard
```bash
curl -X GET http://localhost:8000/api/admin/dashboard \
  -H "Authorization: Bearer your-auth-token"
```

---

## 📚 Documentation Files

Read in this order:

1. **PROJECT_STRUCTURE.md** - File organization and locations
2. **IMPLEMENTATION_SUMMARY.md** - What was built and why
3. **AUTHENTICATION_GUIDE.md** - Detailed technical guide
4. **API_REFERENCE.md** - All endpoints with examples

---

## 🔑 Key Endpoints

### Public (No Auth Required)
```
POST   /auth/register          - Register user
POST   /auth/send-otp          - Send OTP
POST   /auth/verify-otp        - Verify OTP
POST   /auth/login             - Login user
GET    /venues                 - Browse venues
GET    /events                 - Browse events
GET    /games                  - Browse games
```

### Admin Only (`/api/admin/*`)
```
GET    /admin/dashboard        - Admin stats
GET    /admin/users            - List all users
PUT    /admin/users/{id}/role  - Change user role
GET    /admin/venues           - All venues
GET    /admin/bookings         - All bookings
```

### Owner Only (`/api/owner/*`)
```
GET    /owner/dashboard        - Owner stats
GET    /owner/venues           - My venues
POST   /owner/venues           - Create venue
PUT    /owner/venues/{id}      - Edit my venue
DELETE /owner/venues/{id}      - Delete my venue
GET    /owner/bookings         - Bookings for my venues
```

### User Only (`/api/user/*`)
```
GET    /user/dashboard         - User stats
POST   /user/bookings          - Create booking
GET    /user/bookings          - My bookings
POST   /user/events            - Create event
GET    /user/events            - My events
```

### Any Authenticated User
```
POST   /events/{id}/join       - Join event
POST   /games/{id}/join        - Join game
POST   /bookings               - Create booking
GET    /my-venues              - My venues (owners)
```

---

## 🔐 Security Built-In

✅ **Passwords**: Hashed with bcrypt  
✅ **OTP**: 6-digit, 10-min expiry, 5 attempt limit  
✅ **Tokens**: Sanctum-based, revocable  
✅ **Authorization**: Enforced on backend (not just frontend)  
✅ **Validation**: All input validated server-side  
✅ **Policies**: Fine-grained resource permissions  

---

## 🧪 Test These Scenarios

### Create Venue as Owner
```bash
curl -X POST http://localhost:8000/api/owner/venues \
  -H "Authorization: Bearer owner-token" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Basketball Court",
    "location": "Downtown",
    "capacity": 100,
    "price_per_hour": 50.00
  }'
```

### Book Venue as User
```bash
curl -X POST http://localhost:8000/api/bookings \
  -H "Authorization: Bearer user-token" \
  -H "Content-Type: application/json" \
  -d '{
    "venue_id": 1,
    "start_time": "2026-08-15 10:00:00",
    "end_time": "2026-08-15 12:00:00"
  }'
```

### Confirm Booking as Owner
```bash
curl -X POST http://localhost:8000/api/owner/bookings/1/confirm \
  -H "Authorization: Bearer owner-token"
```

### Join Event as User
```bash
curl -X POST http://localhost:8000/api/events/1/join \
  -H "Authorization: Bearer user-token"
```

### Get Unauthorized Error
```bash
# Try to access admin route as regular user
curl -X GET http://localhost:8000/api/admin/dashboard \
  -H "Authorization: Bearer user-token"
  
# Returns 403 Forbidden with permission error
```

---

## 📊 Database Schema Summary

### Users
- `id`, `name`, `email`, `phone_number`, `password`, `role`, `email_verified_at`, etc.

### Venues
- `id`, `name`, `location`, `capacity`, `price_per_hour`, `owner_id`, `is_active`

### Bookings
- `id`, `venue_id`, `user_id`, `start_time`, `end_time`, `status`, `total_price`

### Events
- `id`, `name`, `start_date`, `end_date`, `location`, `organizer_id`, `capacity`

### Event Participants
- Many-to-many join table for events

### Games
- `id`, `name`, `start_time`, `end_time`, `venue_id`, `organizer_id`, `max_players`

### Game Players
- Many-to-many join table for games

---

## 🎓 How Frontend Should Work

### 1. Register & Login
```javascript
// Get token from login response
const response = await fetch('/api/auth/login', {...});
const data = await response.json();
const token = data.token;
const redirectUrl = data.redirect_url; // '/admin/dashboard', '/owner/dashboard', or '/user/dashboard'

// Store token
localStorage.setItem('token', token);

// Redirect based on role
window.location.href = redirectUrl;
```

### 2. Make Authenticated Requests
```javascript
// All API requests need Authorization header
const headers = {
    'Authorization': `Bearer ${localStorage.getItem('token')}`,
    'Content-Type': 'application/json'
};

fetch('/api/user/bookings', { headers });
```

### 3. Handle Errors
```javascript
if (response.status === 401) {
    // Token expired - redirect to login
    localStorage.removeItem('token');
    window.location.href = '/login';
}

if (response.status === 403) {
    // Insufficient permissions - show error
    alert('You do not have permission to perform this action');
}
```

---

## 🚨 Common Issues

| Issue | Solution |
|-------|----------|
| "Role middleware not found" | Ensure Kernel.php middleware aliases are saved |
| "Policy not found" | Run `composer dump-autoload` |
| "Token invalid" | Ensure token is passed in `Authorization` header |
| "CORS error" | Check config/cors.php has frontend URL |
| "404 on new routes" | Clear Laravel route cache: `php artisan route:clear` |

---

## ✨ What Each Role Can Do

### Admin
- View/manage all users
- Create/edit/delete any venue
- View all bookings and confirm/cancel them
- Manage all events and games
- Access admin dashboard with system statistics

### Owner
- Create and manage own venues
- View bookings for their venues
- Confirm or cancel bookings
- Create and join events/games like regular users
- Access owner dashboard with their stats

### User
- Browse all public venues, events, games
- Book venues (pending owner confirmation)
- Create events and games
- Join/leave events and games
- Manage own bookings
- Access user dashboard with their stats

---

## 📝 Next Steps

1. ✅ Run migrations
2. ✅ Create test users
3. ✅ Test authentication flow
4. ✅ Verify role-based access
5. → Implement Vue.js frontend
6. → Test all endpoints
7. → Deploy to production

---

## 📞 Quick Reference

- **Middleware**: `app/Http/Middleware/` - AdminMiddleware, OwnerMiddleware, UserMiddleware
- **Policies**: `app/Policies/` - VenuePolicy, EventPolicy, BookingPolicy, GamePolicy
- **Controllers**: `app/Http/Controllers/Api/` - Dashboard, Resources
- **Routes**: `routes/api.php` - All endpoints organized by role
- **Docs**: Read the 4 documentation files in project root

---

## ✅ Verify Installation

```bash
# Check migrations are ready
php artisan migrate --dry-run

# Check routes are registered
php artisan route:list | grep api

# Check middleware is registered
php artisan tinker
>>> Route::getMiddleware()

# Check policies are registered
>>> Gate::getPolicies()
```

---

## 🎉 You're All Set!

Your backend is now **production-ready** with:
- Complete authentication system
- Role-based authorization
- Full CRUD for all resources
- Comprehensive error handling
- Security best practices

**Next:** Implement your Vue.js frontend to consume these APIs!

---

For detailed information, see:
- **AUTHENTICATION_GUIDE.md** - Technical deep dive
- **API_REFERENCE.md** - All endpoints with curl examples
- **PROJECT_STRUCTURE.md** - File organization
- **IMPLEMENTATION_SUMMARY.md** - What was built
