@echo off
set DB=database.db

REM Delete the database if it exists
if exist %DB% (
    echo Deleting existing %DB%...
    del %DB%
)

REM Run SQL scripts
echo Creating schema...
sqlite3 %DB% < create.sql

echo Populating data...
sqlite3 %DB% < populate.sql

echo Adding triggers...
sqlite3 %DB% < triggers.sql

echo.
echo Database setup complete!
pause
