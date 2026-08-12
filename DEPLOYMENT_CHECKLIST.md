# Deployment & Testing Checklist

## Pre-Deployment Checklist

### 1. Database & Migrations
- [ ] All migrations run successfully: `php artisan migrate`
- [ ] Verify all 6 new tables exist:
  - `venues`
  - `events`
  - `event_participants`
  - `bookings`
  - `games`
  - `game_players`
- [ ] Verify users table has `role` column
- [ ] All foreign keys are set up correctly
- [ ] Unique constraints on junction tables

### 2. Configuration Files
- [ ] `.env` file has correct database settings
- [ ] `.env` has MAIL_* settings for OTP emails
- [ ] `config/sanctum.php` is configured
- [ ] `config/auth.php` has api guard set to sanctum
- [ ] `config/cors.php` has correct frontend URL in allowed_origins

### 3. Middleware Registration
- [ ] Verified `app/Http/Kernel.php`:
  - [ ] `'admin' => AdminMiddleware::class`
  - [ ] `'owner' => OwnerMiddleware::class`
  - [ ] `'user' => UserMiddleware::class`
  - [ ] `'auth.required' => AuthenticateMiddleware::class`
  - [ ] `'role' => RoleMiddleware::class`

### 4. Providers & Service Configuration
- [ ] `AuthServiceProvider.php` exists and registers policies
- [ ] Laravel can discover policies automatically
- [ ] Verify with: `php artisan tinker` → `Gate::getPolicies()`

### 5. File Permissions
- [ ] `storage/` directory is writable
- [ ] `bootstrap/cache/` directory is writable
- [ ] `database/` directory is readable

### 6. Cache Clearing
```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

---

## Manual Testing Checklist

### Phase 1: Authentication

#### Register / OTP Flow
- [ ] POST `/api/auth/register` with valid email & phone
- [ ] Email received with OTP
- [ ] POST `/api/auth/verify-otp` with correct OTP succeeds
- [ ] Verify OTP twice fails after 5 attempts
- [ ] Verify OTP fails if expired (>10 minutes)
- [ ] POST `/api/auth/complete-profile` sets name & password
- [ ] POST `/api/auth/login` with email & password returns token

#### Token Management
- [ ] Token is valid after login
- [ ] GET `/api/auth/me` returns user data with correct role
- [ ] POST `/api/auth/logout` invalidates token
- [ ] Using old token returns 401 Unauthorized

### Phase 2: Authorization - Role-Based Access

#### Admin Access
- [ ] Admin can access GET `/api/admin/dashboard`
- [ ] Admin can access GET `/api/admin/users`
- [ ] Admin can POST `/api/admin/venues`
- [ ] Owner cannot access admin routes (403)
- [ ] User cannot access admin routes (401 or 403)

#### Owner Access
- [ ] Owner can access GET `/api/owner/dashboard`
- [ ] Owner can POST `/api/owner/venues` (create venue)
- [ ] Owner can PUT `/api/owner/venues/{id}` (edit own venue)
- [ ] Owner cannot edit other owner's venues (403)
- [ ] User cannot access owner routes (403)
- [ ] Owner can GET `/api/owner/bookings` (view bookings for own venues)

#### User Access
- [ ] User can access GET `/api/user/dashboard`
- [ ] User can POST `/api/user/bookings` (create booking)
- [ ] User can GET `/api/user/bookings` (view own bookings)
- [ ] User cannot see other users' bookings (403)
- [ ] User cannot access admin routes (403)
- [ ] User cannot access owner routes (403)

#### Unauthenticated Access
- [ ] GET `/api/admin/dashboard` without token returns 401
- [ ] GET `/api/venues` (public) works without token
- [ ] GET `/api/events` (public) works without token

### Phase 3: Resource Operations

#### Venues
- [ ] GET `/api/venues` returns public venues (no auth)
- [ ] GET `/api/venues/{id}` shows venue details (no auth)
- [ ] POST `/api/owner/venues` creates venue as owner
- [ ] Owner cannot create venue exceeding capacity limit
- [ ] PUT `/api/owner/venues/{id}` updates venue
- [ ] Owner cannot update other owner's venue (403)
- [ ] DELETE `/api/owner/venues/{id}` deletes venue
- [ ] Owner cannot delete other owner's venue (403)
- [ ] GET `/api/my-venues` returns owner's venues
- [ ] Admin can POST/PUT/DELETE any venue

#### Bookings
- [ ] GET `/api/bookings` returns user's bookings
- [ ] POST `/api/bookings` creates booking (user)
- [ ] Booking starts as "pending"
- [ ] Cannot book if venue not available (409)
- [ ] Price is calculated correctly (hours * price_per_hour)
- [ ] POST `/api/bookings/{id}/cancel` cancels booking (user)
- [ ] User cannot cancel completed booking
- [ ] Owner can POST `/api/owner/bookings/{id}/confirm`
- [ ] Owner cannot confirm other owner's bookings (403)
- [ ] Admin can confirm any booking

#### Events
- [ ] GET `/api/events` shows public events (no auth)
- [ ] POST `/api/events` creates event (any authenticated user)
- [ ] Event has correct organizer_id
- [ ] PUT `/api/events/{id}` updates event (organizer only)
- [ ] Organizer cannot edit other's events (403)
- [ ] DELETE `/api/events/{id}` deletes event (organizer)
- [ ] POST `/api/events/{id}/join` adds user to event
- [ ] Cannot join if already joined
- [ ] Cannot join if not organizer but event full
- [ ] Cannot join own event (403)
- [ ] POST `/api/events/{id}/leave` removes user from event
- [ ] User can only leave if joined
- [ ] GET `/api/my-events` shows only joined events

#### Games
- [ ] GET `/api/games` shows public games (no auth)
- [ ] POST `/api/games` creates game (any authenticated user)
- [ ] Game has correct organizer_id
- [ ] PUT `/api/games/{id}` updates game (organizer only)
- [ ] DELETE `/api/games/{id}` deletes game (organizer)
- [ ] POST `/api/games/{id}/join` adds user to game
- [ ] Cannot join if already joined
- [ ] Cannot join if not organizer but game full
- [ ] Cannot join own game (403)
- [ ] POST `/api/games/{id}/leave` removes user from game
- [ ] GET `/api/my-games` shows only joined games

### Phase 4: Dashboard Statistics

#### Admin Dashboard
- [ ] GET `/api/admin/dashboard` returns:
  - [ ] total_users
  - [ ] total_venues
  - [ ] total_bookings
  - [ ] pending_bookings
  - [ ] confirmed_bookings

#### Owner Dashboard
- [ ] GET `/api/owner/dashboard` returns:
  - [ ] total_venues (owner's only)
  - [ ] total_bookings (for owner's venues only)
  - [ ] pending_bookings (for owner's venues)
  - [ ] confirmed_bookings (for owner's venues)

#### User Dashboard
- [ ] GET `/api/user/dashboard` returns:
  - [ ] total_bookings (user's only)
  - [ ] confirmed_bookings (user's only)
  - [ ] pending_bookings (user's only)
  - [ ] upcoming_events (user joined)
  - [ ] upcoming_games (user joined)

### Phase 5: Validation & Error Handling

#### Input Validation
- [ ] Missing required field returns 422
- [ ] Invalid email format returns 422
- [ ] Invalid date format returns 422
- [ ] Phone number validation works
- [ ] Passwords don't match returns error

#### Availability Checking
- [ ] Cannot book overlapping time slots
- [ ] Venue shows available times
- [ ] Shows conflict error when booking overlap detected

#### Error Responses
- [ ] 401 for unauthenticated requests
- [ ] 403 for insufficient permissions
- [ ] 404 for non-existent resource
- [ ] 409 for conflict (e.g., venue unavailable)
- [ ] 422 for validation errors
- [ ] Response includes proper `success`, `message`, and `error` fields

### Phase 6: Data Integrity

#### Relationships
- [ ] Booking.user can access User details
- [ ] Booking.venue can access Venue details
- [ ] Venue.owner returns correct User
- [ ] Event.organizer returns correct User
- [ ] Event.participants returns all joined users
- [ ] Game.organizer returns correct User
- [ ] Game.players returns all joined users

#### Soft Deletes
- [ ] Deleted venues don't show in public list
- [ ] Soft-deleted records can be restored
- [ ] Soft-deleted records don't break relationships

#### Cascade Deletes
- [ ] Deleting owner doesn't break system (via constraints)
- [ ] Deleting venue cascades to bookings
- [ ] Deleting event cascades to participants
- [ ] Deleting game cascades to players

---

## Automated Testing (Optional)

### Create Tests
```bash
php artisan make:test AuthenticationTest
php artisan make:test AuthorizationTest
php artisan make:test VenueTest
php artisan make:test BookingTest
php artisan make:test EventTest
php artisan make:test GameTest
```

### Run Tests
```bash
php artisan test
```

### Test Coverage
- [ ] Authentication flow
- [ ] Role-based access control
- [ ] Resource CRUD operations
- [ ] Policy authorization
- [ ] Validation rules
- [ ] Relationship integrity

---

## Performance Testing

- [ ] Venue list loads in < 500ms
- [ ] Event list loads in < 500ms
- [ ] Bookings list loads in < 500ms
- [ ] Dashboard loads in < 1s
- [ ] Can handle 100 concurrent bookings
- [ ] Query performance optimal (no N+1 queries)

---

## Security Testing

- [ ] SQL injection attempts blocked
- [ ] XSS attempts blocked
- [ ] CSRF protection working
- [ ] Rate limiting preventing brute force
- [ ] Sensitive data not exposed in responses
- [ ] Tokens cannot be reused after logout
- [ ] Old tokens invalid
- [ ] Password reset works securely

---

## Documentation Verification

- [ ] QUICKSTART.md is accurate
- [ ] AUTHENTICATION_GUIDE.md is complete
- [ ] API_REFERENCE.md has all endpoints
- [ ] PROJECT_STRUCTURE.md reflects reality
- [ ] IMPLEMENTATION_SUMMARY.md is correct

---

## Production Deployment

### Before Going Live
- [ ] All tests pass
- [ ] No console errors
- [ ] No database warnings
- [ ] Email sending works
- [ ] All secrets in .env (not in code)
- [ ] Debug mode disabled
- [ ] App key generated
- [ ] Database optimized
- [ ] Cache configured
- [ ] Backups in place

### Monitoring Post-Deployment
- [ ] Error logs monitored
- [ ] Performance metrics tracked
- [ ] OTP emails delivering
- [ ] Bookings processing correctly
- [ ] No 500 errors
- [ ] API response times acceptable

---

## Common Issues & Fixes

### Issue: "Class not found"
**Solution**: Run `composer dump-autoload`

### Issue: "Middleware not found"
**Solution**: Verify Kernel.php middleware aliases are saved

### Issue: "Policy not authorized"
**Solution**: Check AuthServiceProvider registers policies

### Issue: "CORS error"
**Solution**: Verify frontend URL in config/cors.php

### Issue: "Token invalid"
**Solution**: Check Authorization header format: `Bearer {token}`

### Issue: "OTP not sent"
**Solution**: Check MAIL_* settings in .env

### Issue: "Venue unavailable"
**Solution**: Check booking overlaps correctly prevent double-booking

### Issue: "User role not changing"
**Solution**: Verify role updated in database, clear cache

---

## Sign-Off Checklist

- [ ] All migrations successful
- [ ] Test users created with all roles
- [ ] Authentication flow tested
- [ ] All role-based access verified
- [ ] All endpoints returning correct data
- [ ] Error handling working properly
- [ ] Documentation complete and accurate
- [ ] No security issues found
- [ ] Performance acceptable
- [ ] Ready for frontend integration

---

## Next: Frontend Integration

Your backend is ready! The frontend (Vue.js) needs to:

1. ✅ Implement OTP registration screen
2. ✅ Handle role-based redirects
3. ✅ Create role-specific dashboards
4. ✅ Implement venue booking flow
5. ✅ Implement event/game join flow
6. ✅ Handle token management
7. ✅ Show/hide UI based on role
8. ✅ Display proper error messages
9. ✅ Handle 401/403 responses
10. ✅ Implement logout

See API_REFERENCE.md and AUTHENTICATION_GUIDE.md for frontend integration details.

---

## Rollback Plan

If issues found:

```bash
# Rollback last migration
php artisan migrate:rollback

# Rollback to specific migration
php artisan migrate:rollback --step=6

# Start fresh
php artisan migrate:refresh (WARNING: Deletes all data)

# Check migration status
php artisan migrate:status
```

---

All systems go! 🚀
