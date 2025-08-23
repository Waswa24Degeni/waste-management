<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// Include the translation system
require_once 'includes/translation_helper.php';

echo "<h1>Debug Translation System</h1>";

try {
    $translator = new TranslationManager();
    echo "<p style='color: green;'>✓ TranslationManager created successfully</p>";
    
    $language = $translator->getCurrentLanguage();
    echo "<p>Current Language: <strong>$language</strong></p>";
    
    $direction = $translator->getLanguageDirection();
    echo "<p>Language Direction: <strong>$direction</strong></p>";
    
    // Test some translations
    $testKeys = ['title', 'welcome', 'company_name', 'home', 'about_us', 'services'];
    
    echo "<h2>Translation Test</h2>";
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>Key</th><th>Translation</th></tr>";
    
    foreach ($testKeys as $key) {
        $translation = $translator->translate($key);
        echo "<tr><td>$key</td><td>$translation</td></tr>";
    }
    
    echo "</table>";
    
    echo "<h2>Session Info</h2>";
    echo "<pre>" . print_r($_SESSION, true) . "</pre>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
    echo "<p>File: " . $e->getFile() . "</p>";
    echo "<p>Line: " . $e->getLine() . "</p>";
}
?>
