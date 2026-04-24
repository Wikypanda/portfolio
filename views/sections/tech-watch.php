<section class="section tech-watch-section">
    <div class="section-header">
        <svg class="section-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="1"></circle>
            <path d="M12 1v6m0 6v6"></path>
            <path d="M4.22 4.22l4.24 4.24m5.08 5.08l4.24 4.24"></path>
            <path d="M1 12h6m6 0h6"></path>
            <path d="M4.22 19.78l4.24-4.24m5.08-5.08l4.24-4.24"></path>
        </svg>
        <h2 class="section-title">Veille Technologique</h2>
    </div>
    
    <div class="tech-watch-content">
        <div class="watch-interests">
            <h3 class="watch-subtitle">Domaines d'intérêt</h3>
            <div class="interests-tags">
                <?php foreach ($data['tech_watch']['interests'] as $interest): ?>
                <span class="interest-tag"><?php echo htmlspecialchars($interest); ?></span>
                <?php endforeach; ?>
            </div>
        </div>
        
        <div class="watch-articles">
            <h3 class="watch-subtitle">Derniers Articles</h3>
            <div class="articles-list">
                <?php foreach ($data['tech_watch']['articles'] as $article): ?>
                <div class="article-card">
                    <div class="article-header">
                        <h4 class="article-title"><?php echo htmlspecialchars($article['title']); ?></h4>
                        <span class="article-date"><?php echo htmlspecialchars($article['date']); ?></span>
                    </div>
                    <p class="article-description"><?php echo htmlspecialchars($article['description']); ?></p>
                    <div class="article-meta">
                        <span class="article-source"><?php echo htmlspecialchars($article['source']); ?></span>
                        <a href="<?php echo htmlspecialchars($article['link']); ?>" target="_blank" class="article-link">
                            Lire l'article
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M7 17L17 7M17 7H7M17 7V17"></path>
                            </svg>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Pagination -->
            <?php if ($data['tech_watch']['pagination']['total_pages'] > 1): ?>
            <div class="pagination">
                <!-- Bouton Précédent -->
                <?php if ($data['tech_watch']['pagination']['has_prev']): ?>
                <a href="?section=tech-watch&tech_page=<?php echo $data['tech_watch']['pagination']['prev_page']; ?>" class="pagination-btn pagination-prev">
                    ← Précédent
                </a>
                <?php else: ?>
                <span class="pagination-btn pagination-prev disabled">← Précédent</span>
                <?php endif; ?>
                
                <!-- Numéros de page -->
                <div class="pagination-numbers">
                    <?php for ($i = 1; $i <= $data['tech_watch']['pagination']['total_pages']; $i++): ?>
                        <?php if ($i == $data['tech_watch']['pagination']['current_page']): ?>
                            <span class="pagination-number active"><?php echo $i; ?></span>
                        <?php else: ?>
                            <a href="?section=tech-watch&tech_page=<?php echo $i; ?>" class="pagination-number"><?php echo $i; ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>
                </div>
                
                <!-- Bouton Suivant -->
                <?php if ($data['tech_watch']['pagination']['has_next']): ?>
                <a href="?section=tech-watch&tech_page=<?php echo $data['tech_watch']['pagination']['next_page']; ?>" class="pagination-btn pagination-next">
                    Suivant →
                </a>
                <?php else: ?>
                <span class="pagination-btn pagination-next disabled">Suivant →</span>
                <?php endif; ?>
            </div>
            
            <div class="pagination-info">
                Page <?php echo $data['tech_watch']['pagination']['current_page']; ?> sur <?php echo $data['tech_watch']['pagination']['total_pages']; ?> 
                (<?php echo $data['tech_watch']['pagination']['total_articles']; ?> articles)
            </div>
            <?php endif; ?>
        </div>
        
        <div class="watch-resources">
            <h3 class="watch-subtitle">Sources de Veille</h3>
            <div class="resources-list">
                <?php foreach ($data['tech_watch']['sources'] as $source): ?>
                <a href="<?php echo htmlspecialchars($source['url']); ?>" target="_blank" class="resource-item">
                    <span class="resource-name"><?php echo htmlspecialchars($source['name']); ?></span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="9 18 15 12 9 6"></polyline>
                    </svg>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
