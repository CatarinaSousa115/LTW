#!/bin/bash


DB="database.db"

# Delete the database if it exists
if [ -f "$DB" ]; then
    echo "Deleting existing $DB..."
    rm "$DB"
fi

# Run SQL scripts
echo "Creating schema..."
sqlite3 "$DB" < create.sql

echo "Populating data..."
sqlite3 "$DB" < populate.sql

echo "Adding triggers..."
sqlite3 "$DB" < triggers.sql

echo
echo "Database setup complete!"

#tr -d '\r' < setup.sh > setup_clean.sh && chmod +x setup_clean.sh && ./setup_clean.sh