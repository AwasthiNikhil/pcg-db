# pcg-db

The backend for **Lucky You**, a procedurally generated 2D tile game. It
handles player accounts, scores and the leaderboard, settings, the shop and
inventory, plus an admin dashboard. It uses Laravel 13 with Sanctum.

It is one of three repos:

| Repo | What it is |
|---|---|
| [pcg](https://github.com/AwasthiNikhil/pcg) | The game client (Phaser 3 + Vite) |
| [PCG-for-game-levels-generation](https://github.com/AwasthiNikhil/PCG-for-game-levels-generation) | Level generators and the Flask API |
| **pcg-db** (this one) | Accounts, scores, shop and the admin dashboard |

## Run it

You need PHP 8.3 or newer, Composer and Node.

```sh
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
npm ci && npm run build          # admin dashboard assets
php artisan serve --port 8091
```

The game client expects the API at `http://127.0.0.1:8091/api`. The example
`.env` uses SQLite. For MySQL, change the `DB_*` settings.

### Seeded accounts

These are for local use only:

| Account | Login |
|---|---|
| Admin dashboard (`/admin/login`) | `admin@example.com` / `secret123` |
| Players | `player1` / `password`, `player2` / `password` |

## API

Players authenticate with a Sanctum bearer token returned by `register` or
`login`. Send it on every other call as `Authorization: Bearer <token>`.

| Method and path | What it does |
|---|---|
| `POST /api/register`, `POST /api/login` | Creates an account or logs in; returns `{ user, token }` |
| `GET /api/user`, `POST /api/logout`, `POST /api/change-password` | The current account |
| `POST /api/addCoin`, `POST /api/subCoin` | Adjusts the player's coins |
| `GET /api/scores`, `POST /api/scores` | The player's score history, or submits a score |
| `GET /api/leaderboard` | Top scores |
| `GET /api/settings`, `PUT /api/settings` | Volumes and key bindings |
| `GET /api/items`, `GET /api/items/{id}` | The shop catalogue |
| `GET /api/inventory`, `POST /api/inventory`, `POST /api/inventory/remove`, `POST /api/inventory/spend` | The player's items |

## Admin dashboard

Log in at `/admin/login`. The dashboard has three tabs:

- **Stats:** total players and how many are online
- **Players:** search players, view details, and ban or unban
- **Top-up:** add coins to a player

The dashboard calls `/api/players`, `/api/players/{id}` and `/api/admin/*`.
Those routes need the admin's web session, and the CSRF token on writes.
Player tokens can't reach them.

## Tests

```sh
php artisan test
```
