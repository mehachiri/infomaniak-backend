# AI Usage

## 1. Tools used

I used Claude Opus 5.5 (Anthropic, via claude.ai) to generate the code for objectives 1–12 and bonuses 13–17. I also asked Claude to walk me through the code, run the tests and send requests to the API I had running locally.

## 2. Objectives impacted

I started by tracing a movie request from the route to the JSON response. That helped me understand where to look when a request failed or two endpoints returned different results. The table below covers my review and the changes made with Claude’s help.

| Objective                           | How I used Claude                                                                                                   | What changed after review                                                                                  |
| ----------------------------------- | ------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------- |
| 1. Bob the Schema Builder           | Generated the movie column definitions.                                                                             | The schema stayed the same. We added an integer cast for `year` on the `Movie` model.                      |
| 2. All your movies are belong to us | Generated the import command, the two movie sources and the factory.                                                | I kept the shared `MovieSource` interface after tracing how the command switches between sources.          |
| 3. REST in peace                    | Generated the movie routes, controller and resources.                                                               | We removed an old provider configuration that registered the routes twice.                                 |
| 4. Stuck in the middle              | Generated `StuckInTheMiddleware`.                                                                                   | I reviewed where the middleware runs in the request flow and kept its implementation.                      |
| 5. Put your thumbs up               | Generated the Eloquent relationships.                                                                               | I kept `hasMany` on the movie and `belongsTo` on the review.                                               |
| 6. Sort this out                    | Generated the sorting logic.                                                                                        | I reviewed the sorting results and kept the list of allowed columns.                                       |
| 7. Validate my movie                | Generated the Form Requests.                                                                                        | I kept the validation rules after reviewing the `422` responses for invalid input.                         |
| 8. Why are you so hardcoded         | Generated `config/movies.php` and the rate limiter.                                                                 | I reviewed how the limiter reads its settings and kept the configuration.                                  |
| 9. Put the review to REST           | Generated `ReviewController` and `config/reviews.php`.                                                              | I reviewed how the controller handles reviews and kept the implementation.                                 |
| 10. Clean code                      | Proposed the split between services, Form Requests, resources and DTOs.                                             | We removed unused Laravel 8 providers and middleware during cleanup.                                       |
| 11. Caching                         | Generated `MovieCache` and `MovieObserver`.                                                                         | I kept the versioned keys after working through what happens when a movie changes.                         |
| 12. Queue                           | Generated the import job, DTO, job settings and Redis configuration.                                                | I kept one job per movie so a failed import can be retried individually.                                   |
| 13–17. Bonuses                      | Generated Sanctum authentication, the bookmarks feature flag, the MCP server, the health endpoint and JSON logging. | We added the missing Sanctum and MCP dependencies and fixed the response for unauthenticated API requests. |

## 3. Critical review

### Why did the type of `year` change between requests?

The value was the same, but its type changed. When I reviewed the response to a form-encoded request to create a movie, I saw `"year": "2021"`. Listing the movies returned `"year": 2021`. The tests had missed that difference.

The database column was already an integer. The problem was that the newly created model could still hold the string from the form. We added an `integer` cast for `year` on the `Movie` model so both endpoints would return a number.

What I took away from this was that checking the database type only answers part of the question. I also need to check the JSON a client receives, especially when two endpoints return the same data.

### Why did a missing token cause a 500 error?

A guest request to `POST /api/movies` without an `Accept: application/json` header returned `500`. Laravel tried to redirect the guest to a login page, but the API had no route named `login`.

In `bootstrap/app.php`, we disabled the guest redirect with `redirectGuestsTo(fn () => null)` and configured Laravel to render errors as JSON for `api/*`. The request then returned `401`. This showed me why it is worth repeating a request without the headers I normally send.

### How I checked the results

I reviewed Claude’s test runs and the responses from live requests for listing, searching, sorting, registration, login and logout. One run had 20 failures, including six mandatory movie tests. The code used Sanctum and MCP, but both packages were missing from `composer.json`. We added them with `composer require laravel/sanctum laravel/mcp`.

I also checked `docs/account-management.md` with Claude because the mandatory movie tests had been updated to authenticate requests. The instructions allowed that change as long as the original assertions were preserved.

The final run reported **82 passing tests** (62 mandatory and 20 bonus).

## 4. What I did without AI

I installed Docker, started the application locally with Laravel Sail, set up the Git repository and pushed the project to GitHub.
