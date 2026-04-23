# 💰 ExpenseTracker

Tracker de dépenses personnelles avec budgets, catégories et dashboard.

## Architecture

| Service | Port | Description |
|---------|------|-------------|
| Backend (Laravel) | 8000 | API REST + Auth |
| Frontend (React) | 5173 | Interface utilisateur |
| MySQL | 3306 | Base de données |
| phpMyAdmin | 8080 | Admin BDD |

## Équipe de 4

| Membre | Module | Stack |
|--------|--------|-------|
| Dev 1 | Auth & Profils | Laravel Sanctum, migrations |
| Dev 2 | Transactions | CRUD dépenses/revenus, catégories |
| Dev 3 | Budgets | Budgets mensuels, alertes, middleware |
| Dev 4 | Dashboard & Stats | React, Recharts, stats API |

## Démarrage rapide

```bash
docker-compose up -d
docker-compose exec backend php artisan migrate
docker-compose exec backend php artisan db:seed
```

- Backend : http://localhost:8000
- Frontend : http://localhost:5173
- phpMyAdmin : http://localhost:8080

## Branches

- `main` — production
- `develop` — intégration
- `feature/nom-du-module` — features individuelles

## CI/CD

Tout push déclenche : build → lint → tests.
Merge sur `main` déclenche le déploiement sur o2switch.
