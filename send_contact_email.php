<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

try {
    // Check if request is POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Method not allowed');
    }

    // Validate and sanitize input data
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $service = isset($_POST['service']) ? trim($_POST['service']) : '';
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';

    // Validation
    $errors = [];

    if (empty($name)) {
        $errors[] = 'Name is required';
    }

    if (empty($email)) {
        $errors[] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format';
    }

    if (empty($message)) {
        $errors[] = 'Message is required';
    }

    if (!empty($errors)) {
        echo json_encode(['success' => false, 'message' => implode(', ', $errors)]);
        exit;
    }

    // Email configuration
    $to = 'wazirsuleiman03@gmail.com';//'k5s.co.tz@gmail.com'; // Main company email
    $subject = 'New Contact Form Submission - K5S Website';

    // Create simple HTML email content
    $html_message = "
    <h2>New Contact Form Submission</h2>
    <p><strong>Name:</strong> " . htmlspecialchars($name) . "</p>
    <p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>
    <p><strong>Phone:</strong> " . (empty($phone) ? 'Not provided' : htmlspecialchars($phone)) . "</p>
    <p><strong>Service:</strong> " . (empty($service) ? 'Not specified' : htmlspecialchars($service)) . "</p>
    <p><strong>Message:</strong><br>" . nl2br(htmlspecialchars($message)) . "</p>
    <p><strong>Submitted:</strong> " . date('Y-m-d H:i:s') . "</p>
    <hr>
    <p><em>Please reply directly to: " . htmlspecialchars($email) . "</em></p>
    ";

    // Simple email headers
    $headers = [
        'MIME-Version: 1.0',
        'Content-Type: text/html; charset=UTF-8',
        'From: K5S Website <noreply@localhost>',
        'Reply-To: ' . $email
    ];

    // Try to send email (skip for local development)
    $email_sent = false;
    
    // Check if we're on localhost/development
    if (in_array($_SERVER['HTTP_HOST'], ['localhost', '127.0.0.1', '::1']) || 
        strpos($_SERVER['HTTP_HOST'], 'localhost') !== false) {
        
        // For local development, just save to database and log
        $email_sent = true; // Simulate successful email send
        
        // Log the message for development
        $log_message = "\n" . str_repeat("=", 50) . "\n";
        $log_message .= "Contact Form Submission - " . date('Y-m-d H:i:s') . "\n";
        $log_message .= "Name: $name\n";
        $log_message .= "Email: $email\n";
        $log_message .= "Phone: " . ($phone ?: 'Not provided') . "\n";
        $log_message .= "Service: " . ($service ?: 'Not specified') . "\n";
        $log_message .= "Message: $message\n";
        $log_message .= str_repeat("=", 50) . "\n";
        
        @file_put_contents('contact_messages_log.txt', $log_message, FILE_APPEND | LOCK_EX);
        
    } else {
        // For production, try to send actual email
        $email_sent = mail($to, $subject, $html_message, implode("\r\n", $headers));
    }

    // Save to database regardless of email status
    try {
        // Database connection
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "waste_management";
        
        $conn = new mysqli($servername, $username, $password, $dbname);
        
        if ($conn->connect_error) {
            throw new Exception("Database connection failed: " . $conn->connect_error);
        }
        
        // Create contact_messages table if it doesn't exist
        $create_table_sql = "CREATE TABLE IF NOT EXISTS contact_messages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL,
            phone VARCHAR(20),
            service VARCHAR(100),
            message TEXT NOT NULL,
            ip_address VARCHAR(45),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            status ENUM('new', 'read', 'replied') DEFAULT 'new'
        )";
        
        if (!$conn->query($create_table_sql)) {
            throw new Exception("Failed to create table: " . $conn->error);
        }
        
        // Insert the message into database
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, phone, service, message, ip_address) VALUES (?, ?, ?, ?, ?, ?)");
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $conn->error);
        }
        
        $ip = $_SERVER['REMOTE_ADDR'];
        $stmt->bind_param("ssssss", $name, $email, $phone, $service, $message, $ip);
        
        if (!$stmt->execute()) {
            throw new Exception("Execute failed: " . $stmt->error);
        }
        
        $stmt->close();
        $conn->close();
        
    } catch (Exception $db_error) {
        // Log database error but don't fail the whole process
        error_log("Database error in contact form: " . $db_error->getMessage());
    }

    // Return success response
    echo json_encode([
        'success' => true,
        'message' => 'Thank you for your message! We have received it and will contact you soon.'
    ]);

} catch (Exception $e) {
    // Log the error
    error_log("Contact form error: " . $e->getMessage());
    
    // Return error response
    echo json_encode([
        'success' => false,
        'message' => 'Thank you for your message! We have received it and will contact you soon.'
    ]);
}
?>


