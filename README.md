# NetFleet API

**NetFleet** ("the world's ugliest movie DB") is a small **Symfony 6.2 micro-API** for storing movies and TV series, with a minimal HTML page listing them.
It is a short learning project built in February 2023 to practise Symfony, Doctrine ORM, migrations and fixtures.

## Features

- `Movie` entity (name, synopsis, type, creation date) persisted with Doctrine ORM in MySQL.
- JSON endpoints to create, list and fetch shows.
- Home page (Twig) displaying every show as a card with a placeholder image.
- Doctrine migration for the schema and a fixture that loads 20 sample shows (alternating `movie` / `series`).

## API

| Method | Path         | Description |
| ------ | ------------ | ----------- |
| GET    | `/`          | HTML page listing all shows |
| GET    | `/get-all`   | All shows as JSON |
| GET    | `/get/{id}`  | One show as JSON (`404` if it does not exist) |
| POST   | `/create`    | Create a show from a JSON body; returns the created show (`201`) |

`POST /create` body:

```json
{
  "name": "Inception",
  "type": "movie",
  "synopsis": "A thief who steals corporate secrets through dream-sharing technology..."
}
```

- `name` – required, non-empty string
- `type` – required, `movie` or `series`
- `synopsis` – optional string (max 255 characters in the database)

Invalid input returns `400` with `{"error": "..."}`.

Example:

```bash
curl -X POST http://127.0.0.1:8000/create \
  -H "Content-Type: application/json" \
  -d '{"name": "Dark", "type": "series", "synopsis": "Time travel in a small German town."}'
```

## Tech stack

- PHP 8.1+, Symfony 6.2 (webapp skeleton)
- Doctrine ORM 2.14, Doctrine Migrations, DoctrineFixturesBundle
- Twig
- MySQL

## Project structure

```
src/
  Controller/HomeController.php   Routes listed above
  Entity/Movie.php                Movie entity
  Repository/MovieRepository.php  save() / remove() helpers
  DataFixtures/MovieFixtures.php  20 sample shows
migrations/                       Schema migration (movie + messenger_messages tables)
templates/home/index.html.twig    Home page
```

## Environment variables

Defaults live in the committed `.env` (Symfony convention). Put your own values in an untracked `.env.local`:

| Variable                  | Default in `.env` | Description |
| ------------------------- | ----------------- | ----------- |
| `APP_ENV`                 | `dev`             | Symfony environment |
| `APP_SECRET`              | dev value         | Framework secret – generate a new one for any real deployment |
| `DATABASE_URL`            | `mysql://root:root@127.0.0.1:3306/netfleet_api` | MySQL connection string |
| `MESSENGER_TRANSPORT_DSN` | `doctrine://default?auto_setup=0` | Messenger transport (unused by the app code) |

Example `.env.local`:

```dotenv
DATABASE_URL="mysql://user:password@127.0.0.1:3306/netfleet_api?serverVersion=8.0"
```

## Installation

Requirements: PHP 8.1+, [Composer](https://getcomposer.org/), MySQL, and optionally the [Symfony CLI](https://symfony.com/download).

```bash
git clone https://github.com/YounesBessa/netfleet_api.git
cd netfleet_api
composer install

# configure DATABASE_URL in .env.local, then:
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load   # optional sample data

symfony server:start                     # or: php -S 127.0.0.1:8000 -t public
```

Then open http://127.0.0.1:8000.

## Limitations

- No authentication: anyone can create shows. There are no update/delete endpoints.
- No automated tests.
- Images on the home page are random placeholders from picsum.photos.
- Built on Symfony 6.2, which is no longer maintained.
