# Charte Graphique - Portfolio Elias Perez

## 🎨 Palette de Couleurs

### Fond (Dark Mode)
- **Primary**: `#0d1117` - Fond principal (très sombre)
- **Secondary**: `#161b22` - Fond secondaire (cartes, sections)
- **Tertiary**: `#21262d` - Accent fond

### Texte
- **Primary**: `#f0f6fc` - Texte principal (blanc cassé)
- **Secondary**: `#c9d1d9` - Texte secondaire
- **Muted**: `#8b949e` - Texte atténué (descriptions)

### Accents
- **Primary Accent**: `#58a6ff` - Bleu principal (liens, boutons)
- **Hover Accent**: `#1f6feb` - Bleu hover
- **Success**: `#238636` - Vert succès
- **Border**: `#30363d` - Bordures

### États
- **Hover**: Passer à la teinte plus claire/foncée
- **Focus**: Ajouter une `box-shadow` avec l'accent primary
- **Active**: Réduire opacité ou augmenter contraste

---

## 📐 Espacements

- **XS** (0.25rem): Micro-espacements
- **SM** (0.5rem): Petit espace
- **MD** (0.75rem): Moyen
- **LG** (1rem): Large
- **XL** (1.5rem): Extra large
- **2XL** (2rem): Double large
- **3XL** (3rem): Triple large

---

## 🔲 Border Radius

- **SM**: 4px - Éléments petits
- **MD**: 6px - Éléments moyens (cartes, inputs)
- **LG**: 8px - Éléments grands
- **FULL**: 20px - Badges, avatars (arrondis)

---

## ⚡ Transitions

- **Fast**: 0.2s ease - Interactions rapides (hover, focus)
- **Normal**: 0.3s ease - Animations standard (modal, slide)

---

## 📱 Breakpoints

- **Mobile**: max-width 600px
- **Tablet**: 601px - 1024px (flex layout)
- **Desktop**: 1025px+ (max-width container: 1000px)

---

## 🎯 Composants Standards

### Cartes (Card)
- Background: Secondary
- Border: 1px solid Border
- Border Radius: MD
- Padding: LG
- Hover: Border → Primary Accent, Background → Tertiary

### Boutons (Button)
- Padding: MD LG
- Border Radius: MD
- Font Weight: 600
- Transition: all var(--transition-fast)
- **Primary**: Background Accent, Text white
- **Secondary**: Background Tertiary, Border Accent, Text Secondary

### Inputs (Input, Textarea)
- Background: Tertiary
- Border: 1px solid Border
- Border Radius: MD
- Padding: MD
- Focus: Border → Accent, Box-shadow: accent rgba

### Modales
- Position: fixed, inset 0
- Background: rgba(0,0,0,0.7)
- Content Background: Secondary
- Z-index: 200

---

## ✍️ Typographie

- **Family**: system-ui, -apple-system, sans-serif
- **Base Size**: 1rem
- **Line Height**: 1.6

### Hiérarchie
- **H1** (section-title): 1.5rem, weight 600
- **H2** (card-title): 1.1rem, weight 600
- **H3**: 1rem, weight 600
- **Body**: 0.9rem, color text-secondary
- **Small**: 0.875rem, color text-muted
- **Tiny**: 0.75rem, color text-muted

---

## 🔗 Recommandations

1. **Utilisez toujours les variables CSS** - Ne hardcodez pas les couleurs
2. **Respectez les espacements** - Grid/flex avec gap: var(--spacing-*)
3. **Transitions cohérentes** - Utilisez fast ou normal, pas de durées custom
4. **Accessibilité** - Ratio contraste min 4.5:1 pour le texte
5. **Responsive** - Tester sur mobile, tablet, desktop

---

## 📝 Exemple Structure

```css
.mon-composant {
    background: var(--color-bg-secondary);
    border: 1px solid var(--color-accent-border);
    border-radius: var(--radius-md);
    padding: var(--spacing-lg);
    transition: all var(--transition-fast);
    color: var(--color-text-secondary);
}

.mon-composant:hover {
    border-color: var(--color-accent-primary);
    background: var(--color-bg-tertiary);
}
```
