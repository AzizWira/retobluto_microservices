@echo off
echo ==========================================
echo   STARTING RETOBLUTO MICROSERVICES
echo ==========================================
echo.

echo [1/7] Starting Docker containers...
docker compose up -d --build

echo.
echo [2/7] Waiting for containers to initialize...
timeout /t 15 /nobreak > nul

echo.
echo [3/7] Clearing Laravel config cache...

docker exec iae_auth_service_app php artisan config:clear
docker exec iae_member_service_app php artisan config:clear
docker exec iae_field_service_app php artisan config:clear
docker exec iae_booking_service_app php artisan config:clear

echo.
echo [4/7] Clearing Laravel application cache...

docker exec iae_auth_service_app php artisan cache:clear
docker exec iae_member_service_app php artisan cache:clear
docker exec iae_field_service_app php artisan cache:clear
docker exec iae_booking_service_app php artisan cache:clear

echo.
echo [5/7] Resetting databases and running migrations...

echo Resetting Auth Service database WITHOUT seeder...
docker exec iae_auth_service_app php artisan migrate:fresh --force

echo Resetting Member Service database WITH seeder...
docker exec iae_member_service_app php artisan migrate:fresh --seed --force

echo Resetting Field Service database WITH seeder...
docker exec iae_field_service_app php artisan migrate:fresh --seed --force

echo Resetting Booking Service database WITH seeder...
docker exec iae_booking_service_app php artisan migrate:fresh --seed --force

echo.
echo [6/7] Restarting Booking Queue Worker...

docker start iae_booking_queue_worker > nul 2>&1
docker restart iae_booking_queue_worker > nul 2>&1

echo.
echo [7/7] Showing container status...

echo.
echo ==========================================
echo   CONTAINER STATUS
echo ==========================================
docker ps

echo.
echo ==========================================
echo   RETOBLUTO MICROSERVICES STARTED
echo ==========================================
echo.
echo Auth Service      : http://localhost:8001
echo Member Service    : http://localhost:8002
echo Field Service     : http://localhost:8003
echo Booking Service   : http://localhost:8004
echo phpMyAdmin        : http://localhost:8080
echo Redis             : localhost:6379
echo Queue Worker      : iae_booking_queue_worker
echo.
echo ==========================================
echo   DATABASE RESET COMPLETE
echo ==========================================
echo Auth database    : migrated only, no seeder
echo Member database  : migrated and seeded
echo Field database   : migrated and seeded
echo Booking database : migrated and seeded
echo.
echo WARNING:
echo Old data has been deleted and replaced with fresh seeder data.
echo ==========================================
pause