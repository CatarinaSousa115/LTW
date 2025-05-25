UPDATE "User"
SET application_status = 'rejected'
WHERE id = (SELECT MAX(id) FROM "User");