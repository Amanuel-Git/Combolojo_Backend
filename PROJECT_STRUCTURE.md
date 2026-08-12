# Project Structure Overview

## Complete File Organization

```
combolojo/
│
├── 📄 IMPLEMENTATION_SUMMARY.md        ← Read this first!
├── 📄 AUTHENTICATION_GUIDE.md          ← Detailed implementation guide
├── 📄 API_REFERENCE.md                 ← Quick API reference
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Api/
│   │   │       ├── Auth/
│   │   │       │   └── AuthController.php ✅ (UPDATED)
│   │   │       │       - register() / sendOTP()
│   │   │       │       - verifyOTP()
│   │   │       │       - completeProfile()
│   │   │       │       - login() ← With role-based redirects
│   │   │       │       - logout() ✅ (NEW)
│   │   │       │       - me() ✅ (NEW)
│   │   │       │
│   │   │       ├── Dashboard/ ✅ (NEW)
│   │   │       │   ├── AdminDashboardController.php
│   │   │       │   │   - index() - Dashboard stats
│   │   │       │   │   - users() - List all users
│   │   │       │   │   - userDetail() - User details
│   │   │       │   │   - updateUserRole() - Change user role
│   │   │       │   │   - venues() - All venues
│   │   │       │   │   - bookings() - All bookings
│   │   │       │   │
│   │   │       │   ├── OwnerDashboardController.php
│   │   │       │   │   - index() - Owner dashboard stats
│   │   │       │   │   - venues() - Owner's venues
│   │   │       │   │   - bookings() - Bookings for owner's venues
│   │   │       │   │
│   │   │       │   └── UserDashboardController.php
│   │   │       │       - index() - User dashboard stats
│   │   │       │       - bookings() - User's bookings
│   │   │       │       - events() - User's events
│   │   │       │       - games() - User's games
│   │   │       │
│   │   │       └── Resources/ ✅ (NEW)
│   │   │           ├── VenueController.php
│   │   │           │   - index() - List public venues
│   │   │           │   - show() - View venue
│   │   │           │   - store() - Create venue (owner/admin)
│   │   │           │   - update() - Edit venue (owner/admin)
│   │   │           │   - destroy() - Delete venue (owner/admin)
│   │   │           │   - myVenues() - Owner's venues
│   │   │           │
│   │   │           ├── EventController.php
│   │   │           │   - index() - List public events
│   │   │           │   - show() - View event
│   │   │           │   - store() - Create event
│   │   │           │   - update() - Edit event (organizer/admin)
│   │   │           │   - destroy() - Delete event (organizer/admin)
│   │   │           │   - join() - Join event
│   │   │           │   - leave() - Leave event
│   │   │           │   - myEvents() - User's events
│   │   │           │
│   │   │           ├── BookingController.php
│   │   │           │   - index() - List user's bookings
│   │   │           │   - show() - View booking
│   │   │           │   - store() - Create booking
│   │   │           │   - update() - Edit booking (user if pending)
│   │   │           │   - cancel() - Cancel booking
│   │   │           │   - confirm() - Confirm booking (owner/admin)
│   │   │           │   - destroy() - Delete booking (admin)
│   │   │           │
│   │   │           └── GameController.php
│   │   │               - index() - List public games
│   │   │               - show() - View game
│   │   │               - store() - Create game
│   │   │               - update() - Edit game (organizer/admin)
│   │   │               - destroy() - Delete game (organizer/admin)
│   │   │               - join() - Join game
│   │   │               - leave() - Leave game
│   │   │               - myGames() - User's games
│   │   │
│   │   ├── Middleware/
│   │   │   ├── AdminMiddleware.php ✅ (NEW)
│   │   │   │   - Enforce admin role
│   │   │   │
│   │   │   ├── OwnerMiddleware.php ✅ (NEW)
│   │   │   │   - Enforce owner role
│   │   │   │
│   │   │   ├── UserMiddleware.php ✅ (NEW)
│   │   │   │   - Enforce user role
│   │   │   │
│   │   │   ├── AuthenticateMiddleware.php ✅ (NEW)
│   │   │   │   - Ensure user is authenticated
│   │   │   │
│   │   │   ├── RoleMiddleware.php (EXISTING)
│   │   │   ├── JwtMiddleware.php (EXISTING)
│   │   │   └── PlatformMiddleware.php (EXISTING)
│   │   │
│   │   ├── Requests/ ✅ (NEW)
│   │   │   ├── StoreVenueRequest.php
│   │   │   ├── UpdateVenueRequest.php
│   │   │   ├── StoreEventRequest.php
│   │   │   ├── UpdateEventRequest.php
│   │   │   ├── StoreBookingRequest.php
│   │   │   ├── UpdateBookingRequest.php
│   │   │   ├── StoreGameRequest.php
│   │   │   └── UpdateGameRequest.php
│   │   │
│   │   └── Kernel.php ✅ (UPDATED)
│   │       - Registered all new middleware aliases
│   │
│   ├── Models/
│   │   ├── User.php ✅ (UPDATED)
│   │   │   - Added isOwner()
│   │   │   - Added isPhoneVerified()
│   │   │   - Existing auth methods
│   │   │
│   │   ├── Venue.php ✅ (NEW)
│   │   │   - Relationships: owner, bookings
│   │   │   - Methods: isOwnedBy(), isAvailable()
│   │   │
│   │   ├── Event.php ✅ (NEW)
│   │   │   - Relationships: organizer, participants
│   │   │   - Methods: isOrganizedBy(), isFull(), hasUserJoined()
│   │   │
│   │   ├── Booking.php ✅ (NEW)
│   │   │   - Relationships: venue, user
│   │   │   - Methods: isOwnedBy(), getStatus(), calculatePrice()
│   │   │
│   │   ├── Game.php ✅ (NEW)
│   │   │   - Relationships: venue, organizer, players
│   │   │   - Methods: isOrganizedBy(), isFull(), hasUserJoined()
│   │   │
│   │   └── OtpVerification.php (EXISTING)
│   │
│   └── Policies/ ✅ (NEW)
│       ├── VenuePolicy.php
│       │   - view, create, update, delete, restore, forceDelete
│       │
│       ├── EventPolicy.php
│       │   - view, create, update, delete, join, leave, restore, forceDelete
│       │
│       ├── BookingPolicy.php
│       │   - view, create, update, cancel, confirm, delete
│       │
│       └── GamePolicy.php
│           - view, create, update, delete, join, leave, restore, forceDelete
│
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php (EXISTING)
│   │   ├── 2026_08_06_000001_create_venues_table.php ✅ (NEW)
│   │   ├── 2026_08_06_000002_create_events_table.php ✅ (NEW)
│   │   ├── 2026_08_06_000003_create_event_participants_table.php ✅ (NEW)
│   │   ├── 2026_08_06_000004_create_bookings_table.php ✅ (NEW)
│   │   ├── 2026_08_06_000005_create_games_table.php ✅ (NEW)
│   │   └── 2026_08_06_000006_create_game_players_table.php ✅ (NEW)
│   │
│   ├── factories/
│   │   └── UserFactory.php (EXISTING)
│   │
│   └── seeders/
│       └── DatabaseSeeder.php (EXISTING)
│
├── routes/
│   ├── api.php ✅ (UPDATED - COMPLETE RESTRUCTURE)
│   │   ├── Public Routes
│   │   │   - Auth endpoints
│   │   │   - Venue browsing
│   │   │   - Event browsing
│   │   │   - Game browsing
│   │   │
│   │   └── Protected Routes (auth:sanctum)
│   │       ├── Admin Routes (/api/admin/*)
│   │       ├── Owner Routes (/api/owner/*)
│   │       ├── User Routes (/api/user/*)
│   │       └── Authenticated User Routes
│   │
│   ├── web.php (EXISTING)
│   └── console.php (EXISTING)
│
├── app/
│   └── Providers/
│       ├── AppServiceProvider.php (EXISTING)
│       ├── AuthServiceProvider.php ✅ (NEW)
│       │   - Registers all policies
│       └── RouteServiceProvider.php (EXISTING)
│
├── config/
│   ├── app.php (CHECK)
│   ├── auth.php (CHECK)
│   ├── sanctum.php (CHECK)
│   ├── cors.php (CHECK)
│   └── database.php (EXISTING)
│
└── Documentation Files
    ├── IMPLEMENTATION_SUMMARY.md ✅ (NEW)
    │   - Complete overview of what was built
    │   - File listing and modifications
    │   - Testing checklist
    │   - Next steps
    │
    ├── AUTHENTICATION_GUIDE.md ✅ (NEW)
    │   - Detailed architecture documentation
    │   - Database schema
    │   - Authentication flow
    │   - All route structures
    │   - Authorization policies
    │   - Frontend integration
    │   - Troubleshooting
    │
    └── API_REFERENCE.md ✅ (NEW)
        - Quick endpoint reference
        - Request/response examples
        - cURL examples
        - HTTP status codes
```

---

## 🚀 Quick Start Guide

### Step 1: Review Documentation
```bash
# Start with the summary
cat IMPLEMENTATION_SUMMARY.md

# Then detailed guide
cat AUTHENTICATION_GUIDE.md

# Keep API reference handy
cat API_REFERENCE.md
```

### Step 2: Run Migrations
```bash
php artisan migrate
```

### Step 3: Create Test Data
```bash
php artisan tinker

# Create admin user
User::create([
    'email' => 'admin@test.com',
    'phone_number' => '+251912345678',
    'name' => 'Admin',
    'password' => Hash::make('password123'),
    'role' => 'admin',
    'email_verified_at' => now(),
    'phone_verified_at' => now()
])

# Create owner user
User::create([
    'email' => 'owner@test.com',
    'phone_number' => '+251912345679',
    'name' => 'Owner',
    'password' => Hash::make('password123'),
    'role' => 'owner',
    'email_verified_at' => now(),
    'phone_verified_at' => now()
])

# Create regular user
User::create([
    'email' => 'user@test.com',
    'phone_number' => '+251912345680',
    'name' => 'User',
    'password' => Hash::make('password123'),
    'role' => 'user',
    'email_verified_at' => now(),
    'phone_verified_at' => now()
])
```

### Step 4: Test Endpoints
See API_REFERENCE.md for complete cURL examples

---

## 📊 Database Relationships

```
┌─────────────┐
│   USERS     │
└──────┬──────┘
       │
       ├─→ (1) Owns (M) VENUES
       ├─→ (1) Organizes (M) EVENTS
       ├─→ (M) Participates in (M) EVENTS [via event_participants]
       ├─→ (1) Organizes (M) GAMES
       ├─→ (M) Plays in (M) GAMES [via game_players]
       └─→ (1) Creates (M) BOOKINGS

┌──────────────┐
│   VENUES     │
└──────┬───────┘
       ├─→ (1) Owner → USER
       └─→ (1) Has (M) BOOKINGS

┌──────────────┐
│   EVENTS     │
└──────┬───────┘
       ├─→ (1) Organizer → USER
       └─→ (M) Participants ← USERS

┌──────────────┐
│   GAMES      │
└──────┬───────┘
       ├─→ (1) Organizer → USER
       ├─→ (1) Venue → VENUE (optional)
       └─→ (M) Players ← USERS

┌──────────────┐
│  BOOKINGS    │
└──────┬───────┘
       ├─→ (M) For → VENUE
       └─→ (M) By → USER
```

---

## 🔑 Key Configuration Points

### Authentication Guard (config/auth.php)
```php
'guards' => [
    'api' => [
        'driver' => 'sanctum',
        'provider' => 'users',
    ],
]
```

### Token Settings (config/sanctum.php)
- Default token lifespan: 24 hours (configurable)
- Token abilities: `['*']` - all abilities by default

### CORS Settings (config/cors.php)
- Ensure frontend URL is in allowed origins
- Allow credentials for token passing

---

## 📝 Route Grouping Logic

```
/api/
├── Public Routes (No Auth)
│   ├── /auth/register, /auth/send-otp, /auth/verify-otp, /auth/login
│   ├── /venues, /venues/{id}
│   ├── /events, /events/{id}
│   └── /games, /games/{id}
│
└── Protected Routes (auth:sanctum)
    ├── Core Auth
    │   └── /auth/logout, /auth/me, /auth/complete-profile
    │
    ├── Admin Zone (middleware: admin)
    │   └── /admin/*
    │
    ├── Owner Zone (middleware: owner)
    │   └── /owner/*
    │
    ├── User Zone (middleware: user)
    │   └── /user/*
    │
    └── Shared (Any authenticated user)
        ├── /events/{id}/join, /events/{id}/leave, /my-events
        ├── /games/{id}/join, /games/{id}/leave, /my-games
        ├── /bookings, /bookings/{id}, /bookings/{id}/cancel
        └── /my-venues (owners only)
```

---

## ✅ Verification Checklist

After running migrations:

- [ ] All 6 new tables created (venues, events, event_participants, bookings, games, game_players)
- [ ] Users table has `role` column (default: 'user')
- [ ] All relationships established
- [ ] Can create admin/owner/user accounts
- [ ] Login returns correct `redirect_url` based on role
- [ ] Admin can access `/api/admin/dashboard`
- [ ] Owner can access `/api/owner/dashboard`
- [ ] User can access `/api/user/dashboard`
- [ ] Non-admins get 403 error on admin routes
- [ ] Unauthenticated users get 401 error
- [ ] Venue availability checking works
- [ ] Booking price calculation works

---

## 🎯 File Dependencies

- **Controllers** depend on Models, Policies, and Form Requests
- **Policies** depend on Models
- **Routes** depend on Controllers
- **Middleware** are registered in Kernel.php
- **AuthServiceProvider** registers Policies
- **Models** are auto-discovered by Laravel

---

## 📞 Need Help?

1. **Architecture questions** → Read AUTHENTICATION_GUIDE.md
2. **Endpoint details** → Read API_REFERENCE.md
3. **Implementation issues** → Check IMPLEMENTATION_SUMMARY.md
4. **Code navigation** → Refer to this file

---

All files are properly organized and documented!
