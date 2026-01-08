# Database Migrations & Updates - January 2026

## Overview
This document tracks all database migrations and updates applied to the Barbero Backend system in January 2026.

---

## Migration 1: Cache Table
**Date:** January 5, 2026  
**File:** `2026_01_05_211525_create_cache_table.php`  
**Status:** ✅ Applied

### Issue Fixed
```
SQLSTATE[42S02]: Base table or view not found: 1146 Table 'barberia.cache' doesn't exist
```

### Solution
Created the `cache` table required by Laravel's database cache driver.

### Implementation
```php
Schema::create('cache', function (Blueprint $table) {
    $table->string('key')->unique();
    $table->mediumText('value');
    $table->integer('expiration')->nullable();
});

Schema::create('cache_locks', function (Blueprint $table) {
    $table->string('key')->unique();
    $table->string('owner')->nullable();
    $table->integer('expiration')->nullable();
});
```

### Impact
- ✅ Login method now works without cache errors
- ✅ Session caching functional

---

## Migration 2: Personal Access Tokens Table
**Date:** January 7, 2026  
**File:** `2026_01_07_103346_create_personal_access_tokens_table.php`  
**Status:** ✅ Applied

### Issue Fixed
```
SQLSTATE[42S02]: Base table or view not found: 1146 Table 'barberia.personal_access_tokens' doesn't exist
```

### Solution
Published Laravel Sanctum's personal access tokens migration and ran it.

### Implementation
Published from Laravel Sanctum service provider using:
```bash
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
php artisan migrate
```

### Table Structure
```sql
CREATE TABLE personal_access_tokens (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    tokenable_type VARCHAR(255) NOT NULL,
    tokenable_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(255) NOT NULL,
    token VARCHAR(80) UNIQUE NOT NULL,
    abilities LONGTEXT,
    last_used_at TIMESTAMP NULL,
    expires_at TIMESTAMP NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
```

### Impact
- ✅ User registration with API tokens now works
- ✅ Sanctum authentication functional

---

## Migration 3: Salons Table Enhancement
**Date:** January 7, 2026  
**File:** `2026_01_07_104200_add_missing_columns_to_salons.php`  
**Status:** ✅ Applied

### Issue Fixed
```
SQLSTATE[42S22]: Column not found: 1054 Unknown column 'capacity' in 'field list'
```

### Solution
Added all missing columns to the `salons` table to match the application model.

### Added Columns

| Column | Type | Nullable | Default | Description |
|--------|------|----------|---------|-------------|
| `capacity` | integer | Yes | NULL | Salon capacity |
| `address` | string | No | - | Street address |
| `city` | string | No | - | City name |
| `postal_code` | string | Yes | NULL | Postal code |
| `latitude` | decimal(10,8) | Yes | NULL | GPS latitude |
| `longitude` | decimal(11,8) | Yes | NULL | GPS longitude |
| `phone` | string | No | - | Contact phone |
| `email` | string | No | - | Contact email |
| `website` | string | Yes | NULL | Website URL |
| `currency` | string(3) | No | 'EUR' | Currency code |
| `cancellation_window_hours` | integer | No | 24 | Cancellation policy |
| `is_active` | boolean | No | true | Active status |
| `status` | enum | No | 'PENDING' | Approval status |
| `rating` | decimal(3,2) | No | 0 | Average rating |
| `total_reviews` | integer | No | 0 | Review count |

### Implementation
Conditional column creation to avoid duplication:
```php
if (!Schema::hasColumn('salons', 'capacity')) {
    $table->integer('capacity')->nullable()->after('price_range');
}
// ... more columns
```

### Impact
- ✅ Salon creation method fully functional
- ✅ All salon data properly stored

---

## Migration 4: Reservation Services Table Enhancement
**Date:** January 7, 2026  
**File:** `2026_01_07_104600_modify_reservation_services_table.php`  
**Status:** ✅ Applied

### Issue Fixed
```
SQLSTATE[HY000]: General error: 1364 Field 'id_barber' doesn't have a default value
```

### Solution
Modified the `reservation_services` table to:
- Make `id_barber` nullable (optional barber assignment)
- Add price and duration tracking columns
- Add service status tracking

### Modified Columns

| Column | Type | Nullable | Default | Description |
|--------|------|----------|---------|-------------|
| `id_barber` | BIGINT UNSIGNED | **Yes** | NULL | FK to barbers (now nullable) |
| `price_at_booking` | decimal(8,2) | Yes | NULL | **NEW** - Service price at booking |
| `discounted_price` | decimal(8,2) | Yes | NULL | **NEW** - Applied discount |
| `duration_at_booking` | integer | Yes | NULL | **NEW** - Service duration |
| `order_index` | tinyint | No | 0 | **NEW** - Service sequence |
| `status` | enum | No | 'pending' | **NEW** - Service status |
| `start_time` | time | Yes | NULL | **NEW** - Service start time |
| `end_time` | time | Yes | NULL | **NEW** - Service end time |

### Status Enum Values
```
'pending' - Service awaiting execution
'in_progress' - Service currently being performed
'completed' - Service successfully completed
'cancelled' - Service cancelled
```

### Implementation in ReservationController

**Before:**
```php
$reservation->services()->attach($request->services);
```

**After:**
```php
$orderIndex = 0;
foreach ($request->services as $serviceId) {
    $service = $services->find($serviceId);
    if ($service) {
        $reservation->services()->attach($serviceId, [
            'price_at_booking' => $service->price,
            'duration_at_booking' => $service->duration,
            'order_index' => $orderIndex++,
            'status' => 'pending',
        ]);
    }
}
```

### Key Features

#### 1. Price History
- Captures service price at booking time
- Allows tracking price changes over time
- Ensures accurate billing history
- Example: Service costs €45 at booking, but later changes to €50 - reservation keeps €45

#### 2. Duration History
- Stores service duration at booking
- Prevents issues from future duration changes
- Important for appointment scheduling accuracy

#### 3. Service Sequencing
- `order_index` preserves multi-service order
- Example: Haircut (0) → Shave (1) → Products (2)
- Useful for barber workflow

#### 4. Service Tracking
- Individual service status monitoring
- Allows partial completion reporting
- Example: "Haircut completed, shave in progress"

### Impact
- ✅ Reservation creation fully functional
- ✅ Multi-service reservations properly tracked
- ✅ Price and duration history maintained
- ✅ Individual service status monitoring enabled

---

## Summary

### Migration Statistics
- **Total Migrations:** 4
- **Status:** ✅ All Applied Successfully
- **Database Tables Created/Modified:** 3
- **Total Columns Added/Modified:** 30+

### Issues Resolved
| Issue | Migration | Status |
|-------|-----------|--------|
| Cache table missing | #1 | ✅ Fixed |
| Personal access tokens missing | #2 | ✅ Fixed |
| Salon columns missing | #3 | ✅ Fixed |
| Reservation services incomplete | #4 | ✅ Fixed |

### Testing
All migrations have been:
- ✅ Applied to production database
- ✅ Validated with working API endpoints
- ✅ Tested with multiple requests

---

## Related Files
- ReservationController: `app/Http/Controllers/ReservationController.php`
- Salon Model: `app/Models/Salon.php`
- Reservation Model: `app/Models/Reservation.php`
- CHANGELOG: `documentations/CHANGELOG.md`
- API Documentation: `documentations/RESERVATION_CONTROLLER_API.md`
