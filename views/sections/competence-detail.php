<?php
/**
 * Vue détaillée d'une compétence
 * Affiche les projets et expériences associés à une compétence
 */
?>
<div class="competence-modal-content">
    <div class="competence-header">
        <div class="competence-code">
            <span class="badge-primary"><?php echo htmlspecialchars($competence['code']); ?></span>
        </div>
        <div class="competence-title-info">
            <h2 class="competence-name"><?php echo htmlspecialchars($competence['titre']); ?></h2>
            <p class="competence-intro"><?php echo htmlspecialchars($competence['description']); ?></p>
        </div>
    </div>

    <!-- Projets associés -->
    <section class="competence-section">
        <div class="section-label">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="icon-small">
                <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
                <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
            </svg>
            <h3>Projets académiques</h3>
            <span class="count-badge"><?php echo count($competence['projets']); ?></span>
        </div>

        <?php if (!empty($competence['projets'])): ?>
            <div class="competence-items">
                <?php foreach ($competence['projets'] as $project): ?>
                <div class="competence-item project-item">
                    <div class="item-header">
                        <h4 class="item-title"><?php echo htmlspecialchars($project['title']); ?></h4>
                        <span class="item-type-tag">Projet</span>
                    </div>
                    <p class="item-description">
                        <?php echo htmlspecialchars($project['description']); ?>
                    </p>
                    <div class="item-meta">
                        <span class="meta-label">Impact sur la compétence :</span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <p>Aucun projet associé à cette compétence</p>
            </div>
        <?php endif; ?>
    </section>

    <!-- Expériences professionnelles -->
    <section class="competence-section">
        <div class="section-label">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="icon-small">
                <rect x="2" y="7" width="20" height="14" rx="2"></rect>
                <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                <path d="M2 11h20"></path>
            </svg>
            <h3>Expériences professionnelles</h3>
            <span class="count-badge"><?php echo count($competence['experiences']); ?></span>
        </div>

        <?php if (!empty($competence['experiences'])): ?>
            <div class="competence-items">
                <?php foreach ($competence['experiences'] as $exp): ?>
                <div class="competence-item experience-item">
                    <div class="item-header">
                        <div>
                            <h4 class="item-title"><?php echo htmlspecialchars($exp['role']); ?></h4>
                            <p class="item-company"><?php echo htmlspecialchars($exp['company']); ?></p>
                        </div>
                        <span class="item-type-tag experience-tag">Expérience</span>
                    </div>
                    <p class="item-description">
                        <?php echo htmlspecialchars($exp['description']); ?>
                    </p>
                </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <p>Aucune expérience associée à cette compétence</p>
            </div>
        <?php endif; ?>
    </section>

    <!-- Indicateurs de maîtrise -->
    <section class="competence-section">
        <div class="section-label">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="icon-small">
                <polyline points="12 3 20 7.5 20 16.5 12 21 4 16.5 4 7.5 12 3"></polyline>
                <line x1="12" y1="12" x2="20" y2="7.5"></line>
                <line x1="12" y1="12" x2="12" y2="21"></line>
                <line x1="12" y1="12" x2="4" y2="7.5"></line>
            </svg>
            <h3>Indicateurs de maîtrise</h3>
        </div>

        <div class="mastery-indicators">
            <div class="indicator-row">
                <span class="indicator-label">Maîtrise globale</span>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: <?php echo (isset($competence['mastery_level']) ? $competence['mastery_level'] : 50); ?>%"></div>
                </div>
                <span class="indicator-value"><?php echo (isset($competence['mastery_level']) ? $competence['mastery_level'] : 50); ?>%</span>
            </div>
            <div class="indicator-row">
                <span class="indicator-label">Projets liés</span>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: <?php echo (count($competence['projets']) > 0 ? 100 : 0); ?>%"></div>
                </div>
                <span class="indicator-value"><?php echo count($competence['projets']); ?></span>
            </div>
            <div class="indicator-row">
                <span class="indicator-label">Expériences</span>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: <?php echo (count($competence['experiences']) > 0 ? 100 : 0); ?>%"></div>
                </div>
                <span class="indicator-value"><?php echo count($competence['experiences']); ?></span>
            </div>
        </div>
    </section>
</div>
