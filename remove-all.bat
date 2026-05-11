@echo off
echo ==========================================
echo   STOPPING RETOBLUTO MICROSERVICES
echo ==========================================
echo.

echo [1/2] Stopping and removing containers...
docker compose down

echo.
echo [2/2] Checking remaining containers...
docker ps

echo.
echo ==========================================
echo   RETOBLUTO MICROSERVICES STOPPED
echo ==========================================
echo.
echo Database volumes are NOT deleted.
echo Data inside MySQL volume is still stored,
echo but it will be reset again when start-all.bat runs
echo because start-all.bat uses migrate:fresh.
echo.
echo If you want to delete database volumes completely,
echo run manually:
echo docker compose down -v
echo.
echo ==========================================
pause