# pcg-db

The backend for **Lucky You**, a procedurally generated 2D platformer. It
handles player accounts, scores and the leaderboard, settings, the shop,
inventory, skins and characters, plus an admin dashboard. It uses Laravel 13
with Sanctum.

It is one of three repos:

| Repo | What it is |
|---|---|
| [pcg](https://github.com/AwasthiNikhil/pcg) | The game client (Phaser 3 + Vite) |
| [PCG-for-game-levels-generation](https://github.com/AwasthiNikhil/PCG-for-game-levels-generation) | Level generators and the Flask API |
| **pcg-db** (this one) | Accounts, scores, shop, skins and the admin dashboard |

## Run it

To run the whole game (all three repos), follow
[Run the whole game locally](https://github.com/AwasthiNikhil/pcg#run-the-whole-game-locally)
in the pcg README.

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
| `POST /api/addCoin`, `POST /api/subCoin` | Adjusts the player's coins: 1–2000 per call, and never below zero |
| `GET /api/scores`, `POST /api/scores` | The player's score history, or submits a level score |
| `GET /api/leaderboard` | Players ranked by the sum of their best score on each level, with the highest level each has reached |
| `GET /api/settings`, `PUT /api/settings` | Volumes and key bindings |
| `GET /api/items`, `GET /api/items/{id}` | The catalogue: gear (bombs, walls) and skins, each with a tint colour |
| `POST /api/shop/buy` | Buys one item in a single transaction: checks the balance, takes the coins, adds the item. Refuses a skin you already own |
| `PUT /api/skin` | Equips an owned skin (`item_id`), or `null` for the default look |
| `PUT /api/character` | Switches character: `rookie`, `warrior`, `mage` or `archer`. Free |
| `GET /api/inventory`, `POST /api/inventory`, `POST /api/inventory/remove`, `POST /api/inventory/spend` | The player's items |

### Scores

The game client computes a level's score. `POST /api/scores` only accepts it if:

- the level is one you've reached: one you've already cleared, or the next new one;
- the score is no higher than the maximum that level allows.

`app/Support/Scoring.php` computes that maximum: every coin, every enemy, a
full clock and one combo through all of them. Its weights mirror
`src/scoring.js` in the game client. Keep the two files in sync.

### Skins and characters

The `2026_10_21_000100_add_skins` migration adds:

- a `tint` colour per skin item, used to tint the player sprite;
- `users.skin_item_id`, the equipped skin;
- three skins next to Golden: Frost, Ember and Shadow.

A character is stored in `users.avatar`. Skin and character perks are applied
by the game client (`src/perks.js`).

The `2026_10_21_000000_move_place_wall_below_to_q` migration moves saved key
bindings from S to Q for place-wall-below, because S is now dash-down. It also
adds the new dash keys to saved bindings.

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
