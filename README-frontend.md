# ExpoConnect Frontend (Local)

Quick steps to run the frontend locally in this workspace.

Prerequisites:
- Node.js 18+ and npm
- PHP 8.3 and Composer (already required by the project)

Install dependencies and build assets:

```bash
npm install
npm run build
```

Run the Laravel server (serves the built assets):

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

For development with hot-reload (recommended while editing frontend):

```bash
npm run dev
# in another terminal
php artisan serve
```

Notes:
- The frontend is a Vue 3 app mounted in `resources/js/App.vue` and outputs via Vite into `public/build`.
- If you get missing packages, run `npm install` again or check `package.json` for required dependencies.
