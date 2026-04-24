<?php
/**
 * Script de debug détaillé pour les flux RSS
 */

require_once 'lib/RSSFeedParser.php';

echo "<pre style='background: #f5f5f5; padding: 20px; font-family: monospace;'>";
echo "🔍 DEBUG RSS FEED PARSER\n";
echo "=============================================\n\n";

// Test 1 : Vérifier que la classe existe
echo "✅ Classe RSSFeedParser chargée\n\n";

// Test 2 : Créer une instance
try {
    $parser = new RSSFeedParser();
    echo "✅ Instance RSSFeedParser créée\n\n";
} catch (Exception $e) {
    echo "❌ Erreur création instance: " . $e->getMessage() . "\n\n";
    exit;
}

// Test 3 : Tester les flux RSS directement
echo "🌐 TEST D'ACCÈS AUX FLUX RSS\n";
echo "---------------------------------------------\n";

$test_urls = [
    'SAP Blog' => 'https://www.sap.com/about/newsroom/press-releases/rss',
    'SAP Community' => 'https://blogs.sap.com/feed/',
    'SAP Insights AI' => 'https://www.sap.com/insights/tag/artificial-intelligence/rss',
    'SAP ML Blog' => 'https://blogs.sap.com/tag/machine-learning/feed/',
    'SAP HANA' => 'https://blogs.sap.com/tag/sap-hana/feed/',
    'SAP BTP' => 'https://blogs.sap.com/tag/sap-btp/feed/',
    'Medium SAP' => 'https://medium.com/feed/tag/sap',
];

foreach ($test_urls as $name => $url) {
    $response = @file_get_contents($url, false, stream_context_create(['http' => ['timeout' => 5]]));
    if ($response !== false && !empty($response)) {
        $is_valid_xml = @simplexml_load_string($response) !== false;
        $status = $is_valid_xml ? '✅ OK' : '⚠️ Invalid XML';
    } else {
        $status = '❌ No response';
    }
    echo "$status - $name\n";
}

echo "\n";

// Test 4 : Récupérer et afficher les articles
echo "📰 ARTICLES TROUVÉS\n";
echo "---------------------------------------------\n";

$articles = $parser->getArticles(20);

if (empty($articles)) {
    echo "❌ Aucun article trouvé!\n\n";
} else {
    echo "✅ " . count($articles) . " article(s) trouvé(s)\n\n";
    
    foreach ($articles as $idx => $article) {
        echo ($idx + 1) . ". " . $article['title'] . "\n";
        echo "   Score: " . ($article['score'] ?? 'N/A') . "\n";
        echo "   Date: " . $article['date'] . "\n";
        echo "   Source: " . $article['source'] . "\n";
        echo "   Link: " . $article['link'] . "\n";
        echo "   Description: " . substr($article['description'], 0, 100) . "...\n\n";
    }
}

// Test 5 : Vérifier le cache
echo "💾 CACHE STATUS\n";
echo "---------------------------------------------\n";
$cache_dir = 'cache/rss/';
$cache_files = glob($cache_dir . '*.json');
echo "Cache directory: $cache_dir\n";
echo "Cache files: " . count($cache_files) . "\n";
if (!empty($cache_files)) {
    foreach ($cache_files as $file) {
        $size = filesize($file);
        $mtime = date('Y-m-d H:i:s', filemtime($file));
        echo "  - " . basename($file) . " (" . $size . " bytes, $mtime)\n";
    }
}

echo "\n";
echo "=============================================\n";
echo "FIN DU DEBUG\n";
echo "</pre>";
?>
