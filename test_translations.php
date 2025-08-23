<?php
session_start();

// Test if translations work
require_once 'includes/translation_helper.php';

$translator = new TranslationManager();

echo "<h1>Translation Test</h1>";
echo "<p>Current Language: " . $translator->getCurrentLanguage() . "</p>";
echo "<p>Title Translation: " . $translator->translate('title') . "</p>";
echo "<p>Welcome Translation: " . $translator->translate('welcome') . "</p>";
echo "<p>Company Name: " . $translator->translate('company_name') . "</p>";

// Test language switch
$_SESSION['language'] = 'sw';
$translator2 = new TranslationManager();
echo "<hr>";
echo "<h2>After switching to Swahili:</h2>";
echo "<p>Current Language: " . $translator2->getCurrentLanguage() . "</p>";
echo "<p>Title Translation: " . $translator2->translate('title') . "</p>";
echo "<p>Welcome Translation: " . $translator2->translate('welcome') . "</p>";
echo "<p>Company Name: " . $translator2->translate('company_name') . "</p>";
?>
