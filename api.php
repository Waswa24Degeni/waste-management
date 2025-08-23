<?php
header('Content-Type: application/json');
require_once 'config/database.php';
require_once 'includes/auth.php';

$method = $_SERVER['REQUEST_METHOD'];
$endpoint = $_SERVER['REQUEST_URI'];

if ($method == 'GET' && preg_match('/\/api\/customers$/', $endpoint)) {
    $sql = "SELECT * FROM customers";
    $result = $conn->query($sql);
    $customers = [];
    while ($row = $result->fetch_assoc()) {
        $customers[] = $row;
    }
    echo json_encode($customers);
} elseif ($method == 'POST' && preg_match('/\/api\/payments$/', $endpoint)) {
    $data = json_decode(file_get_contents('php://input'), true);
    $customer_id = $data['customer_id'];
    $month = $data['month'];
    $amount = $data['amount'];
    $sql = "INSERT INTO payments (customer_id, month, amount_paid) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE amount_paid = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isdd", $customer_id, $month, $amount, $amount);
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Payment processing failed']);
    }
    $stmt->close();
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Endpoint not found']);
}
$conn->close();
?>