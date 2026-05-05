<section class="section skills-section">
    <div class="section-header">
        <svg class="section-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="16 18 22 12 16 6"></polyline>
            <polyline points="8 6 2 12 8 18"></polyline>
        </svg>
        <h2 class="section-title">Compétences</h2>
    </div>
    
    <div class="skills-grid">
        <?php foreach ($data['skills'] as $skillGroup): ?>
        <?php 
            // Extraire le code de compétence (ex: "B1.2" de "B1.2 – Support et assistance utilisateur")
            $competenceCode = null;
            if (preg_match('/^(B1\.\d)/', $skillGroup['category'], $matches)) {
                $competenceCode = $matches[1];
            }
        ?>
        <div class="skill-card" 
             <?php if ($competenceCode): ?>
             onclick="viewCompetenceDetail('<?php echo htmlspecialchars($competenceCode); ?>')"
             role="button"
             tabindex="0"
             <?php endif; ?>>
            <h3 class="skill-category"><?php echo htmlspecialchars($skillGroup['category']); ?></h3>
            <div class="skill-tags">
                <?php foreach ($skillGroup['items'] as $skill): ?>
                <span class="skill-tag"><?php echo htmlspecialchars($skill); ?></span>
                <?php endforeach; ?>
            </div>
            <?php if ($competenceCode): ?>
            <div class="skill-card-action">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="action-icon">
                    <path d="M9 18l6-6-6-6"></path>
                </svg>
                <span>Voir détails</span>
            </div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
    
    <!-- Modal pour afficher les détails des compétences -->
    <div id="competence-modal" class="modal">
        <div class="modal-content competence-modal-large">
            <span class="modal-close">&times;</span>
            <div id="competence-modal-body"></div>
        </div>
    </div>
</section>