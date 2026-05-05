<section class="section projects-section">
    <div class="section-header">
        <svg class="section-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
            <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
        </svg>
        <h2 class="section-title">Projets</h2>
    </div>
    
    <?php
    // Grouper les projets par type
    $projectsByType = [];
    foreach ($data['projects'] as $project) {
        $type = isset($project['type']) ? $project['type'] : 'academique';
        if (!isset($projectsByType[$type])) {
            $projectsByType[$type] = [];
        }
        $projectsByType[$type][] = $project;
    }
    
    // Définir l'ordre et les labels
    $typeLabels = [
        'professionnel' => 'Projets Professionnels',
        'academique' => 'Projets Académiques'
    ];
    $typeOrder = ['professionnel', 'academique'];
    ?>
    
    <?php foreach ($typeOrder as $type): ?>
        <?php if (isset($projectsByType[$type]) && !empty($projectsByType[$type])): ?>
        <div class="projects-category">
            <h3 class="category-title"><?php echo $typeLabels[$type]; ?></h3>
            <div class="projects-grid">
                <?php foreach ($projectsByType[$type] as $project): ?>
                <div class="project-card" data-project-id="<?php echo $project['id']; ?>" onclick="viewProject(<?php echo $project['id']; ?>)">
                    <h3 class="project-title"><?php echo htmlspecialchars($project['title']); ?></h3>
                    <p class="project-description"><?php echo htmlspecialchars($project['description']); ?></p>
                    <div class="project-tech">
                        <?php foreach ($project['tech'] as $tech): ?>
                        <span class="tech-tag"><?php echo htmlspecialchars($tech); ?></span>
                        <?php endforeach; ?>
                    </div>
                    <?php if (isset($project['competences']) && !empty($project['competences'])): ?>
                    <div class="project-competences">
                        <span class="competences-label">Compétences :</span>
                        <?php foreach (array_keys($project['competences']) as $compCode): ?>
                        <span class="competence-badge"><?php echo htmlspecialchars($compCode); ?></span>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    <?php endforeach; ?>
    
    <div id="project-modal" class="modal">
        <div class="modal-content">
            <span class="modal-close" onclick="closeModal()">&times;</span>
            <div id="modal-body"></div>
        </div>
    </div>
</section>
