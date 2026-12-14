# My movie queue

In the previous objective, you implemented an artisan command that fetches movies
from a third-party API and inserts them directly into the database.
While this works for small imports, we now want to support **asynchronous
processing** using a queue system to be more resilient.

--------------------------------------------------------------------------------

## Fetching the movies asynchronously

Create a new artisan command named `movies:fetch:async` that fetches movies
from the external API and **dispatches a job for each movie** instead of inserting
them synchronously.

You should reuse the logic from `movies:fetch` (including the strategy pattern to
support both sources) to avoid duplicating the fetching logic.

## Importing a single movie via a Job

Create a [`App\Jobs\ImportMovieJob`](../app/Jobs/ImportMovieJob.php) that receives
a **single** movie and inserts it into the database using Eloquent.

Your Job should accept a dedicated DTO and not a plain array. Create a
[`App\DTOs\MovieImportDTO`](../app/DTOs/MovieImportDTO.php) that encapsulates the
movie data from the external API. This promotes a clean contract between the
command and the Job.

## Handling failures and retries

Movies APIs can be flaky. Your `ImportMovieJob` should be resilient to temporary
failures and support automatic retries with exponential backoff.

Configure the job with the following retry behavior:

- **Maximum attempts**: `3`
- **Backoff strategy**: `[10, 30]` seconds between attempts

The values should be loaded from a dedicated configuration file `jobs.php` with
keys `tries` and `backoff`, falling back to `3` and `[10, 30]` when not defined.

This follows the same practice as the [`Why are you so hardcoded ?` objective](why-are-you-so-hardcoded.md).

## Queue service in Docker Compose

You must add a new service in [`docker-compose.yml`](../docker-compose.yml) to
host the queue broker your application will connect to.

> 💡 Feel free to choose any queue system you are comfortable with (Redis,
> RabbitMQ, etc.).

## Validating your implementation

You can validate your implementation by running the test group `queue`.

```
🟢 sail test --group=queue
```
