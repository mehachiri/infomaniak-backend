# Feature Flag

Modern applications often roll out new functionality gradually or toggle it on demand.
Implement a feature of your choice behind a feature flag so it can be enabled or disabled without touching the code.

--------------------------------------------------------------------------------

## How it works

A feature flag (sometimes called a feature toggle) is a configuration value that decides whether a feature is active or not at runtime. If the flag is disabled, the application behaves as if the feature does not exist.

## Your task

1. Choose a feature you would like to add to the movie application.
2. Control whether it is available through a configuration entry and an environment variable.
3. Document the flag and the feature in your pull request description.

Your are free to use any open-source technology for feature flag management.

## Feature ideas (not exhaustive)

| Feature | Description |
|---|---|
| **Favourites / Bookmarks** | Users can save movies to a personal list and retrieve them later. |
| **Tags or Genres** | Movies can be tagged with categories; the API can filter by tag. |
| **Star Ratings** | Reviews include a 1-to-5 star rating instead of just a text body. |
| **Soft Deletes** | Movies are soft-deleted and can be restored via a dedicated endpoint. |
| **Bulk Import CSV** | A new endpoint accepts a CSV file and creates multiple movies in one call. |

> 💡 Feel free to propose your own idea. If in doubt, pick the one that demonstrates the most skills you want to showcase.

## Configuration

Create or reuse a configuration file that exposes the flag.
For example, a `features.php` config file with a key `bookmarks` that reads from the `FEATURE_BOOKMARKS` environment variable and falls back to `false`.

When the flag is `false`, the endpoints, routes, or UI related to the feature should return a `404` or be completely absent.

## What we will look for during the review

- Clean separation between the feature code and the toggle logic
- The application does not break when the flag is off
- You demonstrate why you chose this specific feature and how the flag helps in a real-world scenario
