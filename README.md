# CodeQuest

CodeQuest is a gamified web platform for learning basic programming. Learners pick a language, then work through a path of levels: short, practical lessons followed by practice questions with immediate feedback. The interface is in Indonesian and styled like a retro terminal.

It is built for university and school students, from complete beginners to fairly confident learners, and aims at the problems they reported most: material that is too theoretical, losing motivation, and not knowing what to learn next.

## Features

- **Accounts:** register, sign in, and sign out; reset a forgotten password by email; a profile page (behind a password check) to change name or email or delete the account; a separate page to change the password. Auth was scaffolded with Laravel Breeze and restyled to the site's theme.
- **Languages:** Python, Java, and C, each with its own learning path.
- **Learning path:** one node per level. Each level opens a page with its lessons and practice, also drawn as a path.
- **Lessons:** start with a code example and its output, then explain.
- **Practice:** five question types (predict the output, fill in the code, multiple choice, case studies, and writing code). Answers are checked on the server, and every answer gets an explanation, right or wrong. In "Tulis Kode" questions the learner writes a whole program in a code editor (CodeMirror, with syntax colors and suggestions for keywords, functions, and their own names), runs it as often as they like with input they type in an Input console (a run with the sample input says whether the output already matches the expected output), and sends it; it's correct when it prints the expected output for the sample input. The program is then run again with other input, or with other values when the question gives starting values or code to change, so printing the expected output directly doesn't pass. The code runs on a Piston server ([see below](#running-learners-code-piston)).
- **Unlocking in order:** each lesson, then the level's practice, then the next level. The practice passes with at least the level's minimum score (70% for now), and finished steps stay open for review.
- **Saved progress:** every completed lesson and every answer is saved straight away.
- **XP:** a lesson gives its XP the first time it's finished, and a practice question the first time it's answered correctly. Each is earned once, so retries can't farm XP. The total is always in the navbar.
- **Progress page:** total XP and finished lessons, practice, and levels; each language's progress and XP; XP earned on each of the last 7 days; and practice with wrong answers to review.
- **Leaderboard:** learners ranked by XP this week (a fresh start every Monday) or of all time. It shows the top 10, the learner's own position, and first names with a last-name initial.
- **Forum:** learners ask about lessons and questions under a topic (Python, Java, C, or general) and reply to each other. The list shows the most recently active discussions first and can be filtered by topic. Posts are plain text that keeps line breaks and code indentation; authors can delete their own posts, and posting is rate-limited.

## Tech stack

- Laravel 12 on PHP 8.3
- Blade views with Bootstrap 5.3, built with Vite
- MySQL (via XAMPP) for development
- PHPUnit for tests, on an in-memory SQLite database
- [Piston](https://github.com/engineer-man/piston) in Docker, to run the code learners write

## Getting started

You need PHP 8.3, Composer, Node.js, and MySQL (XAMPP works).

1. Clone the repository and create the environment file:

   ```bash
   git clone https://github.com/RizStillLearning/CodeQuest.git
   cd CodeQuest
   cp .env.example .env
   ```

2. Create a MySQL database named `codequest` (for example in phpMyAdmin), then point `.env` at it:

   ```ini
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=codequest
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. Install everything, generate the app key, run the migrations, and build the assets:

   ```bash
   composer setup
   ```

4. Start the app and open http://localhost:8000:

   ```bash
   composer dev
   ```

   This runs the web server, queue worker, log viewer, and Vite together. On Windows the log viewer (Laravel Pail) stops straight away because PHP on Windows has no `pcntl` extension; the rest keeps running. You can also run `php artisan serve` and `npm run dev` in two terminals instead.

### Updating an existing copy

`composer setup` is only for the first install. After `git pull`, install any new packages and apply any new migrations before starting the app:

```bash
composer install
npm install
php artisan migrate
```

Vite can't find a package that isn't installed: after a change that adds one (such as CodeMirror for the "Tulis Kode" editor), skipping `npm install` makes `npm run build` fail, and with `npm run dev` the page loads without that script (the "Tulis Kode" editor stays a plain textarea).

## Running learners' code (Piston)

"Tulis Kode" questions run the learner's program on Piston, an open-source code runner. The public Piston API only serves approved projects, so CodeQuest uses its own Piston server in Docker. Without it the rest of the site works, but running or sending a "Tulis Kode" answer shows an error and saves nothing.

1. Install Docker (on Windows, Docker Desktop with the WSL 2 backend) and start Piston:

   ```bash
   docker run --privileged -dit -p 2000:2000 -v piston-data:/piston --name piston_api ghcr.io/engineer-man/piston
   ```

   Piston needs `--privileged` to sandbox the programs it runs, and the `piston-data` volume keeps the installed languages when the container is recreated. After a restart, `docker start piston_api` brings it back.

2. Install the three languages (the `gcc` package provides C):

   ```bash
   for language in python java gcc; do
     curl -X POST http://localhost:2000/api/v2/packages \
       -H "Content-Type: application/json" \
       -d "{\"language\":\"$language\",\"version\":\"*\"}"
   done
   ```

   `curl http://localhost:2000/api/v2/runtimes` lists what is installed.

3. `.env` already points at this server (`PISTON_URL=http://localhost:2000/api/v2`). Set `PISTON_TOKEN` only for a Piston server behind a proxy that asks for a bearer token.

4. Check that every "Tulis Kode" solution prints its expected output on this server:

   ```bash
   php artisan content:check-solutions
   ```

## Deploying to Railway

Railway builds the app with Railpack: it detects Laravel, installs the Composer and npm packages, runs `npm run build`, and serves `public/` with FrankenPHP. Each time the app starts, it runs the migrations and caches the config, routes, and views. CodeQuest has no queued jobs or scheduled tasks, so it needs only the app service and a MySQL database.

1. Create a Railway project, add a **MySQL** database, and add a service that deploys this GitHub repository.
2. In the service's **Settings**, generate a domain under **Networking**, and set the **Healthcheck Path** to `/up` so a deploy only goes live once the app answers.
3. In the service's **Variables**, set these (the raw editor takes them as they are):

   ```ini
   APP_NAME=CodeQuest
   APP_ENV=production
   APP_DEBUG=false
   APP_KEY=base64:...
   APP_URL=https://your-domain.up.railway.app
   APP_LOCALE=id
   DB_CONNECTION=mysql
   DB_URL=${{MySQL.MYSQL_URL}}
   LOG_CHANNEL=stderr
   PISTON_URL=https://your-piston-server/api/v2
   ```

   Generate `APP_KEY` locally with `php artisan key:generate --show`, and use the domain from step 2 in `APP_URL`. `DB_URL` takes the database's private address from the MySQL service. `LOG_CHANNEL=stderr` sends Laravel's logs to Railway's log view, because files written in the service are lost on every deploy.

4. Deploy, open the domain, and register an account.

Two parts need more than Railway:

- **Piston** can't run on Railway, which doesn't allow `--privileged` containers. Run it on a server with Docker as described above, put it behind HTTPS with a proxy that asks for a bearer token, and set `PISTON_URL` and `PISTON_TOKEN`. Without it the rest of the site works, but "Tulis Kode" answers show an error.
- **Email:** Railway blocks SMTP on its Free, Trial, and Hobby plans. Until a mailer is set up, `MAIL_MAILER` stays `log`, so password reset emails only show up in the logs. On the Pro plan, set the `MAIL_*` SMTP variables; on the other plans, use an email service with an HTTPS API instead.

## Commands

| Command | What it does |
|---|---|
| `composer setup` | First-time setup: dependencies, `.env`, app key, migrations, assets |
| `composer dev` | Run the app locally |
| `composer test` | Run all tests |
| `php artisan test --filter=ProgressTest` | Run one test class |
| `php artisan migrate` | Apply new migrations |
| `php artisan content:check-solutions` | Run every "Tulis Kode" solution on Piston and check what it prints |
| `npm run build` | Build the frontend assets |
| `./vendor/bin/pint --dirty` | Format the PHP files you changed |

## Writing lessons and questions

All learning content lives in [`content/`](content/) as plain files, so it can be changed without touching code:

```text
content/
  python/
    level-01-basic-programming/
      level.yaml        title, description, and the score needed to pass
      lessons/          one Markdown file per lesson
      questions.yaml    the level's practice questions
```

The file formats and writing rules are in [`content/README.md`](content/README.md). The site reads the files on every request, so a saved change shows up on the next page refresh. Run `composer test` after editing: the tests check every file against those rules, open every lesson and question page, and confirm that each question's own answer is accepted. The tests never reach a real Piston server, so after changing a "Tulis Kode" question also run `php artisan content:check-solutions`.

## Project structure

| Path | Contents |
|---|---|
| `app/Content/` | Reads `content/` into languages, levels, lessons, and questions |
| `app/Progress/` | The unlock rule: what a learner has done and what they may open |
| `app/Piston/` | Runs learners' code on the Piston server |
| `app/Http/Controllers/` | One controller per page |
| `app/ViewModels/` | Display logic for the learning paths |
| `app/Models/` | Users, completed steps, and saved answers |
| `resources/views/` | Blade pages, layouts, and partials |
| `resources/css/app.css` | The retro terminal theme |
| `content/` | Lessons and questions |
| `docs/` | User research and design references |
| `tests/` | Feature and unit tests |
