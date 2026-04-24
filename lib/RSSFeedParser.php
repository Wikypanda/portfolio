<?php
/**
 * RSSFeedParser - Classe pour parser les flux RSS
 * Récupère les articles de veille technologique depuis les flux RSS
 */
class RSSFeedParser {
    private $feeds = [];
    private $cache_dir = 'cache/rss/';
    private $cache_time = 3600; // 1 heure en secondes
    
    public function __construct() {
        // Créer le répertoire cache s'il n'existe pas
        if (!is_dir($this->cache_dir)) {
            mkdir($this->cache_dir, 0755, true);
        }
        
        // Pas de flux RSS externes - utiliser uniquement les articles statiques
        // Les articles officiels SAP sont mis à jour manuellement
        $this->feeds = [];
    }
    
    /**
     * Récupère les articles depuis les sources SAP officielles
     * @param int $limit Nombre d'articles à retourner
     * @return array Articles triés par pertinence
     */
    public function getArticles($limit = 100) {
        // Charger les articles statiques officiels SAP
        $fallback_articles = require 'fallback_articles.php';
        
        // Garder les articles tels quels (les dates sont déjà formatées)
        $all_articles = $fallback_articles;
        
        // Trier par score de pertinence (décroissant)
        usort($all_articles, function($a, $b) {
            if (($a['score'] ?? 0) != ($b['score'] ?? 0)) {
                return ($b['score'] ?? 0) - ($a['score'] ?? 0);
            }
            return 0;
        });
        
        // Retourner tous les articles (la pagination est gérée dans le modèle)
        return $all_articles;
    }
    
    /**
     * Parse un flux RSS ou API JSON
     * @param string $url URL du flux RSS ou API
     * @param string $source_title Titre de la source
     * @param array $keywords Mots-clés à filtrer
     * @param int $max_items Nombre maximum d'items à traiter par flux
     */
    private function parseFeed($url, $source_title, $keywords, $max_items = 50) {
        $articles = [];
        
        try {
            // Essayer de récupérer depuis le cache d'abord
            $cache_key = md5($url);
            $cached_file = $this->cache_dir . $cache_key . '.json';
            
            if (file_exists($cached_file) && (time() - filemtime($cached_file)) < $this->cache_time) {
                $articles = json_decode(file_get_contents($cached_file), true);
                return $articles ?? [];
            }
            
            // Récupérer le contenu
            $feed_content = @file_get_contents($url);
            
            if (!$feed_content) {
                // Si le feed ne fonctionne pas, retourner les articles en cache ancien ou vide
                if (file_exists($cached_file)) {
                    return json_decode(file_get_contents($cached_file), true) ?? [];
                }
                return [];
            }
            
            // Déterminer si c'est du JSON ou du XML
            $is_json = strpos($feed_content, '{') === 0 || strpos($feed_content, '[') === 0;
            
            if ($is_json) {
                // Parser comme JSON (Dev.to ou Hashnode API)
                $articles = $this->parseJsonFeed($feed_content, $source_title, $keywords, $max_items);
            } else {
                // Parser comme XML/RSS
                $articles = $this->parseXmlFeed($feed_content, $source_title, $keywords, $max_items);
            }
            
            // Sauvegarder en cache
            file_put_contents($cached_file, json_encode($articles));
            
        } catch (Exception $e) {
            // En cas d'erreur, retourner un tableau vide
            error_log('Erreur lors du parsing du flux: ' . $e->getMessage());
            return [];
        }
        
        return $articles;
    }
    
    /**
     * Parse un flux XML/RSS
     */
    private function parseXmlFeed($feed_content, $source_title, $keywords, $max_items) {
        $articles = [];
        
        // Parser le XML
        $xml = @simplexml_load_string($feed_content);
        
        if ($xml === false) {
            return [];
        }
        
        // Extraire les articles
        $items = isset($xml->channel->item) ? $xml->channel->item : (isset($xml->entry) ? $xml->entry : []);
        
        $item_count = 0;
        foreach ($items as $item) {
            // Limiter le nombre d'items à traiter
            if ($item_count >= $max_items) {
                break;
            }
            $item_count++;
            
            // Extraire les données selon le format RSS/Atom
            $title = isset($item->title) ? (string)$item->title : '';
            $description = isset($item->description) ? (string)$item->description : (isset($item->summary) ? (string)$item->summary : '');
            $link = isset($item->link['href']) ? (string)$item->link['href'] : (isset($item->link) ? (string)$item->link : '');
            $pub_date = isset($item->pubDate) ? (string)$item->pubDate : (isset($item->published) ? (string)$item->published : date('r'));
            
            $article = $this->filterAndScoreArticle($title, $description, $link, $pub_date, $source_title, $keywords);
            if ($article) {
                $articles[] = $article;
            }
        }
        
        return $articles;
    }
    
    /**
     * Parse un flux JSON (Dev.to, Hashnode)
     */
    private function parseJsonFeed($feed_content, $source_title, $keywords, $max_items) {
        $articles = [];
        
        $data = json_decode($feed_content, true);
        if (!is_array($data)) {
            return [];
        }
        
        $item_count = 0;
        foreach ($data as $item) {
            if ($item_count >= $max_items) {
                break;
            }
            
            // Adapter selon la source
            if (isset($item['title']) && isset($item['url'])) {
                // Format Dev.to
                $title = $item['title'] ?? '';
                $description = $item['description'] ?? $item['body_markdown'] ?? '';
                $link = $item['url'] ?? '';
                $pub_date = $item['published_at'] ?? $item['created_at'] ?? date('r');
            } elseif (isset($item['title']) && isset($item['link'])) {
                // Format Hashnode
                $title = $item['title'] ?? '';
                $description = $item['content'] ?? '';
                $link = $item['link'] ?? '';
                $pub_date = $item['dateAdded'] ?? $item['datePublished'] ?? date('r');
            } else {
                continue;
            }
            
            $article = $this->filterAndScoreArticle($title, $description, $link, $pub_date, $source_title, $keywords);
            if ($article) {
                $articles[] = $article;
                $item_count++;
            }
        }
        
        return $articles;
    }
    
    /**
     * Filtre et score un article
     */
    private function filterAndScoreArticle($title, $description, $link, $pub_date, $source_title, $keywords) {
        // Filtrage strict : au moins 1 keyword pertinent
        $content_search = strtolower($title . ' ' . $description);
        $keyword_count = 0;
        $has_sap = false;
        $has_ai = false;
        
        foreach ($keywords as $keyword) {
            if (stripos($content_search, $keyword) !== false) {
                $keyword_count++;
                if (strtolower($keyword) === 'sap') $has_sap = true;
                if (in_array(strtolower($keyword), ['ai', 'artificial intelligence', 'intelligence artificielle', 'machine learning', 'intelligent systems'])) $has_ai = true;
            }
        }
        
        // Exclusions : articles non pertinents
        $excluded_keywords = ['career', 'job', 'hiring', 'recruitment', 'event calendar'];
        $is_excluded = false;
        foreach ($excluded_keywords as $exclude) {
            if (stripos($content_search, $exclude) !== false) {
                $is_excluded = true;
                break;
            }
        }
        
        // Article valide si au moins 1 keyword et pas exclu
        $is_relevant = !$is_excluded && $keyword_count >= 1;
        
        if (!$is_relevant || empty($title) || empty($link)) {
            return null;
        }
        
        // Calculer un score de pertinence
        $score = 0;
        
        // Points pour chaque keyword trouvé
        $score += $keyword_count * 10;
        
        // Points bonus pour SAP + AI ensemble
        if ($has_sap && $has_ai) $score += 30;
        
        // Points bonus si SAP est dans le titre
        if (stripos($title, 'sap') !== false) $score += 20;
        if (stripos($title, 'ai') !== false || stripos($title, 'artificial intelligence') !== false || stripos($title, 'machine learning') !== false) $score += 20;
        
        // Points bonus si joule ou intelligent est mentionné
        if (stripos($content_search, 'joule') !== false) $score += 25;
        if (stripos($content_search, 'intelligent') !== false) $score += 15;
        
        // Formater la date
        $formatted_date = $this->formatDate($pub_date);
        
        // Nettoyer la description
        $clean_description = $this->cleanDescription($description, 150);
        
        return [
            'title' => htmlspecialchars($title),
            'description' => $clean_description,
            'date' => $formatted_date,
            'raw_date' => $pub_date,
            'source' => $source_title,
            'link' => filter_var($link, FILTER_VALIDATE_URL) ? $link : '#',
            'score' => $score
        ];

    }
    
    /**
     * Formate une date au format français
     */
    private function formatDate($date_string) {
        try {
            $timestamp = strtotime($date_string);
            if ($timestamp === false) {
                return 'Date récente';
            }
            
            $now = time();
            $diff = $now - $timestamp;
            
            // Afficher le temps écoulé
            if ($diff < 86400) { // Moins d'1 jour
                $hours = floor($diff / 3600);
                return 'Il y a ' . $hours . 'h';
            } elseif ($diff < 604800) { // Moins d'1 semaine
                $days = floor($diff / 86400);
                return 'Il y a ' . $days . 'j';
            } elseif ($diff < 2592000) { // Moins d'1 mois
                $weeks = floor($diff / 604800);
                return 'Il y a ' . $weeks . 'w';
            } else {
                return date('d M Y', $timestamp);
            }
        } catch (Exception $e) {
            return 'Date récente';
        }
    }
    
    /**
     * Nettoie et tronque la description
     */
    private function cleanDescription($description, $max_length = 150) {
        // Supprimer les tags HTML
        $clean = strip_tags($description);
        
        // Supprimer les espaces multiples
        $clean = preg_replace('/\s+/', ' ', $clean);
        
        // Tronquer si nécessaire
        if (strlen($clean) > $max_length) {
            $clean = substr($clean, 0, $max_length) . '...';
        }
        
        return htmlspecialchars($clean);
    }
    
    /**
     * Vide le cache
     */
    public function clearCache() {
        $files = glob($this->cache_dir . '*.json');
        foreach ($files as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }
    }
}
?>
