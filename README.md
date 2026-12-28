# IndoJourney

A travel landing page about Indonesia, with a small PHP and MySQL account system.

[Open the home page](https://yousef3la2.github.io/IndoJourney/). GitHub Pages cannot run PHP, so accounts work only when you run the project yourself.

![Home page](docs/home.jpg)

## What it does

- Animated loading screen and a responsive landing page.
- Sign up, sign in and sign out.
- An account page where you can change your name, email and age.

There is no real booking yet: "Book a trip" leads to the account page.

## Run it locally

You need PHP 8.2 or newer with `mysqli`, and MySQL or MariaDB. XAMPP 8.2 includes both.

1. Copy the project to `htdocs/IndoJourney`.
2. Create a database named `IndoJourney` and import `sql/tutorial.sql`.
3. Open `http://localhost/IndoJourney/`.

The app connects to `localhost:3307` as `root` with no password. To use another server, set `DB_HOST` (for example `localhost:3306`), `DB_USER`, `DB_PASSWORD` and `DB_NAME`.

## Security

- Passwords are stored with `password_hash`.
- Every query uses parameters, and user text is escaped before it is shown.
- The session id changes at sign-in, and its cookie is `HttpOnly` and `SameSite=Lax`.

## Built with

HTML, CSS, JavaScript, PHP and MySQL.
