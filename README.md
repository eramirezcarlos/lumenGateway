# Lumen Gateway

A small API gateway in PHP 8.1 and Lumen 10. It gives clients one entry point and passes their
requests to two separate services, one for authors and one for books.

This is a practice project. It started from an online course on microservices with Lumen.

## How it works

1. A route in `routes/web.php` receives the request, and `RequireApiKey` checks the gateway key.
2. `AuthorController` or `BookController` hands the request to `AuthorService` or `BookService`.
3. The service class calls the real service over HTTP, using the `ConsumesExternalService` trait.

Before it creates a book, the gateway asks the author service whether the author exists.

| Routes | Passed to |
| --- | --- |
| `GET, POST /authors` and `GET, PUT, PATCH, DELETE /authors/{author}` | author service |
| `GET, POST /books` and `GET, PUT, PATCH, DELETE /books/{book}` | book service |

`GET /` needs no key and only names the service.

## Setup

```sh
composer install
cp .env.example .env
php -S localhost:8000 -t public
```

Set these in `.env`:

- `GATEWAY_API_KEY`: a long random value, for example from `openssl rand -hex 32`. If it is empty, the
  gateway refuses every author and book request.
- `AUTHORS_SERVICE_BASE_URL` and `BOOKS_SERVICE_BASE_URL`: where the two services run. They are not
  part of this repository.

Send the key with each request:

```sh
curl -H "Authorization: Bearer <your key>" http://localhost:8000/authors
```

## Tests

```sh
vendor/bin/phpunit
```

The tests don't need the author or book service to be running.
