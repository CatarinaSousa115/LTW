-- 1. Create a Transaction when a User Subscribes to a Session
CREATE TRIGGER create_transaction_after_subscription
AFTER INSERT ON Subscription
BEGIN
    INSERT INTO "Transaction" (
        session_id,
        client_id,
        tutor_id,
        amount,
        status
    )
    SELECT
        NEW.session_id,
        NEW.user_id,
        ts.user_id,
        ts.price,
        'Pending'
    FROM "TutoringSession" ts
    WHERE ts.id = NEW.session_id;
END;

-- 2. Mark Transaction as Completed When a Review is Left
CREATE TRIGGER complete_transaction_after_review
AFTER INSERT ON Review
BEGIN
    UPDATE "Transaction"
    SET status = 'Completed'
    WHERE session_id = NEW.session_id
      AND client_id = NEW.user_id
      AND status = 'Pending';
END;

-- 3. Prevent a Tutor from Scheduling Overlapping Sessions
CREATE TRIGGER prevent_overlapping_sessions
BEFORE INSERT ON TutoringSession
BEGIN
    SELECT
        CASE
            WHEN EXISTS (
                SELECT 1 FROM TutoringSession
                WHERE user_id = NEW.user_id
                AND (
                    (NEW.start_time BETWEEN start_time AND end_time)
                    OR
                    (NEW.end_time BETWEEN start_time AND end_time)
                    OR
                    (start_time BETWEEN NEW.start_time AND NEW.end_time)
                )
            )
            THEN RAISE(ABORT, 'Session time overlaps with an existing session.')
        END;
END;

-- 4. Cleanup: Delete Related Records When a Session is Deleted
CREATE TRIGGER delete_related_on_session_delete
AFTER DELETE ON TutoringSession
BEGIN
    DELETE FROM Subscription WHERE session_id = OLD.id;
    DELETE FROM SessionCategory WHERE session_id = OLD.id;
    DELETE FROM "Transaction" WHERE session_id = OLD.id;
    DELETE FROM Review WHERE session_id = OLD.id;
END;
