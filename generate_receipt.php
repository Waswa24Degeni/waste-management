<?php
session_start();

// Set timezone to East Africa Time
date_default_timezone_set('Africa/Dar_es_Salaam');

// Include required files
require_once 'config/database.php';
require_once 'includes/translation_helper.php';

$translator = new TranslationManager();
$language = $translator->getCurrentLanguage();

// Check if payment ID is provided
if (!isset($_GET['payment_id']) || empty($_GET['payment_id'])) {
    die("Payment ID is required");
}

$payment_id = (int)$_GET['payment_id'];
$conn = DatabaseConfig::getConnection();

try {
    // Get payment details with customer information
    $stmt = $conn->prepare("
        SELECT 
            p.*,
            c.customer_name,
            c.phone_number,
            u.full_name as collector_name
        FROM payments p
        JOIN customers c ON p.customer_id = c.id
        LEFT JOIN users u ON c.collector_id = u.id
        WHERE p.payment_id = ?
    ");
    
    if (!$stmt) {
        throw new Exception("Failed to prepare statement: " . $conn->error);
    }
    
    $stmt->bind_param("i", $payment_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        die("Payment not found");
    }
    
    $payment = $result->fetch_assoc();
    $stmt->close();

} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}

// Check if print mode
$print_mode = isset($_GET['print']) && $_GET['print'] === 'true';
?>
<!DOCTYPE html>
<html lang="<?php echo $language; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Receipt #<?php echo $payment_id; ?></title>
    <style>
        @media print {
            @page {
                size: 58mm auto;
                margin: 0;
            }
            body {
                margin: 0;
                padding: 0;
                background: white !important;
            }
            .no-print {
                display: none !important;
            }
        }
        
        body {
            font-family: 'Courier New', monospace;
            width: 58mm;
            margin: 0 auto;
            padding: 5mm;
            background-color: #f5f5f5;
            font-size: 10px;
            line-height: 1.2;
        }
        
        .receipt {
            background: white;
            padding: 3mm;
            border: 1px solid #ddd;
            border-radius: 3px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 3mm;
            border-bottom: 1px solid #000;
            padding-bottom: 2mm;
        }
        
        .logo {
            width: 20mm;
            height: 20mm;
            margin: 0 auto 2mm;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .logo img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }
        
        .company-name {
            font-weight: bold;
            font-size: 12px;
            margin: 1mm 0;
        }
        
        .company-info {
            font-size: 8px;
            line-height: 1.1;
        }
        
        .receipt-title {
            font-weight: bold;
            margin: 2mm 0;
            font-size: 11px;
            border-top: 1px solid #000;
            border-bottom: 1px solid #000;
            padding: 1mm 0;
        }
        
        .details {
            margin: 2mm 0;
        }
        
        .row {
            display: flex;
            justify-content: space-between;
            margin: 1mm 0;
            font-size: 9px;
        }
        
        .row-full {
            margin: 1mm 0;
            font-size: 9px;
        }
        
        .label {
            font-weight: bold;
        }
        
        .amount-section {
            text-align: center;
            margin: 3mm 0;
            border: 1px solid #000;
            padding: 2mm;
        }
        
        .amount {
            font-size: 14px;
            font-weight: bold;
        }
        
        .footer {
            text-align: center;
            margin-top: 3mm;
            border-top: 1px solid #000;
            padding-top: 2mm;
            font-size: 8px;
        }
        
        .separator {
            text-align: center;
            margin: 2mm 0;
            font-size: 8px;
        }
        
        .verification {
            font-size: 7px;
            word-break: break-all;
        }
        
        .buttons {
            text-align: center;
            margin: 5mm 0;
        }
        
        .btn {
            background-color: #007cba;
            color: white;
            padding: 2mm 4mm;
            text-decoration: none;
            border-radius: 2mm;
            margin: 0 1mm;
            display: inline-block;
            font-size: 10px;
        }
        
        .btn:hover {
            background-color: #005a87;
        }
        
        .btn-print {
            background-color: #28a745;
        }
        
        .btn-print:hover {
            background-color: #218838;
        }
    </style>
    <?php if ($print_mode): ?>
    <script>
        window.onload = function() {
            window.print();
        }
    </script>
    <?php endif; ?>
</head>
<body>
    <div class="receipt">
        <div class="header">
            <div class="logo">
                <img src="assets/images/k5s-logo.png" alt="K5S Logo" />
            </div>
            <div class="company-name">K5S WASTE MANAGEMENT</div>
            <div class="company-info">
                Professional Waste Collection<br>
                Dar es Salaam,<br>
                Temeke<br>
                Tel: +255 759 517 761<br>
                <!--Email: info@k5swaste.co.tz<br>-->
                TIN: 172 113 443
            </div>
        </div>

        <div class="receipt-title">
            PAYMENT RECEIPT
        </div>

        <div class="details">
            <div class="row">
                <span class="label">Receipt No:</span>
                <span>#<?php echo str_pad($payment_id, 6, '0', STR_PAD_LEFT); ?></span>
            </div>
            <div class="row">
                <span class="label">Date:</span>
                <span><?php echo date('d/m/Y H:i', strtotime($payment['payment_date'])); ?></span>
            </div>
            <div class="separator">
                ================================
            </div>
            <div class="row-full">
                <span class="label">Customer:</span>
                <?php echo htmlspecialchars($payment['customer_name']); ?>
            </div>
            <div class="row">
                <span class="label">Phone:</span><span><?php echo htmlspecialchars($payment['phone_number'] ?? 'N/A'); ?></span>
            </div>
            <div class="row-full">
                <span class="label">Collector:</span>
                <?php echo htmlspecialchars($payment['collector_name'] ?? 'Unassigned'); ?>
            </div>
            <div class="separator">
                ================================
            </div>
            <div class="row">
                <span class="label">Payment Method:</span>
                <span><?php echo ucfirst($payment['payment_method']); ?></span>
            </div>
            <?php if ($payment['reference_number']): ?>
            <div class="row-full">
                <span class="label">Reference:</span><br>
                <?php echo htmlspecialchars($payment['reference_number']); ?>
            </div>
            <?php endif; ?>
        </div>

        <div class="amount-section">
            <div class="label">AMOUNT PAID</div>
            <div class="amount">TZS <?php echo number_format($payment['amount'], 2); ?></div>
        </div>

        <?php if ($payment['notes']): ?>
        <div class="separator">
            ================================
        </div>
        <div class="row-full">
            <span class="label">Notes:</span>
            <?php echo htmlspecialchars($payment['notes']); ?>
        </div>
        <?php endif; ?>

        <div class="footer">
            <div class="separator">
                ================================
            </div>
            <div>Thank you for your payment!</div>
            <div>Keep this receipt for your records</div>
            <div style="margin: 2mm 0;">
                Generated: <?php 
                // Set timezone to East Africa Time
                date_default_timezone_set('Africa/Dar_es_Salaam');
                // Get current timestamp (not payment date)
                echo date('d/m/Y H:i:s', time()); 
                ?> EAT
            </div>
            <!--<div class="verification">
                Verification: <?php echo strtoupper(substr(md5($payment_id . $payment['payment_date']), 0, 12)); ?>
            </div>-->
            <div style="margin-top: 2mm;">
                ================================
            </div>
            <div style="font-size: 7px; margin-top: 1mm;">
                Powered by <span><strong>CodeUnion Software Tanzania</strong></span>
            </div>
        </div>
    </div>

    <?php if (!$print_mode): ?>
    <div class="buttons no-print">
        <a href="<?php echo $_SERVER['PHP_SELF'] . '?payment_id=' . $payment_id . '&print=true'; ?>" class="btn btn-print">Print Receipt</a>
        <a href="javascript:history.back()" class="btn">Back</a>
    </div>
    <?php endif; ?>
</body>
</html>
