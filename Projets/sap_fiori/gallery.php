<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galerie - Tuiles SAP Fiori SAPUI5</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: #e0e0e0;
            min-height: 100vh;
            padding: 20px;
        }

        /* Lightbox Styles */
        .lightbox {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.95);
            animation: fadeIn 0.3s ease;
        }

        .lightbox.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .lightbox-content {
            position: relative;
            max-width: 90vw;
            max-height: 90vh;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .lightbox-image {
            max-width: 100%;
            max-height: 80vh;
            width: auto;
            height: auto;
            border-radius: 8px;
            box-shadow: 0 0 40px rgba(0, 212, 255, 0.3);
            animation: slideIn 0.3s ease;
            object-fit: contain;
        }

        /* Agrandir l'image Fiori (3ème image) avec meilleure qualité */
        .lightbox-image[data-index="2"] {
            max-width: 95vw;
            max-height: 85vh;
        }

        .lightbox-info {
            background: rgba(0, 0, 0, 0.8);
            color: #e0e0e0;
            padding: 20px;
            margin-top: 15px;
            border-radius: 8px;
            max-width: 90vw;
            text-align: center;
            border: 1px solid rgba(0, 212, 255, 0.2);
        }

        .lightbox-title {
            font-size: 1.3em;
            font-weight: 600;
            color: #00d4ff;
            margin-bottom: 8px;
        }

        .lightbox-description {
            font-size: 0.95em;
            line-height: 1.5;
            color: #b0b0b0;
        }

        .lightbox-close {
            position: absolute;
            top: 20px;
            right: 30px;
            color: #00d4ff;
            font-size: 40px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 1001;
        }

        .lightbox-close:hover {
            color: #00ffff;
            transform: scale(1.2);
        }

        .lightbox-prev, .lightbox-next {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            color: #00d4ff;
            font-size: 30px;
            font-weight: bold;
            cursor: pointer;
            padding: 20px;
            transition: all 0.3s ease;
            user-select: none;
        }

        .lightbox-prev:hover, .lightbox-next:hover {
            color: #00ffff;
            transform: translateY(-50%) scale(1.3);
        }

        .lightbox-prev {
            left: 20px;
        }

        .lightbox-next {
            right: 20px;
        }

        .lightbox-counter {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(0, 0, 0, 0.7);
            color: #00d4ff;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.9em;
            border: 1px solid rgba(0, 212, 255, 0.3);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes slideIn {
            from {
                transform: scale(0.9);
                opacity: 0;
            }
            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        header {
            text-align: center;
            margin-bottom: 50px;
            padding-top: 30px;
        }

        h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
            background: linear-gradient(135deg, #00d4ff 0%, #0099cc 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .subtitle {
            font-size: 1.1em;
            color: #b0b0b0;
            margin-bottom: 20px;
        }

        .tech-stack {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .tech-badge {
            background: rgba(0, 212, 255, 0.1);
            border: 1px solid rgba(0, 212, 255, 0.3);
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.9em;
            color: #00d4ff;
        }

        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }

        .gallery-item {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
            cursor: pointer;
            display: flex;
            flex-direction: column;
        }

        .gallery-item:hover {
            border-color: rgba(0, 212, 255, 0.5);
            background: rgba(0, 212, 255, 0.05);
            transform: translateY(-5px);
        }

        .gallery-item:hover .image-placeholder,
        .gallery-item:hover img {
            filter: brightness(1.1);
        }

        .image-placeholder {
            width: 100%;
            height: 250px;
            background: linear-gradient(135deg, rgba(0, 212, 255, 0.1) 0%, rgba(0, 153, 204, 0.1) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #00d4ff;
            font-size: 3em;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .image-placeholder svg {
            width: 80px;
            height: 80px;
            opacity: 0.5;
        }

        .item-content {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .item-title {
            font-size: 1.2em;
            font-weight: 600;
            margin-bottom: 10px;
            color: #00d4ff;
        }

        .item-description {
            color: #b0b0b0;
            font-size: 0.95em;
            line-height: 1.5;
            flex-grow: 1;
            margin-bottom: 15px;
        }

        .item-meta {
            font-size: 0.85em;
            color: #888;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 10px;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: rgba(255, 255, 255, 0.02);
            border: 2px dashed rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            margin: 30px 0;
        }

        .empty-icon {
            font-size: 4em;
            margin-bottom: 20px;
            opacity: 0.3;
        }

        .empty-state h2 {
            margin-bottom: 10px;
            color: #00d4ff;
        }

        .empty-state p {
            color: #b0b0b0;
            margin-bottom: 20px;
        }

        .instructions {
            background: rgba(0, 212, 255, 0.05);
            border: 1px solid rgba(0, 212, 255, 0.2);
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 40px;
            color: #b0b0b0;
            line-height: 1.8;
        }

        .instructions h3 {
            color: #00d4ff;
            margin-bottom: 10px;
        }

        .instructions ol {
            margin-left: 20px;
        }

        .instructions li {
            margin-bottom: 8px;
        }

        .back-link {
            display: inline-block;
            color: #00d4ff;
            text-decoration: none;
            margin-bottom: 30px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .back-link:hover {
            color: #00ffff;
            transform: translateX(-5px);
        }

        footer {
            text-align: center;
            color: #888;
            padding: 20px 0;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 50px;
        }

        @media (max-width: 600px) {
            h1 {
                font-size: 1.8em;
            }

            .gallery {
                grid-template-columns: 1fr;
            }

            .subtitle {
                font-size: 1em;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="../../index.php" class="back-link">← Retour au portfolio</a>

        <header>
            <h1>Tuiles SAP Fiori SAPUI5</h1>
            <p class="subtitle">Galerie de captures d'écran du projet SAP S/4HANA</p>
            <div class="tech-stack">
                <span class="tech-badge">SAP S/4HANA</span>
                <span class="tech-badge">SAPUI5</span>
                <span class="tech-badge">CDS Views</span>
                <span class="tech-badge">Fiori</span>
                <span class="tech-badge">OData</span>
            </div>
        </header>

        <section class="instructions">
            <h3>📸 Comment ajouter des captures d'écran</h3>
            <ol>
                <li>Créez un dossier <code>img</code> dans le répertoire <code>sap_fiori</code> s'il n'existe pas</li>
                <li>Placez vos captures d'écran (PNG, JPG) dans ce dossier</li>
                <li>Mettez à jour la variable <code>$screenshots</code> dans ce fichier avec les détails de chaque screenshot</li>
                <li>Les images apparaîtront automatiquement dans la galerie</li>
            </ol>
        </section>

        <?php
            // Définir vos captures d'écran ici
            $screenshots = [
                [
                    'id' => 1,
                    'title' => 'Code SAP CDS Views - Partie 1',
                    'description' => 'Implémentation des CDS Views pour la création de la tuile Fiori - Première partie du code source',
                    'image' => 'img/Capture_SAP_Code1.PNG',
                    'type' => 'CDS Views - Code'
                ],
                [
                    'id' => 2,
                    'title' => 'Code SAP CDS Views - Partie 2',
                    'description' => 'Continuation de l\'implémentation des CDS Views et configuration de la tuile Fiori SAPUI5',
                    'image' => 'img/Capture_SAP_Code2.PNG',
                    'type' => 'CDS Views - Code'
                ],
                [
                    'id' => 3,
                    'title' => 'Tuile Fiori SAPUI5 - Résultat final',
                    'description' => 'Interface utilisateur finale de la tuile SAP Fiori SAPUI5 en production',
                    'image' => 'img/capture_SAP_Front.PNG',
                    'type' => 'Fiori Interface'
                ]
            ];

            if (!empty($screenshots)) {
        ?>
            <div class="gallery">
                <?php foreach ($screenshots as $index => $screenshot): ?>
                    <div class="gallery-item" onclick="openLightbox(<?php echo $index; ?>)">
                        <?php if (!empty($screenshot['image']) && file_exists($screenshot['image'])): ?>
                            <img src="<?php echo htmlspecialchars($screenshot['image']); ?>" alt="<?php echo htmlspecialchars($screenshot['title']); ?>" style="width: 100%; height: 250px; object-fit: cover;">
                        <?php else: ?>
                            <div class="image-placeholder">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                    <polyline points="21 15 16 10 5 21"></polyline>
                                </svg>
                            </div>
                        <?php endif; ?>
                        <div class="item-content">
                            <div class="item-title"><?php echo htmlspecialchars($screenshot['title']); ?></div>
                            <p class="item-description"><?php echo htmlspecialchars($screenshot['description']); ?></p>
                            <div class="item-meta">
                                <span><?php echo htmlspecialchars($screenshot['type']); ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Lightbox -->
            <div id="lightbox" class="lightbox" onclick="closeLightbox()">
                <div class="lightbox-content" onclick="event.stopPropagation()">
                    <span class="lightbox-close" onclick="closeLightbox()">&times;</span>
                    <span class="lightbox-prev" onclick="prevLightbox(event)">&#10094;</span>
                    <img id="lightbox-image" class="lightbox-image" src="" alt="">
                    <div class="lightbox-info">
                        <div class="lightbox-title" id="lightbox-title"></div>
                        <div class="lightbox-description" id="lightbox-description"></div>
                    </div>
                    <span class="lightbox-next" onclick="nextLightbox(event)">&#10095;</span>
                    <div class="lightbox-counter">
                        <span id="lightbox-current">1</span> / <span id="lightbox-total">1</span>
                    </div>
                </div>
            </div>
        <?php } else { ?>
            <div class="empty-state">
                <div class="empty-icon">📷</div>
                <h2>Aucune capture d'écran pour le moment</h2>
                <p>Ajoutez vos captures d'écran du projet SAP Fiori SAPUI5</p>
                <p style="font-size: 0.9em; color: #888;">
                    Modifiez le tableau <code>$screenshots</code> dans gallery.php pour ajouter vos images
                </p>
            </div>
        <?php } ?>
    </div>

    <footer>
        <p>Galerie du projet de développement SAP Fiori SAPUI5 • 2026</p>
    </footer>

    <script>
        // Variables globales pour la lightbox
        let currentLightboxIndex = 0;
        const screenshotsData = <?php echo json_encode($screenshots); ?>;

        /**
         * Ouvre la lightbox et affiche l'image à l'index spécifié
         * @param {number} index - Index de l'image à afficher
         */
        function openLightbox(index) {
            currentLightboxIndex = index;
            updateLightbox();
            document.getElementById('lightbox').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        /**
         * Ferme la lightbox
         */
        function closeLightbox() {
            document.getElementById('lightbox').classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        /**
         * Affiche l'image précédente
         */
        function prevLightbox(event) {
            event.stopPropagation();
            currentLightboxIndex = (currentLightboxIndex - 1 + screenshotsData.length) % screenshotsData.length;
            updateLightbox();
        }

        /**
         * Affiche l'image suivante
         */
        function nextLightbox(event) {
            event.stopPropagation();
            currentLightboxIndex = (currentLightboxIndex + 1) % screenshotsData.length;
            updateLightbox();
        }

        /**
         * Met à jour l'affichage de la lightbox avec l'image actuelle
         */
        function updateLightbox() {
            const screenshot = screenshotsData[currentLightboxIndex];
            if (screenshot) {
                const imgElement = document.getElementById('lightbox-image');
                imgElement.src = screenshot.image;
                imgElement.setAttribute('data-index', currentLightboxIndex);
                document.getElementById('lightbox-title').textContent = screenshot.title;
                document.getElementById('lightbox-description').textContent = screenshot.description;
                document.getElementById('lightbox-current').textContent = currentLightboxIndex + 1;
                document.getElementById('lightbox-total').textContent = screenshotsData.length;
            }
        }

        /**
         * Gère la navigation au clavier
         */
        document.addEventListener('keydown', function(event) {
            const lightbox = document.getElementById('lightbox');
            if (lightbox.classList.contains('active')) {
                if (event.key === 'ArrowLeft') prevLightbox(event);
                if (event.key === 'ArrowRight') nextLightbox(event);
                if (event.key === 'Escape') closeLightbox();
            }
        });
    </script>
</body>
</html>
