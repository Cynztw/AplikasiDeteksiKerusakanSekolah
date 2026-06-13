@echo off
REM SMARTFIX Database Initialization Script for Windows

echo ===== SMARTFIX Setup Script =====
echo.
echo Pilih driver database:
echo 1. MySQL
echo 2. PostgreSQL
set /p db_choice="Pilihan (1/2): "

if "%db_choice%"=="1" (
    echo.
    echo ===== Setup MySQL =====
    set /p db_host="MySQL Host [localhost]: "
    if "%db_host%"=="" set db_host=localhost
    
    set /p db_user="MySQL User [root]: "
    if "%db_user%"=="" set db_user=root
    
    setlocal enabledelayedexpansion
    set /p "db_pass=MySQL Password: "
    
    echo Creating database...
    mysql -h %db_host% -u %db_user% -p%db_pass% -e "CREATE DATABASE IF NOT EXISTS smartfix CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" 2>nul
    mysql -h %db_host% -u %db_user% -p%db_pass% smartfix < database\schema.sql 2>nul
    
    echo √ MySQL database created successfully!
    
) else if "%db_choice%"=="2" (
    echo.
    echo ===== Setup PostgreSQL =====
    set /p db_user="PostgreSQL User [postgres]: "
    if "%db_user%"=="" set db_user=postgres
    
    echo Creating database...
    psql -U %db_user% -d postgres -c "CREATE DATABASE smartfix WITH ENCODING 'UTF8';" 2>nul
    psql -U %db_user% -d smartfix -f database\schema.sql 2>nul
    
    echo √ PostgreSQL database created successfully!
    
) else (
    echo × Invalid choice
    exit /b 1
)

echo.
echo ===== Creating Uploads Directories =====
if not exist "public\uploads" mkdir public\uploads
if not exist "public\uploads\reports" mkdir public\uploads\reports
if not exist "public\uploads\evidence" mkdir public\uploads\evidence

echo √ Directories created successfully!

echo.
echo ===== Setup Complete =====
echo.
echo Next steps:
echo 1. Edit config/database.php with your credentials
echo 2. Set DB_DRIVER in config/constants.php
echo 3. Visit http://localhost/SMARTFIX/public/
echo.
echo Default credentials:
echo Admin: admin@smartfix.local / admin123
echo Student: budi@smartfix.local / student123
echo Maintenance: teknisi.listrik@smartfix.local / maint123
echo.
pause
