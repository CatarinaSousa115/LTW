-- UML Diagram: https://www.figma.com/board/RsK2rLz4OSzpTExc1YQxea/LTW-Database?node-id=105-941&t=im9N3WMjePzROZt1-1 

-- Drop existing tables if they exist
DROP TABLE IF EXISTS "User";
DROP TABLE IF EXISTS "Category";
DROP TABLE IF EXISTS "TutoringSession";
DROP TABLE IF EXISTS "Review";
DROP TABLE IF EXISTS "Subscription";
DROP TABLE IF EXISTS "SessionCategory";
DROP TABLE IF EXISTS "Transaction";
DROP TABLE IF EXISTS "Message";
DROP TABLE IF EXISTS "UserCategory";
DROP TABLE IF EXISTS "TutorApplication";

-- User Table
CREATE TABLE "User" (
    "id" INTEGER PRIMARY KEY AUTOINCREMENT,
    "name" TEXT NOT NULL,
    "email" TEXT NOT NULL UNIQUE,
    "password" TEXT NOT NULL,
    "phone_number" TEXT NOT NULL UNIQUE,
    "role" TEXT NOT NULL,  -- probation, tutor, tutee, both
    "hours" INTEGER NOT NULL DEFAULT 0,
    "application_status" TEXT DEFAULT 'none',  -- none, pending, accepted, rejected
    "bio" TEXT,
    "experience" TEXT,
    "students" INTEGER NOT NULL DEFAULT 0,
    "classes" INTEGER NOT NULL DEFAULT 0,
    "photo" TEXT,
    "rating" FLOAT
);


-- Category Table
CREATE TABLE "Category" (
    "id" INTEGER NOT NULL PRIMARY KEY,
    "name" TEXT NOT NULL UNIQUE
);

-- Tutoring Session Table
CREATE TABLE "TutoringSession" (
    "id" INTEGER NOT NULL PRIMARY KEY,
    "title" TEXT NOT NULL,
    "description" TEXT NOT NULL,
    "user_id" INTEGER NOT NULL,
    "price" FLOAT NOT NULL CHECK("price" > 0),
    "start_time" DATETIME NOT NULL,
    "end_time" DATETIME NOT NULL,
    "photo" TEXT,
    FOREIGN KEY("user_id") REFERENCES "User"("id") ON DELETE CASCADE
);

-- Review Table
CREATE TABLE "Review" (
    "id" INTEGER NOT NULL PRIMARY KEY,
    "session_id" INTEGER NOT NULL,
    "user_id" INTEGER NOT NULL,
    "rating" INTEGER NOT NULL CHECK("rating" BETWEEN 1 AND 5),
    "comment" TEXT,
    "date" DATETIME NOT NULL,
    FOREIGN KEY("session_id") REFERENCES "TutoringSession"("id") ON DELETE CASCADE,
    FOREIGN KEY("user_id") REFERENCES "User"("id") ON DELETE CASCADE
    
);

-- Subscription Table (Users subscribing to sessions)
CREATE TABLE "Subscription" (
    "user_id" INTEGER NOT NULL,
    "session_id" INTEGER NOT NULL,
    PRIMARY KEY("user_id", "session_id"),
    UNIQUE("session_id"),
    FOREIGN KEY("user_id") REFERENCES "User"("id") ON DELETE CASCADE,
    FOREIGN KEY("session_id") REFERENCES "TutoringSession"("id") ON DELETE CASCADE
);

-- Many-to-Many Relationship: Sessions and Categories
CREATE TABLE "SessionCategory" (
    "session_id" INTEGER NOT NULL,
    "category_id" INTEGER NOT NULL,
    PRIMARY KEY("session_id", "category_id"),
    FOREIGN KEY("session_id") REFERENCES "TutoringSession"("id") ON DELETE CASCADE,
    FOREIGN KEY("category_id") REFERENCES "Category"("id")
);

-- Transaction Table
CREATE TABLE "Transaction" (
    "id" INTEGER NOT NULL PRIMARY KEY,
    "session_id" INTEGER NOT NULL,
    "client_id" INTEGER NOT NULL,
    "tutor_id" INTEGER NOT NULL,
    "amount" FLOAT NOT NULL CHECK("amount" > 0),
    "status" TEXT NOT NULL CHECK("status" IN ('Pending', 'Completed', 'Cancelled')),
    "timestamp" DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY("session_id") REFERENCES "TutoringSession"("id") ON DELETE CASCADE,
    FOREIGN KEY("client_id") REFERENCES "User"("id") ON DELETE CASCADE,
    FOREIGN KEY("tutor_id") REFERENCES "User"("id") ON DELETE CASCADE
);

-- Messaging Table
CREATE TABLE "Message" (
    "id" INTEGER PRIMARY KEY AUTOINCREMENT,
    "sender_id" INTEGER NOT NULL,
    "receiver_id" INTEGER NOT NULL,
    "message" TEXT NOT NULL,
    "timestamp" DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY("sender_id") REFERENCES "User"("id") ON DELETE CASCADE,
    FOREIGN KEY("receiver_id") REFERENCES "User"("id") ON DELETE CASCADE
);

-- User/Category table for tutors
CREATE TABLE "UserCategory" (
    "user_id" INTEGER NOT NULL,
    "category_id" INTEGER NOT NULL,
    PRIMARY KEY("user_id", "category_id"),
    FOREIGN KEY("user_id") REFERENCES "User"("id") ON DELETE CASCADE,
    FOREIGN KEY("category_id") REFERENCES "Category"("id")
);

-- Tutor Application Table
CREATE TABLE "TutorApplication" (
    "id" INTEGER PRIMARY KEY AUTOINCREMENT,
    "user_id" INTEGER NOT NULL,
    "bio" TEXT NOT NULL,
    "experience" TEXT NOT NULL,
    "status" TEXT NOT NULL CHECK("status" IN ('Pending', 'Accepted', 'Rejected')),
    "submitted_at" DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY("user_id") REFERENCES "User"("id") ON DELETE CASCADE
);
