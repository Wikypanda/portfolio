# 📋 Guide CSS - Harmonisat ion de la Charte Graphique

## Résumé Exécutif

La charte graphique du portfolio suit un **thème Dark Mode cohérent** basé sur GitHub's Primer design system. Tous les composants CSS utilisent les **variables CSS centralisées** pour garantir la cohérence.

---

## 🎨 Charte Appliquée

### Thème
- **Type**: Dark Mode (fond noir, texte clair)
- **Inspiration**: GitHub Primer
- **Palette**: Bleu (`#58a6ff`) + Gris (`#0d1117` - `#21262d`)

### Variables CSS Disponibles

```css
/* Couleurs */
--color-bg-primary: #0d1117;        /* Fond app */
--color-bg-secondary: #161b22;      /* Cartes, sections */
--color-bg-tertiary: #21262d;       /* Accent fond */
--color-text-primary: #f0f6fc;      /* Texte blanc */
--color-text-secondary: #c9d1d9;    /* Texte gris clair */
--color-text-muted: #8b949e;        /* Texte atténué */
--color-accent-primary: #58a6ff;    /* Bleu principal */
--color-accent-hover: #1f6feb;      /* Bleu hover */
--color-accent-success: #238636;    /* Vert */
--color-accent-border: #30363d;     /* Bordures */

/* Espacements */
--spacing-xs: 0.25rem;
--spacing-sm: 0.5rem;
--spacing-md: 0.75rem;
--spacing-lg: 1rem;
--spacing-xl: 1.5rem;
--spacing-2xl: 2rem;
--spacing-3xl: 3rem;

/* Transitions */
--transition-fast: 0.2s ease;       /* Hover rapide */
--transition-normal: 0.3s ease;     /* Animation standard */

/* Radius */
--radius-sm: 4px;
--radius-md: 6px;
--radius-lg: 8px;
--radius-full: 20px;
```

---

## ✅ Bonnes Pratiques CSS

### 1️⃣ Utilisez Toujours les Variables

❌ **Mauvais**:
```css
.mon-bouton {
    background: #58a6ff;    /* Hardcodé */
    color: #f0f6fc;
}
```

✅ **Bon**:
```css
.mon-bouton {
    background: var(--color-accent-primary);
    color: var(--color-text-primary);
}
```

---

### 2️⃣ Structure Standard d'une Carte

Toutes les "cartes" doivent suivre ce pattern:

```css
.ma-carte {
    /* Fondamentaux */
    background: var(--color-bg-secondary);
    border: 1px solid var(--color-accent-border);
    border-radius: var(--radius-md);
    padding: var(--spacing-lg);
    
    /* Interaction */
    transition: all var(--transition-normal);
}

.ma-carte:hover {
    border-color: var(--color-accent-primary);
    background: var(--color-bg-tertiary);
    /* Optionnel : shadow ou transform */
}
```

---

### 3️⃣ Espacements Cohérents

Utilisez la grille d'espacement définie:

```css
/* ✅ Bon */
.conteneur {
    padding: var(--spacing-lg);        /* 1rem */
    margin-bottom: var(--spacing-xl);  /* 1.5rem */
    gap: var(--spacing-md);            /* 0.75rem */
}

/* ❌ Mauvais */
.conteneur {
    padding: 15px;
    margin-bottom: 20px;
    gap: 8px;
}
```

---

### 4️⃣ Transitions Cohérentes

Limiter à 2 vitesses :

```css
/* Interactions rapides (hover, focus) */
transition: all var(--transition-fast);    /* 0.2s */

/* Animations (modal, slide, etc.) */
transition: all var(--transition-normal);  /* 0.3s */
```

---

### 5️⃣ Typographie Hiérarchique

```css
/* Titre principal */
.section-title {
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--color-text-primary);
}

/* Titre secondaire */
.card-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--color-text-primary);
}

/* Corps */
.body-text {
    font-size: 0.95rem;
    color: var(--color-text-secondary);
    line-height: 1.6;
}

/* Petit texte */
.small-text {
    font-size: 0.875rem;
    color: var(--color-text-muted);
}
```

---

## 🔧 Composants Courants

### Bouton Primaire

```css
.btn-primary {
    background: var(--color-accent-primary);
    border: 1px solid var(--color-accent-primary);
    border-radius: var(--radius-md);
    padding: var(--spacing-md) var(--spacing-xl);
    color: white;
    font-weight: 600;
    transition: all var(--transition-fast);
}

.btn-primary:hover {
    background: var(--color-accent-hover);
    border-color: var(--color-accent-hover);
    box-shadow: 0 4px 12px rgba(88, 166, 255, 0.3);
}
```

### Input / Textarea

```css
.form-input {
    background: var(--color-bg-tertiary);
    border: 1px solid var(--color-accent-border);
    border-radius: var(--radius-md);
    padding: var(--spacing-md);
    color: var(--color-text-primary);
    font-family: inherit;
    transition: all var(--transition-fast);
}

.form-input:focus {
    outline: none;
    border-color: var(--color-accent-primary);
    background: var(--color-bg-secondary);
    box-shadow: 0 0 0 3px rgba(88, 166, 255, 0.1);
}
```

### Badge

```css
.badge {
    display: inline-block;
    background: var(--color-accent-hover);
    color: white;
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    font-size: 0.75rem;
    font-weight: 600;
}

.badge.success {
    background: var(--color-accent-success);
}
```

### Modal

```css
.modal {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.7);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 200;
}

.modal-content {
    background: var(--color-bg-secondary);
    border: 1px solid var(--color-accent-border);
    border-radius: var(--radius-lg);
    padding: var(--spacing-2xl);
    max-width: 500px;
    width: 90%;
    max-height: 90vh;
    overflow-y: auto;
}
```

---

## 📱 Responsive Design

### Breakpoints

- **Mobile**: `max-width: 600px` - Grille simple (1 colonne)
- **Tablet**: `601px - 1024px` - Grille flexible
- **Desktop**: `1025px+` - Grille optimale, max-width: 1000px

### Pattern

```css
/* Desktop (par défaut) */
.grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: var(--spacing-lg);
}

/* Tablet */
@media (max-width: 1024px) {
    .grid {
        grid-template-columns: 1fr;
    }
}

/* Mobile */
@media (max-width: 600px) {
    .grid {
        gap: var(--spacing-md);
    }
    
    .flex-container {
        flex-direction: column;
    }
}
```

---

## 🎯 Checklist pour Nouveaux Composants

- [ ] Utilise les variables CSS (pas de hardcoding)
- [ ] Utilise la grille d'espacement (`--spacing-*`)
- [ ] Respecte la hiérarchie typographique
- [ ] Hover state + transition cohérent
- [ ] Accessible (contraste min 4.5:1, focus visible)
- [ ] Testé responsive (mobile, tablet, desktop)
- [ ] Commentaires pour code non-évident

---

## 📚 Fichiers CSS

```
assets/css/
├── style.css              (Principal - 1400+ lignes)
├── design-system.md       (Charte graphique)
└── README.md              (Ce fichier)
```

**Ne créez pas de nouveaux fichiers CSS** - tout doit aller dans `style.css` centralisé.

---

## 🤔 Questions?

Si vous avez des questions sur :
- **Quelle couleur utiliser** → Consulter les variables
- **Comment espacer les éléments** → Utiliser `--spacing-*`
- **Comment faire un hover** → Copier le pattern d'un composant similaire
- **Comment faire responsive** → Utiliser les breakpoints documentés

**Toujours vérifier `design-system.md` en premier!** ✨
