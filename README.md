# ⚽ Football Zone

A football games website built on an **English Premier League database**.
University project for **CS283 Web Programming** and **CS215 Database Systems**.

## Features

- **Login / Register**: user accounts with a favorite team.
- **Higher or Lower**: guess which player has more goals, assists or a higher price.
- **Guess the Player**: find the player from hints.
- **Build Your Squad**: pick players and build a team.
- **Make Your Card**: design your own player card.
- **1v1 Cards**: choose a lineup and face another player.
- **Admin Panel**: add, edit and delete data in all database tables (admins only).

## Built With

- HTML, CSS, JavaScript, jQuery
- PHP (PDO)
- MySQL

## How to Run

1. Install **WAMP** (or XAMPP).
2. Copy the `Football_Project` folder into `www` (or `htdocs`).
3. Open **phpMyAdmin** and import `Football_Project/database/epl_db.sql`.
4. Open `http://localhost/Football_Project/home.php` in your browser.

> Database settings are in `config/db.php` (default: user `root`, no password).

## Database Status

The database is **not complete yet**. It has sample data only, enough to run and test the site.

**What still needs to be done:**
- Add more players (it has 60 players only).
- Add a current manager for every team (only 3 teams have one now).
- Add more trophies, awards and full history data.
- Keep the data updated with new seasons.

## Team

- Amr Abdelkarim Kamal
- Omar Yasser Mohamed
- Abdullah Ibrahim Mahmoud Alsawy
- Martinous Maged
- Kareem Ezz
