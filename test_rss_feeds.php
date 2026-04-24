<?php
/**
 * Script de test pour vérifier les flux RSS SAP
 */

require_once 'lib/RSSFeedParser.php';

echo "🔍 Test des flux RSS SAP + IA\n";
echo "================================\n\n";

$parser = new RSSFeedParser();
$articles = $parser->getArticles(20);

if (empty($articles)) {
    echo "❌ Aucun article trouvé. Les flux RSS peuvent ne pas être accessibles.\n\n";
    echo "📋 Vérification des URLs...\n";
    
    $feeds = [
        'SAP News & Press Releases' => 'https://www.sap.com/about/newsroom/press-releases/rss',
        'SAP Community Blog' => 'https://blogs.sap.com/feed/',
        'SAP Insights - AI' => 'https://www.sap.com/insights/tag/artificial-intelligence/rss',
        'SAP Machine Learning Blog' => 'https://blogs.sap.com/tag/machine-learning/feed/',
        'SAP HANA Blog' => 'https://blogs.sap.com/tag/sap-hana/feed/',
        'SAP BTP' => 'https://blogs.sap.com/tag/sap-btp/feed/',
        'SAP Analytics Cloud' => 'https://blogs.sap.com/tag/sap-analytics-cloud/feed/',
        'SAP SuccessFactors' => 'https://blogs.sap.com/tag/sap-successfactors/feed/'
    ];
    
    foreach ($feeds as $name => $url) {
        $response = @fopen($url, 'r');
        if ($response) {
            echo "✅ $name - ACCESSIBLE\n";
            fclose($response);
        } else {
            echo "❌ $name - NON ACCESSIBLE\n";
            echo "   URL: $url\n";
        }
    }
} else {
    echo "✅ " . count($articles) . " articles trouvés !\n\n";
    foreach ($articles as $article) {
        echo "📰 " . $article['title'] . "\n";
        echo "   Source: " . $article['source'] . "\n";
        echo "   Date: " . $article['date'] . "\n";
        echo "   Link: " . $article['link'] . "\n\n";
    }
}
?>
