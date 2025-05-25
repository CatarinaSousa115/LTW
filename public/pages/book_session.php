<?php
session_start();
$userId = $_SESSION['user_id'] ?? null;



if (!isset($_SESSION['user_id'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'You must be logged in to book a session']);
    exit();
}

if (isset($_SESSION['role']) && in_array($_SESSION['role'], ['tutor'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Only students can book sessions']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);
$sessionId = isset($data['session_id']) ? (int)$data['session_id'] : 0;

if ($sessionId <= 0) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Invalid session ID']);
    exit();
}

try {
    $dbPath = __DIR__ . '/../../database/database.db';
    $db = new PDO("sqlite:$dbPath");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


    $checkStmt = $db->prepare("SELECT 1 FROM Subscription WHERE user_id = :user_id AND session_id = :session_id");
    $checkStmt->bindParam(':user_id', $_SESSION['user_id'], PDO::PARAM_INT);
    $checkStmt->bindParam(':session_id', $sessionId, PDO::PARAM_INT);
    $checkStmt->execute();
    
    if ($checkStmt->fetch()) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'You are already registered for this session']);
        exit();
    }

    $sessionStmt = $db->prepare("SELECT start_time, end_time FROM TutoringSession WHERE id = :session_id");
    $sessionStmt->execute([':session_id' => $sessionId]);
    $session = $sessionStmt->fetch(PDO::FETCH_ASSOC);

    if ($session) {
        $newStart = $session['start_time'];
        $newEnd = $session['end_time'];

        $conflictStmt = $db->prepare("
            SELECT 1 FROM Subscription sub
            JOIN TutoringSession ts ON sub.session_id = ts.id
            WHERE sub.user_id = :user_id
            AND :new_start < ts.end_time
            AND :new_end > ts.start_time
        ");
        $conflictStmt->execute([
            ':user_id' => $_SESSION['user_id'],
            ':new_start' => $newStart,
            ':new_end' => $newEnd
        ]);

        if ($conflictStmt->fetch()) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'You already have a session at this time.']);
            exit();
        }
    }

    // Check if the session is already booked by any user
    $availabilityStmt = $db->prepare("SELECT COUNT(*) as count FROM Subscription WHERE session_id = :session_id");
    $availabilityStmt->bindParam(':session_id', $sessionId, PDO::PARAM_INT);
    $availabilityStmt->execute();
    $availability = $availabilityStmt->fetch(PDO::FETCH_ASSOC);

    if ($availability && $availability['count'] > 0) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'This session has already been booked by another user.']);
        exit();
    }

    // Create subscription
    $insertStmt = $db->prepare("INSERT INTO Subscription (user_id, session_id) VALUES (:user_id, :session_id)");
    $insertStmt->bindParam(':user_id', $_SESSION['user_id'], PDO::PARAM_INT);
    $insertStmt->bindParam(':session_id', $sessionId, PDO::PARAM_INT);
    $insertStmt->execute();

    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'message' => 'Successfully registered for the session']);
    
} catch (Exception $e) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}