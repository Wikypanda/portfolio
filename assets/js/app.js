document.addEventListener('DOMContentLoaded', function() {
    // Contact form
    var form = document.getElementById('contact-form');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            var formData = new FormData(form);
            var msg = document.getElementById('form-message');
            
            fetch('index.php?action=contact', { method: 'POST', body: formData })
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    if (data.success) {
                        msg.className = 'form-message success';
                        msg.textContent = 'Message envoyé !';
                        form.reset();
                    } else {
                        msg.className = 'form-message error';
                        msg.textContent = data.error || 'Erreur';
                    }
                })
                .catch(function() {
                    msg.className = 'form-message error';
                    msg.textContent = 'Erreur de connexion';
                });
        });
    }

    // Modal
    var modal = document.getElementById('project-modal');
    var closeBtn = document.querySelector('.modal-close');
    
    if (closeBtn) {
        closeBtn.onclick = function() {
            modal.classList.remove('active');
        };
    }
    
    if (modal) {
        modal.onclick = function(e) {
            if (e.target === modal) {
                modal.classList.remove('active');
            }
        };
    }

    document.onkeydown = function(e) {
        if (e.key === 'Escape') {
            var modal = document.getElementById('project-modal');
            if (modal && modal.classList.contains('active')) {
                closeModal('project-modal');
            }
            var competenceModal = document.getElementById('competence-modal');
            if (competenceModal && competenceModal.classList.contains('active')) {
                closeModal('competence-modal');
            }
        }
    };
    
    // Modal pour les compétences
    var competenceModal = document.getElementById('competence-modal');
    if (competenceModal) {
        competenceModal.onclick = function(e) {
            if (e.target === competenceModal) {
                closeModal('competence-modal');
            }
        };
        // Gérer le clic sur la croix de fermeture
        var competenceCloseBtn = competenceModal.querySelector('.modal-close');
        if (competenceCloseBtn) {
            competenceCloseBtn.onclick = function(e) {
                e.stopPropagation();
                closeModal('competence-modal');
            };
        }
    }
    
    // Gérer les clics sur les liens de compétences (partout dans la page)
    document.addEventListener('click', function(e) {
        var target = e.target;
        var competenceLink = target.closest('.competence-link');
        
        if (competenceLink) {
            e.preventDefault();
            e.stopPropagation();
            var competenceCode = competenceLink.getAttribute('data-competence');
            if (competenceCode) {
                console.log('Compétence cliquée:', competenceCode);
                viewCompetenceDetail(competenceCode);
            }
            return false;
        }
    }, true); // Utiliser la capture pour intercepter avant les autres listeners
});

function viewProject(id) {
    // Ne pas exécuter si on a cliqué sur un badge de compétence
    if (event && event.target && event.target.closest('.competence-link')) {
        return;
    }
    
    fetch('index.php?action=project&id=' + id)
        .then(function(r) { return r.json(); })
        .then(function(p) {
            if (p) {
                var body = document.getElementById('modal-body');
                var modal = document.getElementById('project-modal').querySelector('.modal-content');
                modal.classList.add('large');
                
                var tags = p.tech.map(function(t) {
                    return '<span class="tech-tag">' + escapeHtml(t) + '</span>';
                }).join('');
                
                // Déterminer le type et l'emoji
                var projectType = p.type || 'academique';
                var typeLabel = projectType === 'professionnel' ? 'Professionnel' : 'Académique';
                
                var competencesHtml = '';
                if (p.competences && Object.keys(p.competences).length > 0) {
                    competencesHtml = '<div class="modal-competences">' +
                        '<h4>Compétences développées</h4>' +
                        '<div class="competences-list">';
                    
                    for (var code in p.competences) {
                        competencesHtml += '<div class="competence-item-row">' +
                            '<span class="competence-badge">' + escapeHtml(code) + '</span>' +
                            '<span class="competence-description">' + escapeHtml(p.competences[code]) + '</span>' +
                            '</div>';
                    }
                    
                    competencesHtml += '</div></div>';
                }
                
                body.innerHTML = '<div class="project-modal-content">' +
                    '<div class="project-header-section">' +
                    '<div class="project-meta">' +
                    '<span class="project-type-label">' + typeLabel + '</span>' +
                    '</div>' +
                    '<h3>' + escapeHtml(p.title) + '</h3>' +
                    '<p>' + escapeHtml(p.description) + '</p>' +
                    '</div>' +
                    '<div class="project-info-grid">' +
                    '<div class="project-tech-section">' +
                    '<h4>Technologies</h4>' +
                    '<div class="project-tech">' + tags + '</div>' +
                    '</div>' +
                    competencesHtml +
                    '</div>' +
                    '<a href="' + p.link + '" target="_blank" class="project-link-btn">Voir le projet →</a>' +
                    '</div>';
                
                document.getElementById('project-modal').classList.add('active');
            }
        });
}

/**
 * Affiche les détails d'une compétence dans une modal
 * @param {string} competenceCode Code de la compétence (ex: B1.3)
 */
function viewCompetenceDetail(competenceCode) {
    fetch('index.php?action=competence&code=' + encodeURIComponent(competenceCode))
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data) {
                var modalBody = document.getElementById('competence-modal-body');
                
                // Construction du contenu HTML
                var html = '<div class="competence-modal-content">' +
                    '<div class="competence-header">' +
                    '<div class="competence-code">' +
                    '<span class="badge-primary">' + escapeHtml(data.code) + '</span>' +
                    '</div>' +
                    '<div class="competence-title-info">' +
                    '<h2 class="competence-name">' + escapeHtml(data.titre) + '</h2>' +
                    '<p class="competence-intro">' + escapeHtml(data.description) + '</p>' +
                    '</div>' +
                    '</div>';
                
                // Section projets - Grouper par type
                var projetsPro = data.projets.filter(function(p) { return p.type === 'professionnel'; });
                var projetsAcad = data.projets.filter(function(p) { return !p.type || p.type === 'academique'; });
                
                // Afficher les projets académiques s'il y en a (EN PREMIER)
                if (projetsAcad.length > 0) {
                    html += '<section class="competence-section">' +
                        '<div class="section-label">' +
                        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="icon-small">' +
                        '<rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>' +
                        '<path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>' +
                        '</svg>' +
                        '<h3>Projets académiques</h3>' +
                        '<span class="count-badge">' + projetsAcad.length + '</span>' +
                        '</div>' +
                        '<div class="competence-items">';
                    
                    projetsAcad.forEach(function(project) {
                        var techHtml = '';
                        if (project.tech && Array.isArray(project.tech) && project.tech.length > 0) {
                            techHtml = '<div class="project-tech">' +
                                project.tech.map(function(t) {
                                    return '<span class="tech-badge">' + escapeHtml(t) + '</span>';
                                }).join('') +
                                '</div>';
                        }
                        
                        var linkHtml = '';
                        if (project.link) {
                            linkHtml = '<a href="' + escapeHtml(project.link) + '" class="project-link" target="_blank" rel="noopener noreferrer">' +
                                '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="link-icon">' +
                                '<path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>' +
                                '<polyline points="15 3 21 3 21 9"></polyline>' +
                                '<line x1="10" y1="14" x2="21" y2="3"></line>' +
                                '</svg>' +
                                'Voir le projet →' +
                                '</a>';
                        }
                        
                        html += '<div class="competence-item project-item">' +
                            '<div class="item-header">' +
                            '<div class="item-title-group">' +
                            '<h4 class="item-title">' + escapeHtml(project.title) + '</h4>' +
                            '<p class="item-subtitle">' + escapeHtml(project.projectDescription) + '</p>' +
                            '</div>' +
                            '</div>' +
                            '<p class="item-description"><strong>Compétence développée :</strong> ' + escapeHtml(project.competenceCode) + ' - ' + escapeHtml(project.description) + '</p>' +
                            techHtml +
                            linkHtml +
                            '</div>';
                    });
                    html += '</div></section>';
                }
                
                // Afficher les projets professionnels s'il y en a (ENSUITE)
                if (projetsPro.length > 0) {
                    html += '<section class="competence-section">' +
                        '<div class="section-label">' +
                        '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="icon-small">' +
                        '<rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>' +
                        '<path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>' +
                        '</svg>' +
                        '<h3>Projets professionnels</h3>' +
                        '<span class="count-badge">' + projetsPro.length + '</span>' +
                        '</div>' +
                        '<div class="competence-items">';
                    
                    projetsPro.forEach(function(project) {
                        var techHtml = '';
                        if (project.tech && Array.isArray(project.tech) && project.tech.length > 0) {
                            techHtml = '<div class="project-tech">' +
                                project.tech.map(function(t) {
                                    return '<span class="tech-badge">' + escapeHtml(t) + '</span>';
                                }).join('') +
                                '</div>';
                        }
                        
                        var linkHtml = '';
                        if (project.link) {
                            linkHtml = '<a href="' + escapeHtml(project.link) + '" class="project-link" target="_blank" rel="noopener noreferrer">' +
                                '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="link-icon">' +
                                '<path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>' +
                                '<polyline points="15 3 21 3 21 9"></polyline>' +
                                '<line x1="10" y1="14" x2="21" y2="3"></line>' +
                                '</svg>' +
                                'Voir le projet →' +
                                '</a>';
                        }
                        
                        html += '<div class="competence-item project-item">' +
                            '<div class="item-header">' +
                            '<div class="item-title-group">' +
                            '<h4 class="item-title">' + escapeHtml(project.title) + '</h4>' +
                            '<p class="item-subtitle">' + escapeHtml(project.projectDescription) + '</p>' +
                            '</div>' +
                            '</div>' +
                            '<p class="item-description"><strong>Compétence développée :</strong> ' + escapeHtml(project.competenceCode) + ' - ' + escapeHtml(project.description) + '</p>' +
                            techHtml +
                            linkHtml +
                            '</div>';
                    });
                    html += '</div></section>';
                }
                
                // Section expériences
                html += '<section class="competence-section">' +
                    '<div class="section-label">' +
                    '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="icon-small">' +
                    '<rect x="2" y="7" width="20" height="14" rx="2"></rect>' +
                    '<path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>' +
                    '<path d="M2 11h20"></path>' +
                    '</svg>' +
                    '<h3>Expériences professionnelles</h3>' +
                    '<span class="count-badge">' + data.experiences.length + '</span>' +
                    '</div>';
                
                if (data.experiences.length > 0) {
                    html += '<div class="competence-items">';
                    data.experiences.forEach(function(exp) {
                        var periodHtml = '';
                        if (exp.period) {
                            periodHtml = '<span class="experience-period">' + escapeHtml(exp.period) + '</span>';
                        }
                        
                        html += '<div class="competence-item experience-item">' +
                            '<div class="item-header">' +
                            '<div class="item-title-group">' +
                            '<h4 class="item-title">' + escapeHtml(exp.role) + '</h4>' +
                            '<p class="item-company">' + escapeHtml(exp.company) + '</p>' +
                            periodHtml +
                            '</div>' +
                            '</div>' +
                            '<p class="item-subtitle">' + escapeHtml(exp.experienceDescription) + '</p>' +
                            '<p class="item-description"><strong>Compétence développée :</strong> ' + escapeHtml(exp.competenceCode) + ' - ' + escapeHtml(exp.description) + '</p>' +
                            '</div>';
                    });
                    html += '</div>';
                } else {
                    html += '<div class="empty-state"><p>Aucune expérience associée à cette compétence</p></div>';
                }
                html += '</section>';
                
                // Section indicateurs
                html += '<section class="competence-section">' +
                    '<div class="section-label">' +
                    '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="icon-small">' +
                    '<polyline points="12 3 20 7.5 20 16.5 12 21 4 16.5 4 7.5 12 3"></polyline>' +
                    '<line x1="12" y1="12" x2="20" y2="7.5"></line>' +
                    '<line x1="12" y1="12" x2="12" y2="21"></line>' +
                    '<line x1="12" y1="12" x2="4" y2="7.5"></line>' +
                    '</svg>' +
                    '<h3>Indicateurs de maîtrise</h3>' +
                    '</div>' +
                    '<div class="mastery-indicators">' +
                    '<div class="indicator-row">' +
                    '<span class="indicator-label">Niveau de maîtrise</span>' +
                    '<div class="progress-bar"><div class="progress-fill" style="width: ' + (data.mastery_level || 50) + '%"></div></div>' +
                    '<span class="indicator-value">' + (data.mastery_level || 50) + '%</span>' +
                    '</div>' +
                    '<div class="indicator-row">' +
                    '<span class="indicator-label">Projets liés</span>' +
                    '<div class="progress-bar"><div class="progress-fill" style="width: ' + (data.projets.length > 0 ? 100 : 0) + '%"></div></div>' +
                    '<span class="indicator-value">' + data.projets.length + '</span>' +
                    '</div>' +
                    '<div class="indicator-row">' +
                    '<span class="indicator-label">Expériences</span>' +
                    '<div class="progress-bar"><div class="progress-fill" style="width: ' + (data.experiences.length > 0 ? 100 : 0) + '%"></div></div>' +
                    '<span class="indicator-value">' + data.experiences.length + '</span>' +
                    '</div>' +
                    '</div>' +
                    '</section>' +
                    '</div>';
                
                modalBody.innerHTML = html;
                var modal = document.getElementById('competence-modal');
                modal.classList.add('active');
                // Empêcher le scroll du body quand la modal est active
                document.body.style.overflow = 'hidden';
                document.body.classList.add('modal-open');
            }
        })
        .catch(function(err) {
            console.error('Erreur lors de la récupération des détails de la compétence:', err);
        });
}

/**
 * Ferme une modal et rétablit le scroll
 * @param {string} modalId ID de la modal à fermer
 */
function closeModal(modalId) {
    var modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('active');
        // Retirer la classe 'large' de la modal content
        var modalContent = modal.querySelector('.modal-content');
        if (modalContent) {
            modalContent.classList.remove('large');
        }
        // Rétablir le scroll du body
        document.body.style.overflow = 'auto';
        document.body.classList.remove('modal-open');
    }
}

/**
 * Échappe les caractères HTML spéciaux
 * @param {string} text Texte à échapper
 * @return {string} Texte échappé
 */
function escapeHtml(text) {
    if (!text) return '';
    var map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text.replace(/[&<>"']/g, function(m) { return map[m]; });
}
