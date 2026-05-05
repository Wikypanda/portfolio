Short description
This repository is a small PHP portfolio site (single-entrypoint MVC-like pattern) used as a personal portfolio and tech-watch demo. The app is lightweight, file-based (no DB required for the main views), and organized into simple controller/model/view files under the project root.

How to be helpful
- Prefer minimal, focused edits. Change only the files required to implement a feature or fix a bug.
- Preserve the simple MVC convention used here: `index.php` is the single entrypoint and routes to `controllers/PortfolioController.php`. Views live in `views/`, models in `models/`, and small helpers in `lib/`.
- Use PHP 7+ compatible syntax. Avoid adding heavy frameworks or new runtime requirements without explicit user consent.

Project architecture (big picture)
- index.php: the single entrypoint. It performs very small routing based on `action` (e.g. `index`, `project`, `competence`, `contact`) and delegates to `PortfolioController`.
- controllers/PortfolioController.php: orchestrates data retrieval from `models/PortfolioModel.php`, prepares `$data`, and includes `views/portfolio.php` which then includes section partials.
- models/PortfolioModel.php: contains the data access layer — currently returning static arrays (projects, skills, experiences) and small behaviours (contact logging, competence matrix, tech-watch pagination via `lib/RSSFeedParser.php`). Treat this file as the canonical source of domain data.
- views/: PHP templates and partials. `views/portfolio.php` is the main layout that includes `views/sections/*` for page sections.
- assets/js/app.js: client-side behaviour (modals, AJAX fetch to `index.php?action=project` and `index.php?action=competence`, and contact form POST to `index.php?action=contact`). Use this to understand client-server interactions rather than adding new AJAX routes unless necessary.
- lib/RSSFeedParser.php: encapsulates tech-watch article parsing with a small cache under `cache/rss/`. It currently uses a static fallback file `lib/fallback_articles.php` instead of external feeds.

Conventions and patterns to follow
- Single-entry routing: all HTTP endpoints are handled by `index.php?action=...`. When adding features, either extend the switch in `index.php` or add handling in `PortfolioController`. Keep behaviour small and explicit.
- Data: Most model methods return associative arrays (not objects). Keep returned array shapes consistent (see `getProjectById`, `getCompetenceDetails`, `getTechWatch`). Example: project has fields `id,title,description,tech,link,image,competences`.
- Views: templates expect sanitized data in many places (controller uses `htmlspecialchars` in views). When returning JSON endpoints (`action=project` or `action=competence`) use `header('Content-Type: application/json')` and `json_encode()` like existing code.
- Logging and side-effects: contact messages are logged to `cache/contact_logs/messages_YYYY-MM-DD.txt`. Prefer that flow for debugging; do not assume a working SMTP. `config/contact.php` provides CONTACT_EMAIL constant used by `PortfolioModel::sendContactMessage`.
- Caching: RSS parser caches JSON files in `cache/rss/`. If you add external requests, ensure caching respects that folder and is robust to missing network connectivity.

Developer workflows & quick commands
- Local server: this project runs on a typical PHP + Apache stack (WAMP used by the author). To run locally (Windows with WAMP): place project in www, ensure Apache is serving it and browse to the project root e.g. http://localhost/portfolio/index.php. No special build step required.
- Debugging AJAX: `assets/js/app.js` makes fetch requests to `index.php?action=...`. Use browser DevTools Network tab to inspect requests and responses.
- View logs: contact logs are under `cache/contact_logs/`. RSS cache files are under `cache/rss/`.

Integration points & external dependencies
- Email: `PortfolioModel::sendContactMessage` uses PHP's `mail()` when available but always writes to `cache/contact_logs` for local traceability. `config/contact.php` holds email/SMPP config (mostly placeholders).
- RSS / Tech-watch: `lib/RSSFeedParser.php` loads `lib/fallback_articles.php` by default. If you add external feeds, update `$this->feeds` and respect `cache/rss/` for cache files.
- Subprojects: `Projets/` contains demos and sub-apps (e.g., `ap_armee`, `m2lv4`) that may include their own APIs and database files — be careful when editing paths or links that reference `projets/`.

Recommended small tasks for AI agents
- Fix: sanitize all inputs consistently where missing (controller already uses `htmlspecialchars` for some inputs; keep the same approach). Example: `index.php` routing reads `$_GET['action']` and `PortfolioController` expects sanitized `code` for competence details.
- Improve: make `config/contact.php` load optional SMTP settings only when `mail()` is unavailable; document behavior in comments and keep backward compatibility with log-only mode.
- Add: simple unit-like smoke tests (PHP scripts under `tests/` that `require` model/controller and assert returned array shapes). Keep tests lightweight and not dependent on external services.

What not to change without asking
- Replacing the simple router with a framework (Slim, Laravel) — this is a small educational portfolio and the single-file router is intentional.
- Changing the storage model from file/static arrays to a DB without the user's approval — large migration.
- Removing or relocating `cache/` or `config/contact.php` without updating code references.

Files to read first when you land in the repo
- `index.php` — entrypoint and route map
- `controllers/PortfolioController.php` — controller logic and JSON endpoints
- `models/PortfolioModel.php` — data shapes and side-effects (contact logging, tech-watch)
- `lib/RSSFeedParser.php` and `lib/fallback_articles.php` — tech-watch logic and caching
- `assets/js/app.js` — client-side interactions and expected JSON shapes
- `views/portfolio.php` and `views/sections/*.php` — template expectations and HTML IDs/classes used by JS
- `assets/css/style.css` — centralized stylesheet with CSS variables and harmonized design system

CSS & Design System
- **Charte**: Dark mode cohérent (bleu + gris). Tous les styles dans `assets/css/style.css` (une seule feuille centralisée).
- **Variables CSS**: Toutes disponibles au `:root` (couleurs, espacement, transitions, radius). Consulter `assets/css/design-system.md` pour la palette et les valeurs.
- **Pattern standard pour cartes**: background secondaire, bordure, radius-md, padding-lg, hover: bordure primaire + bg tertaire.
- **Espacements**: Utiliser `--spacing-lg` (1rem), `--spacing-xl` (1.5rem), etc. au lieu de valeurs hardcodées. Jamais de px arbitraires.
- **Transitions**: Deux vitesses seulement — `--transition-fast` (0.2s, hover) et `--transition-normal` (0.3s, animations).
- **Responsive**: Breakpoint mobile = 600px. Tests requis sur mobile, tablet, desktop.
- **Documentation**: Lire `assets/css/GUIDE_CSS.md` pour les patterns courants (bouton, input, modal) et bonnes pratiques.
- **Pas de nouveaux fichiers CSS**: Tout doit aller dans `style.css` centralisé. Pas de fichiers CSS séparés par composant (ils sont commentés et organisés par section dans style.css).

If you need more context or approval
- Ask the repository owner before introducing new composer dependencies or changing the runtime (PHP version requirement).
- For feature changes that add external network calls (RSS, SMTP), mention how you'll handle local dev (fallbacks/logging) and caching.

End