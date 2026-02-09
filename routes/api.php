<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\V1\Auth\AuthController;
use App\Http\Controllers\API\V1\Client\ProfileController;
use App\Http\Controllers\API\V1\Client\SalonController;
use App\Http\Controllers\API\V1\Client\ReservationController;
use App\Http\Controllers\API\V1\Client\NotificationController;
use App\Http\Controllers\NewsletterController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Inscription à la newsletter / préinscription
Route::post('/subscribe', [NewsletterController::class, 'subscribe'])
    ->middleware('throttle:subscription');

// Routes API V1 - Authentification
Route::prefix('v1/auth')->name('v1.auth.')->group(function () {
    // Routes publiques (sans authentification)
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:register')
        ->name('register');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:login')
        ->name('login');
    
    // ⏸️ DÉSACTIVÉ - Méthodes de réinitialisation de mot de passe non utilisées actuellement
    // Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])
    //     ->middleware('throttle:password-reset-request')
    //     ->name('forgot-password');
    // Route::post('/reset-password', [AuthController::class, 'resetPassword'])
    //     ->middleware('throttle:password-reset-verify')
    //     ->name('reset-password');

    // Routes protégées (avec authentification custom qui retourne 401 JSON)
    Route::middleware(\App\Http\Middleware\ApiUnauthenticated::class)->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');
        Route::get('/roles', [AuthController::class, 'getMyRoles'])
            ->name('roles');
        Route::post('/change-password', [AuthController::class, 'changePassword'])
            ->name('change-password');
        
        // Session Management - Gestion des sessions actives
        Route::get('/sessions', [AuthController::class, 'getActiveSessions'])
            ->middleware('throttle:protected')
            ->name('sessions');
        Route::delete('/sessions/{device_id}', [AuthController::class, 'terminateSession'])
            ->middleware('throttle:protected')
            ->name('terminate-session');
        Route::delete('/sessions', [AuthController::class, 'terminateAllSessions'])
            ->middleware('throttle:protected')
            ->name('terminate-all-sessions');
        
        // Device Management - Gestion des appareils
        Route::get('/devices', [AuthController::class, 'getRegisteredDevices'])
            ->middleware('throttle:protected')
            ->name('devices');
        Route::post('/devices', [AuthController::class, 'registerDevice'])
            ->middleware('throttle:protected')
            ->name('register-device');
        Route::delete('/devices/{device_id}', [AuthController::class, 'unregisterDevice'])
            ->middleware('throttle:protected')
            ->name('unregister-device');
        Route::patch('/devices/{device_id}/token', [AuthController::class, 'updateDeviceToken'])
            ->middleware('throttle:protected')
            ->name('update-device-token');
        
        // Role Management - Gestion des rôles
        Route::post('/add-barber-role', [AuthController::class, 'addBarberRole'])
            ->middleware('throttle:add-role')
            ->name('add-barber-role');
        Route::post('/add-salon-owner-role', [AuthController::class, 'addSalonOwnerRole'])
            ->middleware('throttle:add-role')
            ->name('add-salon-owner-role');
        Route::post('/merge-guest-account', [AuthController::class, 'mergeGuestAccount'])
            ->middleware('throttle:merge-guest')
            ->name('merge-guest-account');
        Route::post('/create-admin', [AuthController::class, 'createAdmin'])
            ->middleware(['throttle:create-admin', \App\Http\Middleware\AdminMiddleware::class])
            ->name('create-admin');
    });
});

// Routes API V1 - Profil client
Route::prefix('v1/client')->name('v1.client.')->middleware(\App\Http\Middleware\ApiUnauthenticated::class)->group(function () {
    // Profile Management - Gestion du profil
    Route::get('/profile', [ProfileController::class, 'getProfile'])
        ->middleware('throttle:protected')
        ->name('profile');
    Route::patch('/profile', [ProfileController::class, 'updateProfile'])
        ->middleware('throttle:protected')
        ->name('update-profile');
    Route::post('/profile-picture', [ProfileController::class, 'updateProfilePicture'])
        ->middleware('throttle:protected')
        ->name('update-profile-picture');
    Route::delete('/profile-picture', [ProfileController::class, 'deleteProfilePicture'])
        ->middleware('throttle:protected')
        ->name('delete-profile-picture');
    Route::delete('/account', [ProfileController::class, 'deleteAccount'])
        ->middleware('throttle:protected')
        ->name('delete-account');

    // Preferences Management - Gestion des préférences
    Route::get('/preferences', [ProfileController::class, 'getPreferences'])
        ->middleware('throttle:protected')
        ->name('preferences');
    Route::patch('/preferences', [ProfileController::class, 'updatePreferences'])
        ->middleware('throttle:protected')
        ->name('update-preferences');

    // Notification Preferences Management - Gestion des préférences de notification
    Route::get('/notification-preferences', [ProfileController::class, 'getNotificationPreferences'])
        ->middleware('throttle:protected')
        ->name('notification-preferences');
    Route::patch('/notification-preferences', [ProfileController::class, 'updateNotificationPreferences'])
        ->middleware('throttle:protected')
        ->name('update-notification-preferences');

    // Hair Profile Management - Gestion du profil de cheveux
    Route::get('/hair-profile', [ProfileController::class, 'getHairProfile'])
        ->middleware('throttle:protected')
        ->name('hair-profile');
    Route::patch('/hair-profile', [ProfileController::class, 'updateHairProfile'])
        ->middleware('throttle:protected')
        ->name('update-hair-profile');

    // Clipper Settings Management - Gestion des paramètres de tondeuse
    Route::get('/clipper-settings', [ProfileController::class, 'getClipperSettings'])
        ->middleware('throttle:protected')
        ->name('clipper-settings');
    Route::patch('/clipper-settings', [ProfileController::class, 'updateClipperSettings'])
        ->middleware('throttle:protected')
        ->name('clipper-settings');

    // Reservation Management - Gestion des réservations
    Route::get('/reservations', [ReservationController::class, 'getReservations'])
        ->middleware('throttle:protected')
        ->name('reservations');
    
    // Reservation History - Historique des réservations (BEFORE parameterized routes)
    Route::get('/reservations/history', [ReservationController::class, 'getReservationHistory'])
        ->middleware('throttle:protected')
        ->name('reservation-history');
    Route::get('/reservations/upcoming', [ReservationController::class, 'getUpcomingReservations'])
        ->middleware('throttle:protected')
        ->name('upcoming-reservations');
    Route::get('/reservations/past', [ReservationController::class, 'getPastReservations'])
        ->middleware('throttle:protected')
        ->name('past-reservations');
    
    // Parameterized reservation routes (AFTER specific routes)
    Route::post('/reservations', [ReservationController::class, 'createReservation'])
        ->middleware('throttle:protected')
        ->name('create-reservation');
    Route::get('/reservations/{reservationId}', [ReservationController::class, 'getReservationDetails'])
        ->middleware('throttle:protected')
        ->name('reservation-details');
    Route::patch('/reservations/{reservationId}', [ReservationController::class, 'updateReservation'])
        ->middleware('throttle:protected')
        ->name('update-reservation');
    Route::delete('/reservations/{reservationId}', [ReservationController::class, 'cancelReservation'])
        ->middleware('throttle:protected')
        ->name('cancel-reservation');
    Route::post('/reservations/{reservationId}/reschedule', [ReservationController::class, 'rescheduleReservation'])
        ->middleware('throttle:protected')
        ->name('reschedule-reservation');

    // Walk-in Management - Gestion des walk-ins
    Route::post('/reservations/walk-in', [ReservationController::class, 'createWalkIn'])
        ->middleware('throttle:protected')
        ->name('create-walk-in');

    // Availability & Booking - Vérification de disponibilité et réservation
    Route::post('/check-availability', [ReservationController::class, 'checkAvailability'])
        ->middleware('throttle:protected')
        ->name('check-availability');
    Route::get('/available-slots', [ReservationController::class, 'getAvailableSlots'])
        ->middleware('throttle:protected')
        ->name('available-slots');
    Route::get('/available-barbers', [ReservationController::class, 'getAvailableBarbers'])
        ->middleware('throttle:public')
        ->name('available-barbers');
    Route::post('/validate-promo', [ReservationController::class, 'validatePromoCode'])
        ->middleware('throttle:protected')
        ->name('validate-promo');
});

// Routes API V1 - Disponibilités et barbiers (publiques - accessible sans authentification)
Route::prefix('v1')->name('v1.')->group(function () {
    Route::get('/available-slots', [\App\Http\Controllers\API\V1\Client\ReservationController::class, 'getAvailableSlots'])
        ->middleware('throttle:protected')
        ->name('available-slots');
    Route::get('/available-barbers', [\App\Http\Controllers\API\V1\Client\ReservationController::class, 'getAvailableBarbers'])
        ->middleware('throttle:public')
        ->name('available-barbers');
    Route::post('/check-availability', [\App\Http\Controllers\API\V1\Client\ReservationController::class, 'checkAvailability'])
        ->middleware('throttle:protected')
        ->name('check-availability');
});

// Routes API V1 - Salons Client (publiques - accessible sans authentification)
Route::prefix('v1/client/salons')->name('v1.client.salons.')->group(function () {
    Route::get('/', [SalonController::class, 'listSalons'])
        ->middleware('throttle:public')
        ->name('list');
    Route::get('/categories', [SalonController::class, 'listServiceCategories'])
        ->middleware('throttle:public')
        ->name('categories');
    Route::get('/search', [SalonController::class, 'searchSalons'])
        ->middleware('throttle:public')
        ->name('search');
    Route::get('/nearby', [SalonController::class, 'getNearbySalons'])
        ->middleware('throttle:public')
        ->name('nearby');
    Route::get('/city/{city}', [SalonController::class, 'getSalonsByCity'])
        ->middleware('throttle:public')
        ->name('by-city');
    
    // Routes protégées pour les favoris (AVANT les routes paramétrées)
    Route::prefix('favorites')->name('favorites.')->middleware(\App\Http\Middleware\ApiUnauthenticated::class)->group(function () {
        Route::get('/', [SalonController::class, 'getFavoriteSalons'])
            ->middleware('throttle:protected')
            ->name('list');
        Route::post('/', [SalonController::class, 'addToFavorites'])
            ->middleware('throttle:protected')
            ->name('add');
        Route::delete('/{salonId}', [SalonController::class, 'removeFromFavorites'])
            ->middleware('throttle:protected')
            ->name('remove');
    });

    // Nested routes for available slots (AVANT les routes paramétrées)
    Route::get('/{salonId}/services/{serviceId}/barbers/{barberId}/available-slots', [SalonController::class, 'getAvailableSlots'])
        ->middleware('throttle:public')
        ->name('available-slots');
    
    // Salon Details Routes (APRÈS les routes spécifiques)
    Route::get('/{salonId}', [SalonController::class, 'getSalonDetails'])
        ->middleware('throttle:public')
        ->name('details');
    Route::get('/{salonId}/services', [SalonController::class, 'getSalonServices'])
        ->middleware('throttle:public')
        ->name('services');
    Route::get('/{salonId}/barbers', [SalonController::class, 'getSalonBarbers'])
        ->middleware('throttle:public')
        ->name('barbers');
    Route::get('/{salonId}/reviews', [SalonController::class, 'getSalonReviews'])
        ->middleware('throttle:public')
        ->name('reviews');
    Route::get('/{salonId}/portfolio', [SalonController::class, 'getSalonPortfolio'])
        ->middleware('throttle:public')
        ->name('portfolio');
    Route::get('/{salonId}/availability', [SalonController::class, 'getSalonAvailability'])
        ->middleware('throttle:public')
        ->name('availability');
    Route::get('/{salonId}/available-barbers', [SalonController::class, 'getAvailableBarbers'])
        ->middleware('throttle:public')
        ->name('available-barbers');
});

// Routes API V1 - Salons (publiques - pas d'authentification requise) - LEGACY ALIAS
Route::prefix('v1/salons')->name('v1.salons.')->group(function () {
    Route::get('/', [SalonController::class, 'listSalons'])
        ->middleware('throttle:public')
        ->name('list');
    Route::get('/search', [SalonController::class, 'searchSalons'])
        ->middleware('throttle:public')
        ->name('search');
    Route::get('/nearby', [SalonController::class, 'getNearbySalons'])
        ->middleware('throttle:public')
        ->name('nearby');
    Route::get('/city/{city}', [SalonController::class, 'getSalonsByCity'])
        ->middleware('throttle:public')
        ->name('by-city');
    
    // Nested routes for available slots (AVANT les routes paramétrées)
    Route::get('/{salonId}/services/{serviceId}/barbers/{barberId}/available-slots', [SalonController::class, 'getAvailableSlots'])
        ->middleware('throttle:public')
        ->name('available-slots');

    // Salon Details Routes
    Route::get('/{salonId}', [SalonController::class, 'getSalonDetails'])
        ->middleware('throttle:public')
        ->name('details');
    Route::get('/{salonId}/services', [SalonController::class, 'getSalonServices'])
        ->middleware('throttle:public')
        ->name('services');
    Route::get('/{salonId}/barbers', [SalonController::class, 'getSalonBarbers'])
        ->middleware('throttle:public')
        ->name('barbers');
    Route::get('/{salonId}/reviews', [SalonController::class, 'getSalonReviews'])
        ->middleware('throttle:public')
        ->name('reviews');
    Route::get('/{salonId}/portfolio', [SalonController::class, 'getSalonPortfolio'])
        ->middleware('throttle:public')
        ->name('portfolio');
    Route::get('/{salonId}/availability', [SalonController::class, 'getSalonAvailability'])
        ->middleware('throttle:public')
        ->name('availability');
    Route::get('/{salonId}/available-barbers', [SalonController::class, 'getAvailableBarbers'])
        ->middleware('throttle:public')
        ->name('available-barbers');
});

// Routes protégées pour les notifications
Route::prefix('v1/client/notifications')->name('v1.client.notifications.')->middleware(\App\Http\Middleware\ApiUnauthenticated::class)->group(function () {
    Route::get('/', [NotificationController::class, 'getNotifications'])
        ->middleware('throttle:protected')
        ->name('list');
    Route::get('/unread-count', [NotificationController::class, 'getUnreadCount'])
        ->middleware('throttle:protected')
        ->name('unread-count');
    Route::post('/', [NotificationController::class, 'createNotificationManually'])
        ->middleware('throttle:protected')
        ->name('create');
    Route::put('/{notificationId}/read', [NotificationController::class, 'markAsRead'])
        ->middleware('throttle:protected')
        ->name('mark-as-read');
    Route::put('/mark-all-read', [NotificationController::class, 'markAllAsRead'])
        ->middleware('throttle:protected')
        ->name('mark-all-read');
    Route::delete('/{notificationId}', [NotificationController::class, 'deleteNotification'])
        ->middleware('throttle:protected')
        ->name('delete');
    Route::delete('/', [NotificationController::class, 'clearAllNotifications'])
        ->middleware('throttle:protected')
        ->name('clear-all');
    
    // Push notification tokens
    Route::post('/push-tokens', [NotificationController::class, 'registerPushToken'])
        ->middleware('throttle:protected')
        ->name('register-push-token');
    Route::delete('/push-tokens', [NotificationController::class, 'unregisterPushToken'])
        ->middleware('throttle:protected')
        ->name('unregister-push-token');
});

// Push notification token registration endpoint - Enregistrement du token push
Route::post('/v1/notifications/register-token', [NotificationController::class, 'registerPushToken'])
    ->middleware(['api', \App\Http\Middleware\ApiUnauthenticated::class, 'throttle:protected'])
    ->name('v1.notifications.register-token');
/////////////////////////////////////////////////////////////////////

/*
|--------------------------------------------------------------------------
| Routes publiques (sans authentification) - LEGACY (ancien format, à conserver pour compatibilité)
|--------------------------------------------------------------------------
*/
/*
Route::post('/auth/register', [AuthController::class, 'register'])
    ->middleware('throttle:register');
Route::post('/auth/login', [AuthController::class, 'login'])
    ->middleware('throttle:login');

// Routes de réinitialisation de mot de passe (publiques, sans token)
Route::post('/auth/password/reset', [AuthController::class, 'sendPasswordResetLink'])
    ->middleware('throttle:password-reset-request')
    ->name('auth.password-reset');
Route::post('/auth/password/verify-code', [AuthController::class, 'verifyResetCode'])
    ->middleware('throttle:password-reset-verify')
    ->name('auth.password-verify-code');
Route::post('/auth/password/confirm-reset', [AuthController::class, 'confirmPasswordReset'])
    ->middleware('throttle:password-reset-request')
    ->name('auth.password-confirm-reset');

// Routes publiques pour les salons
Route::get('/salons', [\App\Http\Controllers\SalonController::class, 'index'])
    ->middleware('throttle:public')
    ->name('salons.public.index');

// Routes publiques pour le portfolio
Route::get('/portfolio/style-categories', [\App\Http\Controllers\BarberController::class, 'getStyleCategories'])
    ->middleware('throttle:public')
    ->name('portfolio.style-categories');
*/
// Routes protégées (avec authentification Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    /*
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::post('/auth/refresh', [AuthController::class, 'refresh']);
    */
    // Routes supplémentaires protégées (avec rate limiting global)
    Route::middleware('throttle:protected')->group(function () {
        /*
        // Routes utilisateur
        Route::prefix('user')->name('user.')->group(function () {
            Route::get('/me', [\App\Http\Controllers\UserController::class, 'me'])->name('me');
            Route::put('/profile', [\App\Http\Controllers\UserController::class, 'updateProfile'])->name('update-profile');
            Route::delete('/account', [\App\Http\Controllers\UserController::class, 'deleteAccount'])->name('delete-account');
            Route::get('/roles', [\App\Http\Controllers\UserController::class, 'getWithRoles'])->name('roles');
            Route::get('/salons', [\App\Http\Controllers\UserController::class, 'getSalons'])->name('salons');
            Route::get('/staff', [\App\Http\Controllers\UserController::class, 'getStaff'])->name('staff');
            Route::get('/loyalty-points', [\App\Http\Controllers\UserController::class, 'getLoyaltyPoints'])->name('loyalty-points');
        });

        // Routes pour les préférences utilisateur
        Route::prefix('preferences')->name('preferences.')->group(function () {
            Route::get('/', [\App\Http\Controllers\PreferencesController::class, 'getPreferences'])->name('get');
            Route::put('/', [\App\Http\Controllers\PreferencesController::class, 'updatePreferences'])->name('update');
        });

        // Routes pour les autres ressources
        Route::apiResource('users', \App\Http\Controllers\UserController::class);
        Route::apiResource('services', \App\Http\Controllers\ServiceController::class);
        Route::apiResource('appointments', \App\Http\Controllers\AppointmentController::class);
        Route::apiResource('reviews', \App\Http\Controllers\ReviewController::class);

        // Routes pour les coiffeurs (barbers)
        Route::prefix('barbers')->name('barbers.')->group(function () {
            Route::get('/me', [\App\Http\Controllers\BarberController::class, 'me'])->name('me');
            Route::put('/me', [\App\Http\Controllers\BarberController::class, 'updateMe'])->name('update-me');
            Route::get('/', [\App\Http\Controllers\BarberController::class, 'index'])->name('index');
            Route::post('/', [\App\Http\Controllers\BarberController::class, 'store'])->name('store');
            Route::get('/{id}', [\App\Http\Controllers\BarberController::class, 'show'])->name('show');
            Route::put('/{id}', [\App\Http\Controllers\BarberController::class, 'update'])->name('update');
            Route::delete('/{id}', [\App\Http\Controllers\BarberController::class, 'destroy'])->name('destroy');
            Route::post('/{id}/services', [\App\Http\Controllers\BarberController::class, 'attachServicesToBarber'])->name('services.attach');
            Route::get('/service/{id_service}', [\App\Http\Controllers\BarberController::class, 'getBarbersByService'])->name('by-service');
            Route::get('/{id}/services', [\App\Http\Controllers\BarberController::class, 'getBarberServices'])->name('services');
            Route::delete('/{id}/services/{service_id}', [\App\Http\Controllers\BarberController::class, 'detachServiceFromBarber'])->name('services.detach-one');
            Route::delete('/{id}/services', [\App\Http\Controllers\BarberController::class, 'detachAllServicesFromBarber'])->name('services.detach-all');
            Route::get('/{id}/schedule', [\App\Http\Controllers\BarberController::class, 'getSchedule'])->name('schedule');
            Route::post('/{barberId}/portfolio', [\App\Http\Controllers\BarberController::class, 'storePortfolio'])->where('barberId', '[0-9]+')->name('portfolio.store');
            Route::put('/{barberId}/portfolio/{portfolioId}', [\App\Http\Controllers\BarberController::class, 'updatePortfolio'])->where(['barberId' => '[0-9]+', 'portfolioId' => '[0-9]+'])->name('portfolio.update');
            Route::delete('/{barberId}/portfolio/{portfolioId}', [\App\Http\Controllers\BarberController::class, 'deletePortfolio'])->where(['barberId' => '[0-9]+', 'portfolioId' => '[0-9]+'])->name('portfolio.destroy');
            Route::post('/{barberId}/portfolio/{portfolioId}/lookbook', [\App\Http\Controllers\BarberController::class, 'toggleLookbook'])->where(['barberId' => '[0-9]+', 'portfolioId' => '[0-9]+'])->name('portfolio.toggle-lookbook');
            Route::post('/{barberId}/portfolio/upload-images', [\App\Http\Controllers\PortfolioImageController::class, 'uploadImagesFromBarber'])->where('barberId', '[0-9]+')->name('portfolio.upload-images');
            Route::get('/{barberId}/portfolio/stats', [\App\Http\Controllers\BarberController::class, 'getPortfolioStats'])->where('barberId', '[0-9]+')->name('portfolio.stats');
            Route::get('/{barberId}/portfolio', [\App\Http\Controllers\BarberController::class, 'getPortfolio'])->where('barberId', '[0-9]+')->name('portfolio');
        });
        */
/////////////////////////////////////////////////////////////////////////
        // Routes pour les rendez-vous du coiffeur et dashboard
        Route::prefix('v1/barber')->name('v1.barber.')->group(function () {
            // Dashboard basique
            Route::get('/dashboard', [\App\Http\Controllers\BarberController::class, 'getDashboard'])
                ->name('dashboard');
            
            // Dashboard Stats
            Route::get('/dashboard/stats', [\App\Http\Controllers\API\V1\Barber\DashboardController::class, 'getDashboardStats'])
                ->name('dashboard.stats');
            
            // Dashboard Overview & Stats
            Route::get('/dashboard/today', [\App\Http\Controllers\API\V1\Barber\DashboardController::class, 'getTodayOverview'])
                ->name('dashboard.today');
            
            Route::get('/dashboard/weekly', [\App\Http\Controllers\API\V1\Barber\DashboardController::class, 'getWeeklyStats'])
                ->name('dashboard.weekly');
            
            Route::get('/dashboard/monthly', [\App\Http\Controllers\API\V1\Barber\DashboardController::class, 'getMonthlyStats'])
                ->name('dashboard.monthly');
            
            Route::get('/dashboard/performance', [\App\Http\Controllers\API\V1\Barber\DashboardController::class, 'getPerformanceMetrics'])
                ->name('dashboard.performance');
            
            // Analytics
            Route::get('/analytics/revenue', [\App\Http\Controllers\API\V1\Barber\DashboardController::class, 'getRevenueAnalytics'])
                ->name('analytics.revenue');
            
            Route::get('/analytics/clients', [\App\Http\Controllers\API\V1\Barber\DashboardController::class, 'getClientAnalytics'])
                ->name('analytics.clients');
            
            Route::get('/analytics/services', [\App\Http\Controllers\API\V1\Barber\DashboardController::class, 'getServiceAnalytics'])
                ->name('analytics.services');
            
            Route::get('/analytics/ratings', [\App\Http\Controllers\API\V1\Barber\DashboardController::class, 'getRatingAnalytics'])
                ->name('analytics.ratings');
            
            // Services et rendez-vous
            Route::get('/services', [\App\Http\Controllers\BarberController::class, 'getMyServices'])->name('services');
            Route::post('/services', [\App\Http\Controllers\API\V1\Barber\DashboardController::class, 'assignServices'])->name('services.assign');
            Route::delete('/services/{serviceId}', [\App\Http\Controllers\API\V1\Barber\DashboardController::class, 'unassignService'])->name('services.unassign');
            
            // Apply to salon as staff member
            Route::post('/apply-salon', [\App\Http\Controllers\API\V1\Barber\DashboardController::class, 'applyToSalon'])->name('apply-salon');
            
            // Walk-in Routes
            Route::post('/walk-in/create', [\App\Http\Controllers\API\V1\Barber\ReservationController::class, 'createWalkIn'])
                ->name('walk-in.create');
            Route::get('/walk-ins', [\App\Http\Controllers\API\V1\Barber\ReservationController::class, 'getWalkIns'])
                ->name('walk-ins.list');
            
            // Reservation Management Routes (Direct)
            Route::post('/reservations/{reservationId}/decline', [\App\Http\Controllers\API\V1\Barber\ReservationController::class, 'declineReservation'])
                ->name('reservations.decline');
            Route::post('/reservations/{reservationId}/mark-as-completed', [\App\Http\Controllers\API\V1\Barber\ReservationController::class, 'markAsCompleted'])
                ->name('reservations.mark-as-completed');
            Route::post('/reservations/{reservationId}/no-show', [\App\Http\Controllers\API\V1\Barber\ReservationController::class, 'markAsNoShow'])
                ->name('reservations.no-show');
            Route::post('/reservations/{reservationId}/accept', [\App\Http\Controllers\API\V1\Barber\ReservationController::class, 'acceptReservation'])
                ->name('reservations.accept');
            
            Route::get('/appointments', [\App\Http\Controllers\BarberController::class, 'getAppointments'])->name('appointments');
            Route::get('/clients', [\App\Http\Controllers\BarberController::class, 'getClients'])->name('clients');
            Route::get('/clients/{clientId}', [\App\Http\Controllers\BarberController::class, 'showClient'])->name('show-client');
            Route::post('/clients/bulk/promo', [\App\Http\Controllers\BarberController::class, 'createBulkClientPromo'])->name('create-bulk-promo');
            Route::get('/available-slots', [\App\Http\Controllers\BarberController::class, 'getAvailableSlots'])->name('available-slots');
            Route::get('/calendar/stats', [\App\Http\Controllers\BarberController::class, 'getCalendarStats'])->name('calendar-stats');
            Route::get('/unavailable-dates', [\App\Http\Controllers\BarberController::class, 'getUnavailableDates'])->name('unavailable-dates');
            Route::post('/slots', [\App\Http\Controllers\BarberController::class, 'createSlot'])->name('create-slot');
            Route::post('/flash-promo', [\App\Http\Controllers\BarberController::class, 'createFlashPromo'])->name('create-flash-promo');
            Route::patch('/appointments/{appointmentId}', [\App\Http\Controllers\BarberController::class, 'updateAppointment'])->name('update-appointment');
            
            // Routes de gestion du profil
            Route::prefix('profile')->name('profile.')->group(function () {
                Route::get('/', [\App\Http\Controllers\API\V1\Barber\ProfileController::class, 'getProfile'])
                    ->name('get');
                Route::put('/', [\App\Http\Controllers\API\V1\Barber\ProfileController::class, 'updateProfile'])
                    ->name('update');
                Route::post('/picture', [\App\Http\Controllers\API\V1\Barber\ProfileController::class, 'updateProfilePicture'])
                    ->name('update-picture');
                Route::put('/biography', [\App\Http\Controllers\API\V1\Barber\ProfileController::class, 'updateBiography'])
                    ->name('update-biography');
                
                // Professional Info Routes
                Route::put('/specializations', [\App\Http\Controllers\API\V1\Barber\ProfileController::class, 'updateSpecializations'])
                    ->name('update-specializations');
                Route::put('/proficiency', [\App\Http\Controllers\API\V1\Barber\ProfileController::class, 'updateProficiencyLevel'])
                    ->name('update-proficiency');
                Route::put('/experience', [\App\Http\Controllers\API\V1\Barber\ProfileController::class, 'updateYearsOfExperience'])
                    ->name('update-experience');
                
                // Service Management Routes
                Route::prefix('services')->name('services.')->group(function () {
                    Route::get('/', [\App\Http\Controllers\API\V1\Barber\ProfileController::class, 'getMyServices'])
                        ->name('list');
                    Route::post('/', [\App\Http\Controllers\API\V1\Barber\ProfileController::class, 'addService'])
                        ->name('add');
                    Route::put('/{serviceId}', [\App\Http\Controllers\API\V1\Barber\ProfileController::class, 'updateService'])
                        ->name('update');
                    Route::delete('/{serviceId}', [\App\Http\Controllers\API\V1\Barber\ProfileController::class, 'removeService'])
                        ->name('remove');
                    Route::patch('/{serviceId}/pricing', [\App\Http\Controllers\API\V1\Barber\ProfileController::class, 'updateServicePricing'])
                        ->name('update-pricing');
                });
                
                // Reservation Management Routes
                Route::prefix('reservations')->name('reservations.')->group(function () {
                    Route::get('/', [\App\Http\Controllers\API\V1\Barber\ReservationController::class, 'getReservations'])
                        ->name('list');
                    Route::get('/today', [\App\Http\Controllers\API\V1\Barber\ReservationController::class, 'getTodayReservations'])
                        ->name('today');
                    Route::get('/upcoming', [\App\Http\Controllers\API\V1\Barber\ReservationController::class, 'getUpcomingReservations'])
                        ->name('upcoming');
                    Route::get('/past', [\App\Http\Controllers\API\V1\Barber\ReservationController::class, 'getPastReservations'])
                        ->name('past');
                    Route::get('/{reservationId}', [\App\Http\Controllers\API\V1\Barber\ReservationController::class, 'getReservationDetails'])
                        ->name('details');
                    
                    // Reservation Actions Routes
                    Route::post('/{reservationId}/accept', [\App\Http\Controllers\API\V1\Barber\ReservationController::class, 'acceptReservation'])
                        ->name('accept');
                    Route::post('/{reservationId}/decline', [\App\Http\Controllers\API\V1\Barber\ReservationController::class, 'declineReservation'])
                        ->name('decline');
                    Route::post('/{reservationId}/complete', [\App\Http\Controllers\API\V1\Barber\ReservationController::class, 'markAsCompleted'])
                        ->name('complete');
                    Route::post('/{reservationId}/no-show', [\App\Http\Controllers\API\V1\Barber\ReservationController::class, 'markAsNoShow'])
                        ->name('no-show');
                    Route::put('/{reservationId}/notes', [\App\Http\Controllers\API\V1\Barber\ReservationController::class, 'addNotes'])
                        ->name('add-notes');
                });
                
                // Client Management Routes
                Route::prefix('clients')->name('clients.')->group(function () {
                    Route::get('/', [\App\Http\Controllers\API\V1\Barber\ClientController::class, 'getClients'])
                        ->name('list');
                    Route::get('/{clientId}', [\App\Http\Controllers\API\V1\Barber\ClientController::class, 'getClientDetails'])
                        ->name('details');
                    Route::get('/{clientId}/history', [\App\Http\Controllers\API\V1\Barber\ClientController::class, 'getClientHistory'])
                        ->name('history');
                    Route::get('/{clientId}/reservations', [\App\Http\Controllers\API\V1\Barber\ClientController::class, 'getClientReservations'])
                        ->name('reservations');
                    Route::post('/search', [\App\Http\Controllers\API\V1\Barber\ClientController::class, 'searchClients'])
                        ->name('search');
                    
                    // Client Notes Routes
                    Route::prefix('{clientId}/notes')->name('notes.')->group(function () {
                        Route::get('/', [\App\Http\Controllers\API\V1\Barber\ClientController::class, 'getClientNotes'])
                            ->name('list');
                        Route::post('/', [\App\Http\Controllers\API\V1\Barber\ClientController::class, 'addClientNote'])
                            ->name('add');
                        Route::put('/{noteId}', [\App\Http\Controllers\API\V1\Barber\ClientController::class, 'updateClientNote'])
                            ->name('update');
                        Route::delete('/{noteId}', [\App\Http\Controllers\API\V1\Barber\ClientController::class, 'deleteClientNote'])
                            ->name('delete');
                    });
                    
                    // Client Preferences Routes
                    Route::prefix('{clientId}/preferences')->name('preferences.')->group(function () {
                        Route::get('/', [\App\Http\Controllers\API\V1\Barber\ClientController::class, 'getClientPreferences'])
                            ->name('get');
                        Route::put('/', [\App\Http\Controllers\API\V1\Barber\ClientController::class, 'updateClientPreferences'])
                            ->name('update');
                    });
                });
            });
            
            // Weekly Availability Management Routes
            Route::prefix('availability')->name('availability.')->group(function () {
                Route::get('/weekly', [\App\Http\Controllers\API\V1\Barber\AvailabilityController::class, 'getWeeklySchedule'])
                    ->name('weekly-get');
                Route::put('/weekly', [\App\Http\Controllers\API\V1\Barber\AvailabilityController::class, 'updateWeeklySchedule'])
                    ->name('weekly-update');
                Route::put('/day', [\App\Http\Controllers\API\V1\Barber\AvailabilityController::class, 'setDayAvailability'])
                    ->name('day-set');
                
                // Blocked Times Routes
                Route::get('/blocked-times', [\App\Http\Controllers\API\V1\Barber\AvailabilityController::class, 'getBlockedTimes'])
                    ->name('blocked-times.list');
                Route::post('/blocked-times', [\App\Http\Controllers\API\V1\Barber\AvailabilityController::class, 'blockTime'])
                    ->name('blocked-times.block');
                Route::put('/blocked-times/{blockId}', [\App\Http\Controllers\API\V1\Barber\AvailabilityController::class, 'updateBlockedTime'])
                    ->name('blocked-times.update');
                Route::delete('/blocked-times/{blockId}', [\App\Http\Controllers\API\V1\Barber\AvailabilityController::class, 'unblockTime'])
                    ->name('blocked-times.unblock');
                
                // Holidays Routes
                Route::get('/holidays', [\App\Http\Controllers\API\V1\Barber\AvailabilityController::class, 'getHolidays'])
                    ->name('holidays.list');
                Route::post('/holidays', [\App\Http\Controllers\API\V1\Barber\AvailabilityController::class, 'addHoliday'])
                    ->name('holidays.add');
                Route::put('/holidays/{holidayId}', [\App\Http\Controllers\API\V1\Barber\AvailabilityController::class, 'updateHoliday'])
                    ->name('holidays.update');
                Route::delete('/holidays/{holidayId}', [\App\Http\Controllers\API\V1\Barber\AvailabilityController::class, 'removeHoliday'])
                    ->name('holidays.remove');
                
                // Availability Settings Routes
                Route::get('/settings', [\App\Http\Controllers\API\V1\Barber\AvailabilityController::class, 'getAvailabilitySettings'])
                    ->name('settings.get');
                Route::put('/settings', [\App\Http\Controllers\API\V1\Barber\AvailabilityController::class, 'updateAvailabilitySettings'])
                    ->name('settings.update');
            });
            
            // Routes pour les disponibilités & calendrier (coiffeur connecté)
            Route::prefix('me')->name('me.')->middleware('validate.session')->group(function () {
                // 1. GET - Horaires de travail
                Route::get('/working-hours', [\App\Http\Controllers\BarberController::class, 'getWorkingHours'])->name('working-hours');
                // 2. PUT - Mettre à jour les horaires
                Route::put('/working-hours', [\App\Http\Controllers\BarberController::class, 'updateWorkingHours'])->name('update-working-hours');
                // 3. PUT - Pauses automatiques
                Route::put('/auto-breaks', [\App\Http\Controllers\BarberController::class, 'updateAutoBreaks'])->name('auto-breaks');
                // 4. GET - Jours de congés
                Route::get('/holidays', [\App\Http\Controllers\BarberController::class, 'getHolidays'])->name('holidays');
                // 5. POST - Ajouter congé
                Route::post('/holidays', [\App\Http\Controllers\BarberController::class, 'createHoliday'])->name('create-holiday');
                // 6. DELETE - Supprimer congé
                Route::delete('/holidays/{holidayId}', [\App\Http\Controllers\BarberController::class, 'deleteHoliday'])->name('delete-holiday');
                // 7. PUT - Synchronisation calendrier
                Route::put('/calendar-sync', [\App\Http\Controllers\BarberController::class, 'updateCalendarSync'])->name('calendar-sync');
                // 8. GET - Planning (Schedule)
                Route::get('/schedule', [\App\Http\Controllers\BarberController::class, 'getMySchedule'])->name('schedule');
                // 9. GET - Notification Settings
                Route::get('/notification-settings', [\App\Http\Controllers\BarberController::class, 'getNotificationSettings'])->name('notification-settings');
                // 10. PUT - Update Notification Settings
                Route::put('/notification-settings', [\App\Http\Controllers\BarberController::class, 'updateNotificationSettings'])->name('update-notification-settings');
                // 11. GET - Booking Settings
                Route::get('/booking-settings', [\App\Http\Controllers\BarberController::class, 'getBookingSettings'])->name('booking-settings');
                // 12. PUT - Update Booking Settings
                Route::put('/booking-settings', [\App\Http\Controllers\BarberController::class, 'updateBookingSettings'])->name('update-booking-settings');
                // 13. GET - Security Settings
                Route::get('/security-settings', [\App\Http\Controllers\BarberController::class, 'getSecuritySettings'])->name('security-settings');
                // 14. PUT - Update Security Settings
                Route::put('/security-settings', [\App\Http\Controllers\BarberController::class, 'updateSecuritySettings'])->name('update-security-settings');
                // 15. POST - Change Password
                Route::post('/change-password', [\App\Http\Controllers\BarberController::class, 'changePassword'])->name('change-password');
                // 16. GET - Sessions
                Route::get('/sessions', [\App\Http\Controllers\BarberController::class, 'getSessions'])->name('sessions');
                // 17. DELETE - Delete Current Session
                Route::delete('/sessions/current', [\App\Http\Controllers\BarberController::class, 'deleteCurrentSession'])->name('delete-current-session');
                // 18. DELETE - Delete All Sessions
                Route::delete('/sessions/all', [\App\Http\Controllers\BarberController::class, 'deleteAllSessions'])->name('delete-all-sessions');
                // 19. DELETE - Delete Session by ID
                Route::delete('/sessions/{sessionId}', [\App\Http\Controllers\BarberController::class, 'deleteSession'])->name('delete-session');
            });
        });
        /*
//////////////////////////////////////////////////////////////////////
        // Routes pour les favoris des utilisateurs
        Route::prefix('favorites')->name('favorites.')->group(function () {
            Route::get('/', [\App\Http\Controllers\UserFavoriteController::class, 'index'])->name('index');
            Route::get('/salons', [\App\Http\Controllers\UserFavoriteController::class, 'salons'])->name('salons');
            Route::post('/', [\App\Http\Controllers\UserFavoriteController::class, 'store'])->name('store');
            Route::get('/recommendations', [\App\Http\Controllers\UserFavoriteController::class, 'recommendations'])->name('recommendations');
            Route::put('/{id_favorite}', [\App\Http\Controllers\UserFavoriteController::class, 'update'])->name('update');
            Route::delete('/{id_favorite}', [\App\Http\Controllers\UserFavoriteController::class, 'destroy'])->name('destroy');
            Route::post('/salons/{salon_id}/visit', [\App\Http\Controllers\UserFavoriteController::class, 'recordVisit'])->name('record-visit');
            Route::delete('/salons/{salon_id}', [\App\Http\Controllers\UserFavoriteController::class, 'destroySalon'])->name('destroy-salon');
        });

        // Routes pour les salons
        Route::prefix('salons')->name('salons.')->group(function () {
            Route::post('/', [\App\Http\Controllers\SalonController::class, 'store'])->name('store');
            Route::get('/owner/my-salons', [\App\Http\Controllers\SalonController::class, 'getOwnedSalons'])->name('my-salons');
            Route::get('/{id}', [\App\Http\Controllers\SalonController::class, 'show'])->name('show');
            Route::put('/{id}', [\App\Http\Controllers\SalonController::class, 'update'])->name('update');
            Route::delete('/{id}', [\App\Http\Controllers\SalonController::class, 'destroy'])->name('destroy');
            Route::get('/{id}/stats', [\App\Http\Controllers\SalonController::class, 'getStats'])->name('stats');
            Route::post('/{id}/activate', [\App\Http\Controllers\SalonController::class, 'activate'])->name('activate');

            // Routes pour les images du salon
            Route::prefix('{id}/images')->name('images.')->group(function () {
                // Routes statiques d'abord (avant les paramétrées)
                Route::get('/', [\App\Http\Controllers\SalonController::class, 'getImages'])->name('index');
                Route::post('/', [\App\Http\Controllers\SalonController::class, 'uploadImages'])->name('upload');
                Route::post('/base64', [\App\Http\Controllers\SalonController::class, 'uploadBase64'])->name('upload-base64');
                Route::post('/upload-logo', [\App\Http\Controllers\SalonController::class, 'uploadLogoImage'])->name('upload-logo');
                Route::post('/upload-cover', [\App\Http\Controllers\SalonController::class, 'uploadCoverImage'])->name('upload-cover');
                Route::put('/reorder', [\App\Http\Controllers\SalonController::class, 'reorderImages'])->name('reorder');
                
                // Routes avec paramètres (après les statiques)
                Route::put('/{imageId}', [\App\Http\Controllers\SalonController::class, 'updateImage'])->name('update');
                Route::delete('/{imageId}', [\App\Http\Controllers\SalonController::class, 'deleteImage'])->name('delete');
                Route::post('/{imageId}/set-logo', [\App\Http\Controllers\SalonController::class, 'setLogoImage'])->name('set-logo');
                Route::post('/{imageId}/set-cover', [\App\Http\Controllers\SalonController::class, 'setCoverImage'])->name('set-cover');
            });
            // Routes pour les services du salon
            Route::prefix('{id_salon}/services')->name('services.')->group(function () {
                Route::get('/', [\App\Http\Controllers\ServicesController::class, 'index'])->name('index');
                Route::post('/', [\App\Http\Controllers\ServicesController::class, 'store'])->name('store');
            });

            // Routes pour les disponibilités du salon
            Route::prefix('{id_salon}/availabilities')->name('availabilities.')->group(function () {
                Route::get('/', [\App\Http\Controllers\SalonAvailabilitiesController::class, 'index'])->name('index');
                Route::post('/', [\App\Http\Controllers\SalonAvailabilitiesController::class, 'store'])->name('store');
            });

            // Routes pour les fermetures du salon
            Route::prefix('{id_salon}/closures')->name('closures.')->group(function () {
                Route::get('/', [\App\Http\Controllers\SalonClosuresController::class, 'index'])->name('index');
                Route::post('/', [\App\Http\Controllers\SalonClosuresController::class, 'store'])->name('store');
            });

            // Routes pour les réservations du salon (salon owner)
            Route::get('/{id}/bookings', [\App\Http\Controllers\ReservationController::class, 'getSalonBookings'])->name('bookings');
            Route::get('/{id}/walk-ins', [\App\Http\Controllers\ReservationController::class, 'getSalonWalkIns'])->name('walk-ins');
            Route::get('/{id}/cancellations', [\App\Http\Controllers\ReservationController::class, 'getSalonCancellations'])->name('cancellations');

            // Routes pour l'inventaire du salon (salon owner)
            Route::prefix('{id}/inventory')->name('inventory.')->group(function () {
                // Products
                Route::get('/products', [\App\Http\Controllers\InventoryController::class, 'getProducts'])->name('products');
                Route::post('/products', [\App\Http\Controllers\InventoryController::class, 'createProduct'])->name('create-product');
                Route::put('/products/{productId}', [\App\Http\Controllers\InventoryController::class, 'updateProduct'])->name('update-product');
                Route::delete('/products/{productId}', [\App\Http\Controllers\InventoryController::class, 'deleteProduct'])->name('delete-product');

                // Stats & Alerts
                Route::get('/stats', [\App\Http\Controllers\InventoryController::class, 'getStats'])->name('stats');
                Route::get('/alerts', [\App\Http\Controllers\InventoryController::class, 'getAlerts'])->name('alerts');
                Route::put('/alerts/{alertId}', [\App\Http\Controllers\InventoryController::class, 'updateAlertStatus'])->name('update-alert');

                // Advanced Stats
                Route::get('/consumption-stats', [\App\Http\Controllers\InventoryController::class, 'getConsumptionStats'])->name('consumption-stats');
                Route::get('/products/{productId}/history', [\App\Http\Controllers\InventoryController::class, 'getProductHistory'])->name('product-history');

                // Suppliers, Orders & Reports
                Route::get('/suppliers', [\App\Http\Controllers\InventoryController::class, 'getSuppliers'])->name('suppliers');
                Route::get('/orders', [\App\Http\Controllers\InventoryController::class, 'getOrders'])->name('orders');
                Route::get('/stock-reports', [\App\Http\Controllers\InventoryController::class, 'getStockReports'])->name('stock-reports');
            });
        });

        // Routes pour les services (standalone)
        Route::prefix('services')->name('services.')->group(function () {
            Route::get('/{id}', [\App\Http\Controllers\ServicesController::class, 'show'])->name('show');
            Route::put('/{id}', [\App\Http\Controllers\ServicesController::class, 'update'])->name('update');
            Route::delete('/{id}', [\App\Http\Controllers\ServicesController::class, 'destroy'])->name('destroy');
        });

        // Routes pour les disponibilités (standalone)
        Route::prefix('availabilities')->name('availabilities.')->group(function () {
            Route::get('/{id}', [\App\Http\Controllers\SalonAvailabilitiesController::class, 'show'])->name('show');
            Route::put('/{id}', [\App\Http\Controllers\SalonAvailabilitiesController::class, 'update'])->name('update');
            Route::delete('/{id}', [\App\Http\Controllers\SalonAvailabilitiesController::class, 'destroy'])->name('destroy');
        });

        // Routes pour les fermetures (standalone)
        Route::prefix('closures')->name('closures.')->group(function () {
            Route::get('/{id}', [\App\Http\Controllers\SalonClosuresController::class, 'show'])->name('show');
            Route::put('/{id}', [\App\Http\Controllers\SalonClosuresController::class, 'update'])->name('update');
            Route::delete('/{id}', [\App\Http\Controllers\SalonClosuresController::class, 'destroy'])->name('destroy');
        });

        // Routes pour les catégories de services
        Route::prefix('service-categories')->name('service-categories.')->group(function () {
            Route::get('/', [\App\Http\Controllers\ServiceCategoryController::class, 'index'])->name('index');
            Route::post('/', [\App\Http\Controllers\ServiceCategoryController::class, 'store'])->name('store');
            Route::get('/{id}', [\App\Http\Controllers\ServiceCategoryController::class, 'show'])->name('show');
            Route::put('/{id}', [\App\Http\Controllers\ServiceCategoryController::class, 'update'])->name('update');
            Route::delete('/{id}', [\App\Http\Controllers\ServiceCategoryController::class, 'destroy'])->name('destroy');
        });

        // Routes pour les réservations
        Route::prefix('reservations')->name('reservations.')->group(function () {
            Route::get('/', [\App\Http\Controllers\ReservationController::class, 'index'])->name('index');
            Route::post('/', [\App\Http\Controllers\ReservationController::class, 'store'])->name('store');
            Route::post('/walk-in', [\App\Http\Controllers\ReservationController::class, 'createWalkIn'])
                ->middleware('throttle:walk-in-creation')
                ->name('walk-in');
            Route::get('/{id}', [\App\Http\Controllers\ReservationController::class, 'show'])->name('show');
            Route::put('/{id}', [\App\Http\Controllers\ReservationController::class, 'update'])->name('update');
            Route::patch('/{id}/status', [\App\Http\Controllers\ReservationController::class, 'updateStatus'])->name('update-status');
            Route::post('/{id}/confirm', [\App\Http\Controllers\ReservationController::class, 'confirm'])->name('confirm');
            Route::post('/{id}/reschedule', [\App\Http\Controllers\ReservationController::class, 'reschedule'])->name('reschedule');
            Route::post('/{id}/cancel', [\App\Http\Controllers\ReservationController::class, 'cancel'])->name('cancel');
            Route::post('/{id}/assign-barber', [\App\Http\Controllers\ReservationController::class, 'assignBarber'])->name('assign-barber');
            Route::put('/{id}/change-barber', [\App\Http\Controllers\ReservationController::class, 'changeBarber'])->name('change-barber');
            Route::delete('/{id}', [\App\Http\Controllers\ReservationController::class, 'destroy'])->name('destroy');
        });

        // Routes pour les créneaux disponibles et coiffeurs
        Route::prefix('salons')->name('salons.')->group(function () {
            Route::get('/{id_salon}/availability-slots', [\App\Http\Controllers\ReservationController::class, 'getAvailableSlots'])->name('availability-slots');
            Route::get('/{id_salon}/services/{id_service}/available-barbers', [\App\Http\Controllers\ReservationController::class, 'getAvailableBarbers'])->name('available-barbers');
            Route::get('/{id_salon}/services/{id_service}/barbers/{id_barber}/available-slots', [\App\Http\Controllers\ReservationController::class, 'getBarberServiceAvailableSlots'])->name('barber-service-slots');
        });

        // Routes pour les likes du portfolio
        Route::prefix('portfolio')->name('portfolio.')->group(function () {
            Route::post('/{portfolioId}/like', [\App\Http\Controllers\BarberController::class, 'addLike'])->name('like');
            Route::delete('/{portfolioId}/like', [\App\Http\Controllers\BarberController::class, 'removeLike'])->name('unlike');
            Route::post('/{portfolioId}/save', [\App\Http\Controllers\BarberController::class, 'addSave'])->name('save');
            Route::delete('/{portfolioId}/save', [\App\Http\Controllers\BarberController::class, 'removeSave'])->name('unsave');

            // Routes pour les images (Cloudinary)
            Route::post('/{portfolioId}/images', [\App\Http\Controllers\PortfolioImageController::class, 'uploadImages'])->name('images.upload');
            Route::post('/{portfolioId}/images/base64', [\App\Http\Controllers\PortfolioImageController::class, 'uploadBase64'])->name('images.upload-base64');
            Route::delete('/{portfolioId}/images/{imageId}', [\App\Http\Controllers\PortfolioImageController::class, 'deleteImage'])->name('images.delete');
            Route::put('/{portfolioId}/images/reorder', [\App\Http\Controllers\PortfolioImageController::class, 'reorderImages'])->name('images.reorder');
        });
        */
///////////////////////////////////////////////////////////////////////
        // Routes API V1 - Tableau de bord du propriétaire du salon
        Route::prefix('v1/salon-owner')->name('v1.salon-owner.')->group(function () {
            // Dashboard Statistics & Overview
            Route::prefix('dashboard')->name('dashboard.')->group(function () {
                Route::get('/stats', [\App\Http\Controllers\API\V1\SalonOwner\DashboardController::class, 'getDashboardStats'])
                    ->name('stats');
                Route::get('/revenue', [\App\Http\Controllers\API\V1\SalonOwner\DashboardController::class, 'getRevenueOverview'])
                    ->name('revenue');
                Route::get('/bookings', [\App\Http\Controllers\API\V1\SalonOwner\DashboardController::class, 'getBookingOverview'])
                    ->name('bookings');
                Route::get('/staff', [\App\Http\Controllers\API\V1\SalonOwner\DashboardController::class, 'getStaffOverview'])
                    ->name('staff');

                // Advanced Analytics Routes (under dashboard)
                Route::prefix('analytics')->name('analytics.')->group(function () {
                    Route::get('/revenue', [\App\Http\Controllers\API\V1\SalonOwner\DashboardController::class, 'getRevenueAnalytics'])
                        ->name('revenue');
                    Route::get('/bookings', [\App\Http\Controllers\API\V1\SalonOwner\DashboardController::class, 'getBookingAnalytics'])
                        ->name('bookings');
                    Route::get('/clients', [\App\Http\Controllers\API\V1\SalonOwner\DashboardController::class, 'getClientAnalytics'])
                        ->name('clients');
                    Route::get('/services', [\App\Http\Controllers\API\V1\SalonOwner\DashboardController::class, 'getServiceAnalytics'])
                        ->name('services');
                    Route::get('/staff-performance', [\App\Http\Controllers\API\V1\SalonOwner\DashboardController::class, 'getStaffPerformance'])
                        ->name('staff-performance');
                });
            });

            // Salon Profile Routes
            Route::prefix('salon')->name('salon.')->group(function () {
                Route::post('/', [\App\Http\Controllers\API\V1\SalonOwner\SalonController::class, 'createSalon'])
                    ->name('create');
                Route::get('/me', [\App\Http\Controllers\API\V1\SalonOwner\SalonController::class, 'getMySalon'])
                    ->name('get');
                Route::put('/me', [\App\Http\Controllers\API\V1\SalonOwner\SalonController::class, 'updateSalon'])
                    ->name('update');
                Route::post('/logo', [\App\Http\Controllers\API\V1\SalonOwner\SalonController::class, 'updateLogo'])
                    ->name('update-logo');
                Route::post('/cover-image', [\App\Http\Controllers\API\V1\SalonOwner\SalonController::class, 'updateCoverImage'])
                    ->name('update-cover-image');
                Route::put('/location', [\App\Http\Controllers\API\V1\SalonOwner\SalonController::class, 'updateLocation'])
                    ->name('update-location');
                Route::put('/address', [\App\Http\Controllers\API\V1\SalonOwner\SalonController::class, 'updateAddress'])
                    ->name('update-address');
            });

            // List all salons for owner
            Route::get('/salons', [\App\Http\Controllers\API\V1\SalonOwner\SalonController::class, 'listMySalons'])
                ->name('salons.list');

            // Services Management Routes
            Route::prefix('services')->name('services.')->group(function () {
                Route::get('/', [\App\Http\Controllers\API\V1\SalonOwner\ServiceController::class, 'getServices'])
                    ->name('list');
                Route::post('/', [\App\Http\Controllers\API\V1\SalonOwner\ServiceController::class, 'createService'])
                    ->name('create');
                Route::get('/{serviceId}', [\App\Http\Controllers\API\V1\SalonOwner\ServiceController::class, 'getServiceDetails'])
                    ->name('details');
                Route::put('/{serviceId}', [\App\Http\Controllers\API\V1\SalonOwner\ServiceController::class, 'updateService'])
                    ->name('update');
                Route::delete('/{serviceId}', [\App\Http\Controllers\API\V1\SalonOwner\ServiceController::class, 'deleteService'])
                    ->name('delete');
                Route::patch('/{serviceId}/toggle-status', [\App\Http\Controllers\API\V1\SalonOwner\ServiceController::class, 'toggleServiceStatus'])
                    ->name('toggle-status');
            });

            // Categories Management Routes
            Route::prefix('categories')->name('categories.')->group(function () {
                Route::get('/', [\App\Http\Controllers\API\V1\SalonOwner\CategoryController::class, 'getCategories'])
                    ->name('list');
                Route::post('/', [\App\Http\Controllers\API\V1\SalonOwner\CategoryController::class, 'createCategory'])
                    ->name('create');
                Route::put('/{categoryId}', [\App\Http\Controllers\API\V1\SalonOwner\CategoryController::class, 'updateCategory'])
                    ->name('update');
                Route::delete('/{categoryId}', [\App\Http\Controllers\API\V1\SalonOwner\CategoryController::class, 'deleteCategory'])
                    ->name('delete');
                Route::post('/reorder', [\App\Http\Controllers\API\V1\SalonOwner\CategoryController::class, 'reorderCategories'])
                    ->name('reorder');
            });

            // Salon Settings Routes
            Route::prefix('settings')->name('settings.')->group(function () {
                Route::get('/', [\App\Http\Controllers\API\V1\SalonOwner\SalonController::class, 'getSalonSettings'])
                    ->name('get');
                Route::put('/general', [\App\Http\Controllers\API\V1\SalonOwner\SalonController::class, 'updateGeneralSettings'])
                    ->name('update-general');
                Route::put('/booking', [\App\Http\Controllers\API\V1\SalonOwner\SalonController::class, 'updateBookingSettings'])
                    ->name('update-booking');
                Route::put('/notifications', [\App\Http\Controllers\API\V1\SalonOwner\SalonController::class, 'updateNotificationSettings'])
                    ->name('update-notifications');
                Route::put('/payment', [\App\Http\Controllers\API\V1\SalonOwner\SalonController::class, 'updatePaymentSettings'])
                    ->name('update-payment');
            });

            // Availability Management Routes
            Route::prefix('availability')->name('availability.')->group(function () {
                // Weekly hours management
                Route::get('/weekly-hours', [\App\Http\Controllers\API\V1\SalonOwner\AvailabilityController::class, 'getWeeklyHours'])
                    ->name('weekly-hours');
                Route::put('/weekly-hours', [\App\Http\Controllers\API\V1\SalonOwner\AvailabilityController::class, 'updateWeeklyHours'])
                    ->name('update-weekly-hours');
                Route::post('/special-hours', [\App\Http\Controllers\API\V1\SalonOwner\AvailabilityController::class, 'setSpecialHours'])
                    ->name('set-special-hours');

                // Closures management
                Route::get('/closures', [\App\Http\Controllers\API\V1\SalonOwner\AvailabilityController::class, 'getClosures'])
                    ->name('closures');
                Route::post('/closures', [\App\Http\Controllers\API\V1\SalonOwner\AvailabilityController::class, 'addClosure'])
                    ->name('add-closure');
                Route::put('/closures/{closureId}', [\App\Http\Controllers\API\V1\SalonOwner\AvailabilityController::class, 'updateClosure'])
                    ->name('update-closure');
                Route::delete('/closures/{closureId}', [\App\Http\Controllers\API\V1\SalonOwner\AvailabilityController::class, 'removeClosure'])
                    ->name('remove-closure');

                // Exceptions management
                Route::get('/exceptions', [\App\Http\Controllers\API\V1\SalonOwner\AvailabilityController::class, 'getExceptions'])
                    ->name('exceptions');
                Route::post('/exceptions', [\App\Http\Controllers\API\V1\SalonOwner\AvailabilityController::class, 'addException'])
                    ->name('add-exception');
                Route::put('/exceptions/{exceptionId}', [\App\Http\Controllers\API\V1\SalonOwner\AvailabilityController::class, 'updateException'])
                    ->name('update-exception');
                Route::delete('/exceptions/{exceptionId}', [\App\Http\Controllers\API\V1\SalonOwner\AvailabilityController::class, 'removeException'])
                    ->name('remove-exception');
            });

            // Staff Management Routes
            Route::prefix('staff')->name('staff.')->group(function () {
                Route::get('/', [\App\Http\Controllers\API\V1\SalonOwner\StaffController::class, 'getStaff'])
                    ->name('list');
                Route::get('/{staffId}', [\App\Http\Controllers\API\V1\SalonOwner\StaffController::class, 'getStaffDetails'])
                    ->name('details');
                Route::post('/invite', [\App\Http\Controllers\API\V1\SalonOwner\StaffController::class, 'inviteStaff'])
                    ->name('invite');
                Route::put('/{staffId}', [\App\Http\Controllers\API\V1\SalonOwner\StaffController::class, 'updateStaff'])
                    ->name('update');
                Route::delete('/{staffId}', [\App\Http\Controllers\API\V1\SalonOwner\StaffController::class, 'removeStaff'])
                    ->name('remove');
                Route::put('/{staffId}/role', [\App\Http\Controllers\API\V1\SalonOwner\StaffController::class, 'updateStaffRole'])
                    ->name('update-role');
            });
        });
    });
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
