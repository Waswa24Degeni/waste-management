<?php
session_start();

echo "<h1>Test Language Switching</h1>";

// First, let's see current session
echo "<h2>Current Session:</h2>";
echo "<pre>" . print_r($_SESSION, true) . "</pre>";

// Test English
echo "<h2>Testing English:</h2>";
$_SESSION['language'] = 'en';
require_once 'includes/translation_helper.php';
$translator = new TranslationManager();
echo "Current Language: " . $translator->getCurrentLanguage() . "<br>";
echo "Title: " . $translator->translate('title') . "<br>";
echo "Company Name: " . $translator->translate('company_name') . "<br>";

// Test Swahili
echo "<h2>Testing Swahili:</h2>";
$_SESSION['language'] = 'sw';
$translator2 = new TranslationManager();
echo "Current Language: " . $translator2->getCurrentLanguage() . "<br>";
echo "Title: " . $translator2->translate('title') . "<br>";
echo "Company Name: " . $translator2->translate('company_name') . "<br>";

// Test the AJAX endpoint
echo "<h2>Testing AJAX Endpoint:</h2>";
echo "<button onclick='testLanguageSwitch(\"en\")'>Switch to English</button>";
echo "<button onclick='testLanguageSwitch(\"sw\")'>Switch to Swahili</button>";
echo "<div id='result'></div>";

echo "<script>
function testLanguageSwitch(lang) {
    fetch('set_language.php', {
        method: 'POST',
        headers: { 
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({ language: lang })
    })
    .then(response => response.json())
    .then(data => {
        document.getElementById('result').innerHTML = '<h3>Result:</h3><pre>' + JSON.stringify(data, null, 2) + '</pre>';
        if (data.success) {
            setTimeout(() => location.reload(), 1000);
        }
    })
    .catch(error => {
        document.getElementById('result').innerHTML = '<h3>Error:</h3><pre>' + error + '</pre>';
    });
}
</script>";
?>
