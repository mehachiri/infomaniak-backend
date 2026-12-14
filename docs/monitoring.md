# Monitoring & Observability

Production applications fail silently. We want to know when something goes wrong before our users do.
Your task is to add basic monitoring and observability to the movie API.

--------------------------------------------------------------------------------

## Application monitoring

Set up **error and performance tracking** for the Laravel application.
You can choose any of the following approaches (or combine them):

- **Sentry** — integrate the Laravel SDK to capture exceptions and performance spans
- **Laravel Telescope** — install and configure the debug assistant for local inspection
- **Structured logging** — ensure all logs are output in JSON format with context (request ID, user ID, endpoint, duration)

> 💡 You do not need to use all of the above. Pick the one(s) that make the most sense for a junior profile and justify your choice.

## Queue monitoring

If you completed the [My movie queue](my-movie-queue.md) objective and are using Redis as your queue driver, consider installing **Laravel Horizon**.

Horizon provides a real-time dashboard to monitor your queue workers, job throughput, failed jobs, and wait times.

You should:
- Install the `laravel/horizon` package
- Publish its assets and configuration
- Add the Horizon dashboard route behind a simple auth check (a basic middleware or gate is enough)
- Ensure the `horizon` service is registered in your `docker-compose.yml` if you run it as a separate container

> 💡 Horizon is the natural next step after setting up queues. It shows you understand the full lifecycle of background jobs.

## Metrics & dashboards

For a more advanced monitoring setup, expose application metrics and visualise them in a dashboard.

You can choose any combination of the following:

- **Prometheus** — expose a `/metrics` endpoint (using a package like `prometheus/client_php`) that tracks request count, response time, and error rate
- **Grafana** — run a Grafana container in `docker-compose.yml` and point it at Prometheus as a data source
- **Laravel Telescope** — keep it as a lightweight alternative if you prefer simplicity

If you set up Grafana (or any dashboard tool), **include screenshots of your graphs in the pull request description**. We want to see at least:
- Number of requests per endpoint over time
- Error rate (4xx / 5xx) over time
- Queue throughput or job wait time (if Horizon or Prometheus is used)

> 💡 This is a bonus objective. Do not spend too much time on it if it prevents you from completing the core objectives. However, a working Grafana setup with pretty graphs will definitely impress the reviewers.

## Infrastructure monitoring

Create a `GET /health` endpoint that reports the status of the critical services your application depends on.

### Required checks

- **Database** — can the application execute a simple query ?
- **Queue broker** — if you configured a queue in the [My movie queue](my-movie-queue.md) objective, is the connection alive ?
- **Cache / External API** — is the external movies API reachable (or your cache layer, if configured) ?

The endpoint should return `200 OK` when everything is healthy and `503 Service Unavailable` when one or more dependencies are down.
You may include a JSON body that details the status of each service.

## Docker healthcheck

Update `docker-compose.yml` to add a `healthcheck` block on the Laravel application container.
The healthcheck can call your new `/health` endpoint or simply verify that PHP-FPM / Apache is responding.

## What we will look for during the review

- You understand the difference between application and infrastructure monitoring
- The `/health` endpoint is actually useful (not a dummy `return response()->json(['status' => 'ok'])` that always passes)
- You can explain your choices and how you would extend the monitoring in a real production environment
