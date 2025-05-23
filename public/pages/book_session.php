<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'You must be logged in to book a session']);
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

    // Check if already subscribed
    $checkStmt = $db->prepare("SELECT 1 FROM Subscription WHERE user_id = :user_id AND session_id = :session_id");
    $checkStmt->bindParam(':user_id', $_SESSION['user_id'], PDO::PARAM_INT);
    $checkStmt->bindParam(':session_id', $sessionId, PDO::PARAM_INT);
    $checkStmt->execute();
    
    if ($checkStmt->fetch()) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'You are already registered for this session']);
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