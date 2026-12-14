# All your movies are belong to us

While it will be possible to add movies manually to our application later on, we
want to populate the database with some initial data.

Luckily, we have found a third-party API from which we can retrieve a list of
movies. Your task is to update the existing [`FetchMovies`][fetch-movies-command]
artisan command so that it fetches the movies from the third-party API and
inserts them into the database using Eloquent.

## Fetching the movies

The movies are exposed by the third-party api at the following endpoint.

```
http://movies-api:3000/api/movies
```

> 💡 The endpoint is defined by the `EXTERNAL_MOVIES_API` environment
> variable in your `.env` file. The `movies-api` hostname is resolvable from
> within the Sail network. If you want to reach the fake API from your host
> machine (e.g. with `curl` or a browser), use `http://localhost:3000/api/movies`.

Although not strictly required, you should use the `Http` Facade to fetch the
data from the endpoint because the test suite uses it to validate your
implementation.

## Fetching movies from TMDB

Our custom third party API seems a little bit limited..

There is a more enriched movies API called [TMDB](https://developer.themoviedb.org/reference/intro/getting-started) that
we can use here.

Using the [Strategy Design Pattern](https://refactoring.guru/design-patterns/strategy), implement a new strategy to fetch
movies from TMDB.

> Max 100 movies should be fetched from TMDB

When using the command `movies:fetch` we should be able to specify the source using an argument.

## Inserting the movies in the database

> ⚠️ The `Movie` model needs to be created in `app/Models/Movie.php`

Loop over all the movies that you previously fetched and insert them in the
database using Eloquent.

## Validating your implementation

You can validate your implementation by running the following command.

```
🟢 sail composer test:populate
```

[fetch-movies-command]: ../app/Console/Commands/FetchMovies.php
