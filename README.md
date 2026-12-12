# the feedback hat

A no-login web app that pairs people up for feedback.

Start a session and you get a private link like `/s/k3x9pwa`. Add each person's name (email is optional), and the app
works out who gives feedback to whom: everyone gets feedback from three other people (two if there are only
three of you, one if there are only two), and everyone gives as much feedback as they get. Nobody is asked
for feedback on themselves. "Shake the hat" draws again.

There are no accounts: anyone with a session's link can see and change it. The app sends no email.

## How the pairing works

See `app/Support/FeedbackHat.php`. People are shuffled into a circle and each person gives feedback to the
next k people round it, where k = min(3, n − 1). The shuffle is seeded by the session, so the draw is stable
until someone joins, leaves, or the hat is shaken. The original brief and decisions are in `docs/spec.md`.

## Stack

Laravel 13, SQLite, Blade + Tailwind (Vite), Pest. `public/build` is committed, so the server needs no Node.

## Run it locally

```sh
composer install
cp .env.example .env && php artisan key:generate
touch database/database.sqlite && php artisan migrate
npm install && npm run build
./dev.sh            # http://127.0.0.1:8000
./vendor/bin/pest   # tests
```

## Deploy

`deploy/Caddyfile.feedbackhat.vjbe.net` holds the Caddy block. On the server, `./deploy.sh` pulls, installs,
migrates and caches.

## Licence

MIT
