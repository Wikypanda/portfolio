document.addEventListener('DOMContentLoaded', function() {
    // Contact form
    var form = document.getElementById('contact-form');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            var formData = new FormData(form);
            var msg = document.getElementById('form-message');
            
            fetch('?action=contact', { method: 'POST', body: formData })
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
        if (e.key === 'Escape' && modal) {
            modal.classList.remove('active');
        }
    };
});

function viewProject(id) {
    fetch('?action=project&id=' + id)
        .then(function(r) { return r.json(); })
        .then(function(p) {
            if (p) {
                var body = document.getElementById('modal-body');
                var tags = p.tech.map(function(t) {
                    return '<span class="tech-tag">' + t + '</span>';
                }).join('');
                
                var competencesHtml = '';
                if (p.competences && Object.keys(p.competences).length > 0) {
                    competencesHtml = '<div class="modal-competences">' +
                        '<h4>Compétences développées :</h4>' +
                        '<div class="competences-list">';
                    
                    for (var code in p.competences) {
                        competencesHtml += '<div class="competence-item">' +
                            '<span class="competence-badge">' + code + '</span>' +
                            '<span class="competence-description">' + p.competences[code] + '</span>' +
                            '</div>';
                    }
                    
                    competencesHtml += '</div></div>';
                }
                
                body.innerHTML = '<h3>' + p.title + '</h3>' +
                    '<p>' + p.description + '</p>' +
                    '<div class="project-tech">' + tags + '</div>' +
                    competencesHtml +
                    '<a href="' + p.link + '" target="_blank">Voir le projet</a>';
                
                document.getElementById('project-modal').classList.add('active');
            }
        });
}

