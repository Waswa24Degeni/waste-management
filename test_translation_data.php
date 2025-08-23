<?php
header('Content-Type: application/json');
session_start();

try {
    require_once 'includes/translation_helper.php';
    
    $translator = new TranslationManager();
    $currentLang = $translator->getCurrentLanguage();
    
    // Get sample translations
    $sampleKeys = ['title', 'welcome', 'company_name', 'home', 'about_us', 'services', 'our_mission'];
    $translations = [];
    
    foreach ($sampleKeys as $key) {
        $translations[$key] = $translator->translate($key);
    }
    
    echo json_encode([
        'success' => true,
        'language' => $currentLang,
        'translations' => $translations,
        'session' => $_SESSION
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine()
    ]);
}
?>
