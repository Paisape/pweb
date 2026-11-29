<?php
include_once __DIR__ . '/../include.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$source = trim($_POST['source'] ?? 'website');

if (!$email) {
    echo json_encode(['status' => 'error', 'message' => 'Please enter a valid email address.']);
    exit;
}

try {
    $pdo = getDB();
    // Check if email already exists
    $check = $pdo->prepare("SELECT id, status FROM subscribers WHERE email = ?");
    $check->execute([$email]);
    $existing = $check->fetch();

    if ($existing) {
        if ($existing['status'] === 'unsubscribed') {
            echo json_encode(['status' => 'info', 'message' => 'This address was previously unsubscribed. To respect your privacy, please contact support to reactivate.']);
            exit;
        }
        echo json_encode(['status' => 'success', 'message' => 'You are already subscribed!']);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO subscribers (email, source, status) VALUES (?, ?, 'active')");
    $stmt->execute([$email, $source]);
    
    echo json_encode(['status' => 'success', 'message' => 'Thank you for subscribing! You are on the list.']);
} catch (Exception $e) {
    error_log("Subscribe Exception: " . $e->getMessage());
    echo json_encode(['status' => 'error', 'message' => 'Subscription failed. Please try again.']);
}
exit;
