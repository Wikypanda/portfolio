# Système de Veille Technologique Automatique

## 🔄 Comment ça fonctionne ?

### Architecture
- **RSSFeedParser.php** : Classe qui parse les flux RSS de SAP et du web
- **Cache** : Les articles sont mis en cache pendant 1 heure pour optimiser les performances
- **Fallback** : Si les flux RSS ne fonctionnent pas, le site affiche les articles statiques par défaut

### Feeds RSS intégrés

1. **SAP Blog** - `https://www.sap.com/about/newsroom/press-releases/rss`
2. **Medium - SAP Tag** - `https://medium.com/feed/tag/sap`
3. **SAP Community Blog** - `https://blogs.sap.com/feed/`

### Mots-clés filtrés
Les articles sont automatiquement filtrés pour ne montrer que ceux concernant :
- AI
- Machine Learning
- Automation
- Intelligence
- SAP
- Analytics
- Digital

## 📋 Maintenance

### Vider le cache manuellement
```php
$parser = new RSSFeedParser();
$parser->clearCache();
```

### Ajouter un nouveau flux RSS
Éditez `lib/RSSFeedParser.php` et ajoutez un nouvel élément dans le tableau `$this->feeds` :

```php
'nouveau_feed' => [
    'url' => 'https://example.com/feed.xml',
    'title' => 'Source Name',
    'keywords' => ['AI', 'SAP', 'autre_keyword']
]
```

### Modifier la fréquence de cache
Cherchez `private $cache_time = 3600;` et modifiez la valeur (en secondes) :
- 3600 = 1 heure
- 1800 = 30 minutes
- 86400 = 1 jour

## 🔧 Dépannage

### Les articles ne se mettent pas à jour
1. Vérifiez que `allow_url_fopen` est activé dans PHP (php.ini)
   ```ini
   allow_url_fopen = On
   ```

2. Vérifiez les permissions du répertoire cache :
   ```bash
   chmod 755 cache/rss/
   ```

3. Videz le cache manuellement

### Les flux RSS ne répondent pas
- Les URL des flux RSS peuvent être modifiées par SAP ou les plateformes
- Le site affichera automatiquement les articles par défaut
- Vérifiez les URL dans les commentaires du code

## 📊 Performance

- **Cache duration** : 1 heure (configurable)
- **Timeout** : Aucun timeout spécifique (utilise le timeout PHP par défaut)
- **Fallback** : Articles statiques si RSS indisponible
- **Erreurs** : Les erreurs sont loggées silencieusement

## 🚀 Intégration avec le site

La méthode `getTechWatch()` du modèle retourne :
```php
[
    'interests' => [...],           // Tags de domaines d'intérêt
    'articles' => [...],            // Articles RSS ou fallback
    'sources' => [...]              // Sources de veille
]
```

Les articles sont triés par date (plus récent en premier).
