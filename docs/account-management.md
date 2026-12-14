# Account Management

To better reflect production APIs, we want to add user authentication.
Your task is to implement a simple authentication system that protects sensitive operations while keeping the public endpoints accessible.

--------------------------------------------------------------------------------

## Authentication

Implement registration and login API endpoints.

### Required endpoints

- `POST /api/register` — create a new user account (email/password)
- `POST /api/login` — authenticate and receive an access token
- `POST /api/logout` — revoke the current access token

> 💡 You do not need to implement email verification or password resets.

## Protected routes

Once authentication is in place, the following movie operations should require a valid bearer token:

- `POST /api/movies`
- `PATCH /api/movies/{movie}`
- `DELETE /api/movies/{movie}`

Guest users (unauthenticated requests) should **still** be able to:

- `GET /api/movies`
- `GET /api/movies/{movie}`
- `GET /api/movies/{movie}/reviews`
- `GET /api/reviews/{review}`

> 💡 **About existing tests:** the "modified test = refusal" rule protects the
> mandatory tests' assertions. Implementing this objective requires the movie
> creation, update and deletion endpoints to reject unauthenticated requests,
> so the corresponding feature tests will need to authenticate first (e.g.
> with `actingAs` or a bearer token). Extending these tests with authentication
> is expected and allowed for this objective — as long as you don't weaken any
> existing assertion.
