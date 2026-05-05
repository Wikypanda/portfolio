# 🎨 CSS - Portfolio Elias Perez

## Vue d'Ensemble

Ce dossier contient la **charte graphique centralisée** et les styles du portfolio.

```
assets/css/
├── style.css           ← Tous les styles (1400+ lignes, bien organisés)
├── design-system.md    ← Définition des variables et palette
├── GUIDE_CSS.md        ← Guide pour développeurs (bonnes pratiques)
└── README.md           ← Ce fichier
```

---

## 🎯 Objectif

**Harmoniser visuellement le portfolio** :
- ✅ Thème cohérent (Dark Mode bleu)
- ✅ Variables centralisées
- ✅ Composants réutilisables
- ✅ Responsive design
- ✅ Accessibilité

---

## 🚀 Démarrage Rapide

### Pour Ajouter un Nouveau Composant

1. Ouvrir `style.css`
2. Chercher une section similaire (ex: `.card` pour créer une carte)
3. Copier le pattern et adapter
4. **Toujours utiliser les variables CSS** :

```css
.mon-composant {
    background: var(--color-bg-secondary);
    color: var(--color-text-primary);
    border: 1px solid var(--color-accent-border);
    padding: var(--spacing-lg);
    border-radius: var(--radius-md);
}
```

### Pour Comprendre la Charte

👉 **Lire `design-system.md`** - Explique :
- Palette de couleurs
- Espacement
- Typographie
- States (hover, focus, active)

### Pour des Bonnes Pratiques

👉 **Lire `GUIDE_CSS.md`** - Contient :
- Checklist pour nouveaux composants
- Patterns CSS courants (bouton, input, modal)
- Responsive design
- Exemples bon/mauvais code

---

## 📐 Variables Principales

### Couleurs (dark mode)
```css
--color-bg-primary: #0d1117;         /* Fond foncé */
--color-bg-secondary: #161b22;       /* Cartes */
--color-accent-primary: #58a6ff;     /* Bleu */
--color-text-primary: #f0f6fc;       /* Texte blanc */
--color-text-muted: #8b949e;         /* Texte gris */
```

### Espacements
```css
--spacing-lg: 1rem;       /* Espacement standard */
--spacing-xl: 1.5rem;     /* Entre sections */
--spacing-2xl: 2rem;      /* Entre grandes zones */
```

### Transitions
```css
--transition-fast: 0.2s ease;    /* Hover rapide */
--transition-normal: 0.3s ease;  /* Animations */
```

**👉 Consulter `style.css` lignes 1-45 pour la liste complète**

---

## 📝 Organisation de `style.css`

Le fichier est organisé en sections :

```css
/* ==========================================
   1. Variables CSS - Thème Cohérent
   ========================================== */

/* 2. Reset & Base */

/* 3. Navigation */

/* 4. Main Content & Layout */

/* 5. About Section */

/* 6. Skills Grid */

/* 7. Projects Grid */

/* 8. Modals */

/* 9. Experience */

/* 10. Contact & Form */

/* 11. Footer */

/* 12. Tech Watch Section */

/* 13. Pagination */

/* 14. Compétences Détails */

/* 15. Responsive Media Queries */
```

**Chercher par section** : Ctrl+F → `/* 6. Skills Grid */`

---

## 🔍 Checklist d'Harmonisation

- ✅ Toutes les couleurs utilisent `--color-*`
- ✅ Tous les espacements utilisent `--spacing-*`
- ✅ Toutes les transitions utilisent `--transition-*`
- ✅ Tous les radius utilisent `--radius-*`
- ✅ Cartes cohérentes (background, border, padding, hover)
- ✅ Responsive testé (600px, 1024px)
- ✅ Contraste texte ≥ 4.5:1 (WCAG)

---

## 🎨 Palette Couleur

| Usage | Couleur | Code | Utilisation |
|-------|---------|------|-------------|
| Fond app | Noir très foncé | `#0d1117` | Arrière-plan principal |
| Cartes | Gris foncé | `#161b22` | Conteneurs, sections |
| Accent fond | Gris moyen | `#21262d` | Hover, surlignage |
| Texte blanc | Blanc cassé | `#f0f6fc` | Titres, texte principal |
| Texte normal | Gris clair | `#c9d1d9` | Corps, contenu |
| Texte atténué | Gris moyen | `#8b949e` | Descriptions, labels |
| Accent bleu | Bleu clair | `#58a6ff` | Liens, boutons, accents |
| Accent hover | Bleu foncé | `#1f6feb` | État hover des bleus |
| Succès | Vert | `#238636` | Messages, validations |
| Bordure | Gris | `#30363d` | Contours, séparations |

---

## 🔗 Lien vers les Autres Projets

### ⚠️ Sous-projets (m2lv4, ap_armee, Site_statique)

Ces projets ont **leurs propres CSS** et ne sont pas harmonisés avec le portfolio. Ils restent à jour dans leur dossier respectif.

Pour les harmoniser ultérieurement:
- `Projets/m2lv4/m2lv4/styles/` → Utiliser variables de `assets/css/style.css`
- `Projets/ap_armee/` → Créer variables cohérentes
- `Projets/Site_statique/style.css` → Refondre avec charte portfolio

---

## 📚 Ressources

- **Design System**: `design-system.md`
- **Guide Dev**: `GUIDE_CSS.md`
- **Code Source**: `style.css`

---

## 💡 Astuces

### Trouver une Couleur
```
Ctrl+F "color-" dans style.css → Voir toutes les utilisations
```

### Ajouter un Nouvel Espacement
```css
/* Ajouter en haut du :root */
--spacing-4xl: 4rem;

/* Puis utiliser */
.mon-composant {
    margin: var(--spacing-4xl);
}
```

### Tester le Responsive
```
DevTools → Ctrl+Shift+M → Sélectionner "iPad" ou "iPhone"
```

### Copier un Pattern
1. Chercher un composant similaire
2. Adapter les classes/variables
3. Tester hover, focus, mobile

---

## ✨ Vous Avez une Question?

1. **Sur les couleurs** → Consulter `design-system.md`
2. **Sur comment faire** → Consulter `GUIDE_CSS.md`
3. **Chercher dans le code** → Ctrl+F dans `style.css`
4. **Pas trouvé** → Demander à l'équipe!

---

**Happy Styling!** 🎨✨
