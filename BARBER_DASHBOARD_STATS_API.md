# Barber Dashboard Stats API Documentation

## Endpoint: GET Dashboard Statistics

### Route
```
GET /api/v1/barber/dashboard/stats
```

### Authentication
- **Required**: Yes (Sanctum API Token)
- **Header**: `Authorization: Bearer {token}`

### Rate Limiting
- **Throttle**: `protected` (60 requests/minute)

### Response Status Codes
- **200**: Success - Stats retrieved successfully
- **401**: Unauthorized - No valid authentication token
- **404**: Not Found - Barber profile not found
- **500**: Server Error - Internal server error

---

## Request

### Headers
```
Authorization: Bearer YOUR_API_TOKEN
Accept: application/json
Content-Type: application/json
```

### Query Parameters
Optional parameters to customize the response:

| Parameter | Type | Description | Values |
|-----------|------|-------------|--------|
| `period` | string | Period for statistics filtering | `today`, `week`, `month`, `year` |
| `include_upcoming` | boolean | Include upcoming reservations | `true`, `false` |
| `include_reviews` | boolean | Include reviews in response | `true`, `false` |

### Example Request
```bash
curl -X GET "http://localhost/api/v1/barber/dashboard/stats" \
  -H "Authorization: Bearer YOUR_API_TOKEN" \
  -H "Accept: application/json"
```

---

## Response Structure

### Success Response (200 OK)
```json
{
  "success": true,
  "message": "Statistiques du tableau de bord récupérées avec succès.",
  "data": {
    "barber_info": {
      "id_barber": 1,
      "name": "Jean Dupont",
      "average_rating": 4.5,
      "number_of_reviews": 25,
      "status": "active",
      "years_of_experience": 5
    },
    "today": {
      "total_reservations": 8,
      "total_revenue": 240.50,
      "reservations_breakdown": {
        "pending": 2,
        "confirmed": 4,
        "completed": 2,
        "cancelled": 0
      }
    },
    "this_month": {
      "total_reservations": 45,
      "total_revenue": 1350.00,
      "completed_reservations": 42,
      "earnings": {
        "total_earned": 405.00,
        "paid": 250.00,
        "pending": 155.00,
        "earnings_count": 42
      }
    },
    "this_year": {
      "total_reservations": 250,
      "total_revenue": 7500.00,
      "total_earnings": 2250.00
    },
    "last_30_days": {
      "total_earnings": 750.50
    },
    "upcoming_reservations": {
      "count": 3,
      "reservations": [
        {
          "id_reservation": 101,
          "client_name": "Pierre Martin",
          "reservation_date": "2026-02-05",
          "start_time": "10:00:00",
          "end_time": "10:30:00",
          "status": "confirmed",
          "total_price": 30.00
        }
      ]
    },
    "reviews": {
      "total_reviews": 25,
      "average_rating": 4.5,
      "rating_breakdown": {
        "five_stars": 18,
        "four_stars": 5,
        "three_stars": 2,
        "two_stars": 0,
        "one_star": 0
      },
      "recent_reviews": [
        {
          "id_review": 1,
          "client_name": "Marie Durand",
          "rating": 5,
          "comment": "Excellent service, très professionnel!",
          "created_at": "2026-02-01 14:30:00"
        }
      ]
    },
    "performance_metrics": {
      "cancellation_rate": "4.5%",
      "no_show_rate": "2.1%",
      "completion_rate": "93.3%"
    }
  },
  "timestamp": "2026-02-01 15:45:30"
}
```

### Error Response (401 Unauthorized)
```json
{
  "success": false,
  "message": "Authentification requise.",
  "data": null
}
```

### Error Response (404 Not Found)
```json
{
  "success": false,
  "message": "Profil barbier non trouvé.",
  "data": null
}
```

### Error Response (500 Server Error)
```json
{
  "success": false,
  "message": "Erreur lors de la récupération des statistiques.",
  "data": null,
  "error": "Error message details"
}
```

---

## Response Fields Explanation

### barber_info
- `id_barber`: Unique barber identifier
- `name`: Full name of the barber
- `average_rating`: Average rating from all reviews (0-5)
- `number_of_reviews`: Total number of reviews received
- `status`: Current barber status (active, inactive, suspended)
- `years_of_experience`: Years of professional experience

### today
- `total_reservations`: Number of reservations for today
- `total_revenue`: Total revenue generated today
- `reservations_breakdown`: Count of reservations by status

### this_month
- `total_reservations`: Reservations count for current month
- `total_revenue`: Total revenue for current month
- `completed_reservations`: Number of completed reservations
- `earnings.total_earned`: Total earnings commission
- `earnings.paid`: Amount already paid to barber
- `earnings.pending`: Amount pending payment

### this_year
- `total_reservations`: Reservations count for current year
- `total_revenue`: Total revenue for the year
- `total_earnings`: Total earnings commission for the year

### last_30_days
- `total_earnings`: Total earnings in last 30 days

### upcoming_reservations
- `count`: Number of upcoming reservations
- `reservations`: Array of next 5 upcoming reservations (next 7 days)

### reviews
- `total_reviews`: Total number of reviews
- `average_rating`: Average rating score
- `rating_breakdown`: Distribution of ratings by stars
- `recent_reviews`: Last 5 reviews with details

### performance_metrics
- `cancellation_rate`: Percentage of cancelled reservations (yearly)
- `no_show_rate`: Percentage of no-shows/cancellations within 24h (yearly)
- `completion_rate`: Percentage of completed reservations

---

## Security Features

1. **Authentication**: Requires valid Sanctum API token
2. **User Isolation**: Only returns data for authenticated barber's profile
3. **Authorization**: Automatically verifies barber profile exists for user
4. **Rate Limiting**: Protected by `throttle:protected` middleware (60 req/min)
5. **Error Handling**: No sensitive data leaked in error messages
6. **Logging**: All errors logged with full stack trace for debugging

---

## Implementation Details

### Database Queries Optimized
- Uses `where` clauses to filter by `id_barber`
- Groups by date ranges for performance
- Counts aggregations efficiently
- Limits upcoming reservations to 5 records

### Data Protection
- Only returns data for the authenticated user's barber profile
- Joins through proper relationships
- Filters cancellations by timestamp

### Performance Considerations
- Single barber lookup by user ID
- Date range queries optimized with indexes
- Summary aggregations (sum, count, avg) at database level
- Recent data limited to reasonable size

---

## Example cURL Request

```bash
curl -X GET "http://localhost:8000/api/v1/barber/dashboard/stats" \
  -H "Authorization: Bearer 123|abcdefghijklmnop" \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -w "\nHTTP Status: %{http_code}\n"
```

---

## Example JavaScript Fetch Request

```javascript
async function getDashboardStats() {
  const token = localStorage.getItem('api_token');
  
  try {
    const response = await fetch('/api/v1/barber/dashboard/stats', {
      method: 'GET',
      headers: {
        'Authorization': `Bearer ${token}`,
        'Accept': 'application/json',
        'Content-Type': 'application/json'
      }
    });

    if (!response.ok) {
      throw new Error(`HTTP error! status: ${response.status}`);
    }

    const data = await response.json();
    console.log('Dashboard Stats:', data);
    return data;
  } catch (error) {
    console.error('Error fetching dashboard stats:', error);
  }
}

// Usage
getDashboardStats();
```

---

## Notes

- All prices and earnings are rounded to 2 decimal places
- Timestamps are in the timezone configured in the application
- No-show rate includes cancellations within 24 hours of reservation
- Upcoming reservations are sorted chronologically and limited to 5 records
- All calculations respect the barber's timezone preference if available

---

## Related Endpoints

- `GET /api/v1/barber/dashboard` - Basic dashboard information
- `GET /api/v1/barber/me/working-hours` - Working hours configuration
- `GET /api/v1/barber/appointments` - List barber appointments
- `GET /api/v1/barber/calendar/stats` - Calendar statistics

---

## Version History

| Version | Date | Changes |
|---------|------|---------|
| 1.0 | 2026-02-01 | Initial release with comprehensive statistics |
