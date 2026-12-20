# CodeQuest

CodeQuest is a gamified web platform for learning basic programming. Learners pick a language, then work through a path of levels: short, practical lessons followed by practice questions with immediate feedback. The interface is in Indonesian and styled like a retro terminal.

It is built for university and school students, from complete beginners to fairly confident learners, and aims at the problems they reported most: material that is too theoretical, losing motivation, and not knowing what to learn next.

## Features

- **Accounts:** register, sign in, and sign out; reset a forgotten password by email; a profile page (behind a password check) to change name or email or delete the account; a separate page to change the password. Auth was scaffolded with Laravel Breeze and restyled to the site's theme.
- **Languages:** Python, Java, and C, each with its own learning path.
- **Learning path:** one node per level. Each level opens a page with its lessons and practice, also drawn as a path.
- **Lessons:** start with a code example and its output, then explain.
- **Practice:** five question types (predict the output, fill in the code, multiple choice, case studies, and writing code). Answers are checked on the server, and every answer gets an explanation, right or wrong. In "Tulis Kode" questions the learner writes a whole program in a code editor (CodeMirror, with syntax colors and suggestions for keywords, functions, and their own names), runs it as often as they like, and sends it. Most questions have two test cases: the sample input, then other input (or other values when the question gives starting values or code to change), so printing the expected output directly doesn't pass. Each run shows every test case's output next to the expected output and whether it's right; the answer is correct when all of them are. Learners can also type their own input in an Input console to see what their program prints. The code runs on a Piston server ([see below](#running-learners-code-piston)).
- **Unlocking in order:** each lesson, then the level's practice, then the next level. The practice passes with at least the level's minimum score (70% for now), and finished steps stay open for review. Once every question is answered, learners can redo the ones they got wrong; correct answers are kept, and a wrong one stays marked until it's answered again.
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
   PISTON_TOKEN=...
   ```

   Generate `APP_KEY` locally with `php artisan key:generate --show`, and use the domain from step 2 in `APP_URL`. `DB_URL` takes the database's private address from the MySQL service. `LOG_CHANNEL=stderr` sends Laravel's logs to Railway's log view, because files written in the service are lost on every deploy. `PISTON_URL` and `PISTON_TOKEN` come from the Piston server ([see below](#running-piston-on-a-vps)).

4. Deploy, open the domain, and register an account.

Two parts need more than Railway:

- **Piston** can't run on Railway, which doesn't allow `--privileged` containers, so it runs on a server of its own ([see below](#running-piston-on-a-vps)). Without it the rest of the site works, but "Tulis Kode" answers show an error. A [fallback server](#a-fallback-piston-server) can take over while that server is down.
- **Email:** Railway blocks SMTP on its Free, Trial, and Hobby plans. Until a mailer is set up, `MAIL_MAILER` stays `log`, so password reset emails only show up in the logs. On the Pro plan, set the `MAIL_*` SMTP variables; on the other plans, use an email service with an HTTPS API instead.

### Running Piston on a VPS

Piston needs a server where Docker may run `--privileged` containers, such as an Ubuntu VPS (22.04 or newer, x86-64). 2 GB of memory and 2 cores are enough; Java is the heaviest language to run. Caddy sits in front of Piston: it adds HTTPS and turns away requests without the token, because Piston has no login of its own.

1. Let SSH, HTTP, and HTTPS through the firewall, and open the same ports in the VPS provider's firewall if it has one:

   ```bash
   sudo ufw allow OpenSSH
   sudo ufw allow 80,443/tcp
   sudo ufw enable
   ```

2. Install Docker and start Piston:

   ```bash
   sudo apt install -y docker.io
   sudo docker run --privileged -dit -p 127.0.0.1:2000:2000 -v piston-data:/piston \
     -e PISTON_MAX_CONCURRENT_JOBS=2 \
     -e PISTON_RUN_MEMORY_LIMIT=268435456 \
     -e PISTON_COMPILE_MEMORY_LIMIT=268435456 \
     -e PISTON_LIMIT_OVERRIDES='{"java":{"run_cpu_time":10000}}' \
     --name piston_api --restart unless-stopped ghcr.io/engineer-man/piston
   ```

   - `127.0.0.1:2000` keeps Piston reachable only from the server itself, so everything from outside goes through Caddy.
   - `PISTON_MAX_CONCURRENT_JOBS` is the number of cores (`nproc`). Runs beyond it wait in Piston's queue.
   - The memory limits give each program 256 MB, so one runaway program can't use up the server's memory.
   - Java gets 10 seconds of CPU time instead of Piston's default 3. Piston compiles a Java file when it runs it, and the JVM works on several threads at once, so a Java run uses more CPU time than clock time: on a 2-core VPS the slowest solutions came close to 3 seconds of CPU time in under 2 seconds. The app's 3-second limit on clock time still stops a program that never ends.
   - `--restart unless-stopped` starts Piston again after a reboot.

   Then install the languages on the server as in step 2 of [Running learners' code](#running-learners-code-piston).

3. Make a token with `openssl rand -hex 32`, [install Caddy](https://caddyserver.com/docs/install), and write `/etc/caddy/Caddyfile`. A server without a domain name can use sslip.io: `203-0-113-10.sslip.io`, the server's IP with dashes, points to `203.0.113.10`, and Caddy gets a certificate for it as for any domain.

   ```
   203-0-113-10.sslip.io {
       @authorized header Authorization "Bearer <token>"
       handle @authorized {
           reverse_proxy 127.0.0.1:2000
       }
       respond 401
   }
   ```

   The file holds the token, so only root and Caddy should read it:

   ```bash
   sudo chown root:caddy /etc/caddy/Caddyfile
   sudo chmod 640 /etc/caddy/Caddyfile
   sudo systemctl reload caddy
   ```

   `sudo journalctl -u caddy` shows "certificate obtained successfully" once HTTPS works.

4. Check it from your own computer (in Windows PowerShell, type `curl.exe`). With the token, Piston lists its languages; without it, Caddy answers 401:

   ```bash
   curl -H "Authorization: Bearer <token>" https://203-0-113-10.sslip.io/api/v2/runtimes
   curl -i https://203-0-113-10.sslip.io/api/v2/runtimes
   ```

   Then set `PISTON_URL=https://203-0-113-10.sslip.io/api/v2` and `PISTON_TOKEN` in your shell and run `php artisan content:check-solutions`, which runs every "Tulis Kode" solution on the server.

5. Set the same `PISTON_URL` and `PISTON_TOKEN` in the Railway service's **Variables**.

### A fallback Piston server

With `PISTON_FALLBACK_URL` set next to `PISTON_URL`, a run goes to the fallback server whenever the main one can't be reached or answers with an error. After a failure the main server is skipped for a minute, so learners don't wait for its timeout on every run, and then it is tried again. Both servers take the same `PISTON_TOKEN`.

When the app runs on the same computer as Piston, `PISTON_FALLBACK_URL=http://localhost:2000/api/v2` is enough. Railway can't reach `localhost` on your computer, though, so for a short stretch such as a demo during a VPS outage, give your computer's Piston a public address with an ngrok tunnel. A free ngrok account comes with one fixed address, so the address in Railway stays the same when the tunnel restarts:

1. Start Piston as in [Running learners' code](#running-learners-code-piston).
2. Put the token check in front of it: run Caddy in Docker with [`piston/Caddyfile`](piston/Caddyfile) and the token from Railway's `PISTON_TOKEN`. Run it from the project folder; from anywhere else Docker can't find the file and mounts an empty folder in its place. The file stays out of the project root because Railpack would take a root `Caddyfile` as the site's own web server config.

   ```bash
   docker run -d --name piston_gate -p 127.0.0.1:8080:8080 --add-host=host.docker.internal:host-gateway -e PISTON_TOKEN=<token> -v "$PWD/piston/Caddyfile:/etc/caddy/Caddyfile" caddy:2
   ```

3. [Install ngrok](https://ngrok.com/download) (on Windows, `winget install ngrok -s msstore`) and sign up for a free account. Its dashboard shows your authtoken, a secret to keep out of the repo, and under **Domains** the account's address, like `https://your-name.ngrok-free.dev`. Connect the account once, then open the tunnel to the token check:

   ```bash
   ngrok config add-authtoken <authtoken>
   ngrok http 8080 --url https://your-name.ngrok-free.dev
   ```

4. Check it as in step 4 of [Running Piston on a VPS](#running-piston-on-a-vps), then set `PISTON_FALLBACK_URL=https://your-name.ngrok-free.dev/api/v2` in the Railway service's **Variables**. On a free account ngrok shows browsers a warning page instead, but not the site's requests, so opening the address in a browser doesn't tell you whether it works.

The fallback only works while the computer is awake and `ngrok` runs. When you no longer need it, stop the tunnel and `docker stop piston_gate`.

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
