<?php
session_start();
require_once 'config/database.php';
require_once 'includes/auth.php';

// Check if user is admin
checkAdminAccess();

// Configure export settings
ini_set('memory_limit', '256M');
set_time_limit(300); // 5 minutes
ini_set('max_execution_time', 300);

// Initialize variables
$error_message = '';

// Helper function to format CSV data
function formatForCsv($value) {
    if (is_numeric($value)) {
        return $value;
    }
    // Remove any non-printable characters
    $value = preg_replace('/[\x00-\x1F\x7F]/', '', $value);
    return $value;
}

try {
    $conn = new mysqli($db_config['host'], $db_config['user'], $db_config['pass'], $db_config['name']);
    
    if ($conn->connect_error) {
        throw new Exception("Database connection failed: " . $conn->connect_error);
    }

    // Enable strict mode and error reporting
    $conn->query("SET SESSION sql_mode = 'STRICT_ALL_TABLES'");
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    // Get export parameters
    $export_type = filter_input(INPUT_GET, 'type', FILTER_SANITIZE_STRING);
    $format = filter_input(INPUT_GET, 'format', FILTER_SANITIZE_STRING) ?? 'csv';
    $start_date = filter_input(INPUT_GET, 'start_date', FILTER_SANITIZE_STRING);
    $end_date = filter_input(INPUT_GET, 'end_date', FILTER_SANITIZE_STRING);

    if (!in_array($export_type, ['customers', 'payments', 'employees'])) {
        throw new Exception("Invalid export type");
    }

    if (!in_array($format, ['csv', 'xlsx'])) {
        throw new Exception("Invalid export format");
    }

    // Prepare query based on export type
    switch ($export_type) {
        case 'customers':
            $sql = "SELECT 
                    c.id,
                    c.customer_name,
                    c.house_number,
                    c.street,
                    c.ward,
                    c.business_name,
                    COUNT(p.id) as total_payments,
                    COALESCE(SUM(p.amount_paid), 0) as total_amount_paid
                    FROM customers c
                    LEFT JOIN payments p ON c.id = p.customer_id
                    GROUP BY c.id
                    ORDER BY c.customer_name";
            
            $filename = "customers_export_" . date('Y-m-d');
            $headers = [
                'ID',
                'Full Name',
                'House Number',
                'Street',
                'Ward',
                'Business Name',
                'Total Payments',
                'Total Amount Paid'
            ];
            break;

        case 'payments':
            $sql = "SELECT 
                    p.id,
                    c.full_name as customer_name,
                    p.month,
                    p.amount_paid,
                    CONCAT(c.house_number, ' ', c.street, ', ', c.ward) as address,
                    p.created_at
                    FROM payments p
                    JOIN customers c ON p.customer_id = c.id
                    WHERE 1=1";

            if ($start_date) {
                $sql .= " AND DATE(p.created_at) >= ?";
            }
            if ($end_date) {
                $sql .= " AND DATE(p.created_at) <= ?";
            }
            
            $sql .= " ORDER BY p.created_at DESC";
            
            $filename = "payments_export_" . date('Y-m-d');
            $headers = [
                'ID',
                'Customer',
                'Month',
                'Amount Paid',
                'Address',
                'Payment Date'
            ];
            break;

        case 'employees':
            $sql = "SELECT 
                    id,
                    name,
                    phone,
                    created_at,
                    updated_at
                    FROM employees
                    ORDER BY name";
            
            $filename = "employees_export_" . date('Y-m-d');
            $headers = [
                'ID',
                'Name',
                'Phone',
                'Created Date',
                'Last Updated'
            ];
            break;
    }

    // Prepare and execute query
    $stmt = $conn->prepare($sql);
    
    if ($export_type === 'payments' && ($start_date || $end_date)) {
        $types = '';
        $params = [];
        
        if ($start_date) {
            $types .= 's';
            $params[] = $start_date;
        }
        if ($end_date) {
            $types .= 's';
            $params[] = $end_date;
        }
        
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
    }

    $stmt->execute();
    $result = $stmt->get_result();

    if (!$result) {
        throw new Exception("Error fetching data: " . $conn->error);
    }

    if ($format === 'csv') {
        // Set headers for CSV download
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '.csv"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $output = fopen('php://output', 'w');
        
        // Add UTF-8 BOM for Excel compatibility
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Write headers
        fputcsv($output, $headers);
        
        // Write data in batches
        $batch_size = 1000;
        $count = 0;
        
        while ($row = $result->fetch_assoc()) {
            $formatted_row = array_map('formatForCsv', $row);
            fputcsv($output, $formatted_row);
            
            $count++;
            if ($count % $batch_size === 0) {
                // Flush the output buffer periodically
                if (ob_get_length()) {
                    ob_flush();
                    flush();
                }
            }
        }
        
        fclose($output);
        
    } else {
        // XLSX format would require a library like PhpSpreadsheet
        throw new Exception("XLSX format not implemented yet");
    }

} catch (Exception $e) {
    error_log($e->getMessage());
    
    header('Content-Type: text/html; charset=utf-8');
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Export Error - Waste Management System</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="bg-gray-100 min-h-screen flex items-center justify-center px-4">
        <div class="max-w-md w-full">
            <div class="bg-white shadow-lg rounded-lg p-6">
                <div class="text-red-600 text-xl mb-4">Export Error</div>
                <p class="text-gray-700 mb-4"><?php echo htmlspecialchars($e->getMessage()); ?></p>
                <a href="javascript:history.back()" 
                   class="inline-block bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                    Go Back
                </a>
            </div>
        </div>
    </body>
    </html>
    <?php
} finally {
    if (isset($stmt)) {
        $stmt->close();
    }
    if (isset($conn)) {
        $conn->close();
    }
}
?>
