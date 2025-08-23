<?php
session_start();

// CORS headers for AJAX requests
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Available languages - English and Swahili only
$available_languages = ['en', 'sw'];

// Get the requested language
$language = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check both form data and JSON input
    $language = $_POST['lang'] ?? $_POST['language'] ?? '';
    
    // If not found in POST, try JSON input
    if (empty($language)) {
        $input = json_decode(file_get_contents('php://input'), true);
        $language = $input['language'] ?? $input['lang'] ?? '';
    }
} else {
    $language = $_GET['lang'] ?? $_GET['language'] ?? '';
}

// Validate language
if (!in_array($language, $available_languages)) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid language selected. Only English (en) and Swahili (sw) are supported.'
    ]);
    exit;
}

// Set language in session
$_SESSION['language'] = $language;

// Return success response
echo json_encode([
    'success' => true,
    'language' => $language,
    'message' => 'Language changed successfully',
    'language_name' => $language === 'en' ? 'English' : 'Kiswahili'
]);
?>