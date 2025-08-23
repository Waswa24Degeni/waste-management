<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Language Test</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .test-section { margin: 20px 0; padding: 20px; border: 1px solid #ccc; border-radius: 8px; }
        .success { background-color: #d4edda; color: #155724; }
        .error { background-color: #f8d7da; color: #721c24; }
        button { padding: 10px 20px; margin: 5px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #0056b3; }
    </style>
</head>
<body>
    <h1>K5S Language System Test</h1>
    
    <div class="test-section">
        <h2>Current Language Test</h2>
        <p><strong>Language:</strong> <span id="current-lang">Loading...</span></p>
        <p><strong>Sample Translations:</strong></p>
        <ul id="translations-list">
            <li>Loading...</li>
        </ul>
    </div>
    
    <div class="test-section">
        <h2>Language Switching Test</h2>
        <button onclick="switchLanguage('en')">Switch to English</button>
        <button onclick="switchLanguage('sw')">Switch to Swahili</button>
        <div id="switch-result"></div>
    </div>
    
    <div class="test-section">
        <h2>Translation System Status</h2>
        <div id="system-status">Checking...</div>
    </div>

    <script>
        // Load current translations
        function loadCurrentTranslations() {
            fetch('test_translation_data.php')
                .then(response => response.json())
                .then(data => {
                    document.getElementById('current-lang').textContent = data.language;
                    
                    const list = document.getElementById('translations-list');
                    list.innerHTML = '';
                    
                    Object.entries(data.translations).forEach(([key, value]) => {
                        const li = document.createElement('li');
                        li.innerHTML = `<strong>${key}:</strong> ${value}`;
                        list.appendChild(li);
                    });
                    
                    document.getElementById('system-status').innerHTML = 
                        '<span class="success">✓ Translation system is working properly</span>';
                })
                .catch(error => {
                    document.getElementById('system-status').innerHTML = 
                        '<span class="error">✗ Translation system error: ' + error + '</span>';
                });
        }

        // Switch language
        function switchLanguage(lang) {
            const resultDiv = document.getElementById('switch-result');
            resultDiv.innerHTML = '<p>Switching language...</p>';
            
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
                if (data.success) {
                    resultDiv.innerHTML = '<p class="success">✓ Language switched successfully to ' + data.language_name + '</p>';
                    setTimeout(() => {
                        loadCurrentTranslations();
                        resultDiv.innerHTML = '';
                    }, 2000);
                } else {
                    resultDiv.innerHTML = '<p class="error">✗ Failed to switch language: ' + data.message + '</p>';
                }
            })
            .catch(error => {
                resultDiv.innerHTML = '<p class="error">✗ Error: ' + error + '</p>';
            });
        }

        // Load on page load
        loadCurrentTranslations();
    </script>
</body>
</html>
