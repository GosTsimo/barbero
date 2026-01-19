-- Check User-Barber Relationship

-- 1. Check if there are users
SELECT COUNT(*) as total_users FROM users;

-- 2. Check if there are barbers
SELECT COUNT(*) as total_barbers FROM barbers;

-- 3. Check users without barber
SELECT u.id_user, u.name, u.email, u.primary_role, b.id_barber
FROM users u
LEFT JOIN barbers b ON u.id_user = b.id_user
WHERE b.id_barber IS NULL
LIMIT 10;

-- 4. Check users WITH barber
SELECT u.id_user, u.name, u.email, u.primary_role, b.id_barber, b.status
FROM users u
INNER JOIN barbers b ON u.id_user = b.id_user
LIMIT 10;

-- 5. Check a specific user's barber (replace 1 with user id)
SELECT u.*, b.*
FROM users u
LEFT JOIN barbers b ON u.id_user = b.id_user
WHERE u.id_user = 1;

-- 6. Check barber's availabilities (replace 1 with barber id)
SELECT ba.*
FROM barber_availabilities ba
WHERE ba.id_barber = 1
ORDER BY ba.day_of_week;

-- 7. Count availabilities per barber
SELECT ba.id_barber, COUNT(*) as availability_count
FROM barber_availabilities ba
GROUP BY ba.id_barber;

-- 8. List all barbers with their users
SELECT b.id_barber, b.id_user, b.status, u.name, u.email, COUNT(ba.id_barber_availability) as availability_count
FROM barbers b
LEFT JOIN users u ON b.id_user = u.id_user
LEFT JOIN barber_availabilities ba ON b.id_barber = ba.id_barber
GROUP BY b.id_barber, b.id_user, b.status, u.name, u.email
LIMIT 20;

-- 9. Create a barber for a user (if needed)
-- Uncomment and modify as needed:
/*
INSERT INTO barbers (
  id_user,
  id_salon,
  status,
  is_owner,
  average_rating,
  number_of_reviews,
  commission_rate,
  max_daily_appointments,
  created_at,
  updated_at
) VALUES (
  1,                    -- Replace with user id_user
  1,                    -- Replace with salon id_salon
  'ACTIVE',
  false,
  0,
  0,
  0.20,
  10,
  NOW(),
  NOW()
);
*/

-- 10. Create availabilities for a barber (if needed)
-- Uncomment and modify as needed:
/*
INSERT INTO barber_availabilities (id_barber, day_of_week, start_time, end_time, created_at, updated_at)
VALUES
(1, 1, '09:00:00', '18:00:00', NOW(), NOW()),  -- Monday
(1, 2, '09:00:00', '18:00:00', NOW(), NOW()),  -- Tuesday
(1, 3, '09:00:00', '18:00:00', NOW(), NOW()),  -- Wednesday
(1, 4, '09:00:00', '18:00:00', NOW(), NOW()),  -- Thursday
(1, 5, '09:00:00', '20:00:00', NOW(), NOW()),  -- Friday
(1, 6, '10:00:00', '18:00:00', NOW(), NOW());  -- Saturday
-- Replace 1 with the barber id_barber
*/
