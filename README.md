# Job Application Exercise - Junior Profile

This repository contains the boilerplate for an application specifically
designed to test your abilities as a **junior** web developer. This README
contains instructions to get you started and details what you are expected
to do.

You should keep an eye out for the following icons:

- 💡 designates a **hint** that may provide additional help.
- 🟢 designates a **test** command that can be run to validate your implementation.

## 🚨 Disclaimer Against AI Usage in this Technical Test

**Usage of AI tools is permitted under the following conditions:**
We recognise that AI assistants are part of a modern developer's toolkit. You may use them during this exercise **as long as your usage is transparent and your reasoning is your own**.

**What we expect:**
- You must be able to **explain every line of code** you submit in the interview
- AI-generated code should be **reviewed, understood, and adapted** to the context of this exercise
- Do not submit code you do not understand

> 💡 Tip: using AI to learn is fine. Copy-pasting without understanding is not.

## General guideline

- Use a specific branch to submit your solution, when you have finished this exercise we expect a pull request to the
  main branch
- When commiting to this repository, you should follow
  the [conventional commit specification](https://www.conventionalcommits.org/)
- ⚠️ All existing tests should pass

## Context

One of your colleagues has started to write an API for managing movies; alas,
he's fallen ill and could not complete the job. Your boss has asked you to take
over. On the plus side, much of the boilerplate code has already been done, so
you'll only have to fill in the missing parts.

## Prerequisites

[Laravel Sail] is used to provide a basic development environment. You'll have
to install [Docker Desktop] on your machine since it depends on it.

## Getting started

The following steps will ensure that everything is ready for you to start the
exercise. Open up your favorite terminal emulator and follow along.

1. Clone this repository

2. Change into the project's directory
    ```
    cd /path/to/repository
    ```

3. Add the `sail` alias to your shell
    ```shell
    # if you use bash
    echo "alias sail='bash vendor/bin/sail'" >> ~/.bashrc && source ~/.bashrc

    # if you use zsh
    echo "alias sail='bash vendor/bin/sail'" >> ~/.zshrc && source ~/.zshrc
    ```

4. Run the bootstrapping script
    ```shell
    bash bootstrap.sh
    ```

5. Ensure that the application is running. This command should print *pong*
    ```
    curl http://localhost/ping
    ```

## Objectives

This section lists the objectives of this exercise. You are expected to complete
them in the order they are displayed.

> 💡 Do not hesitate to run the test commands while implementing these objectives, as
> it will help you to make sure that everything is working as intended. If a test
> is failing, but you are convinced that your implementation is correct, don't
> worry about it; the code will still be reviewed and tested manually.

1. [Bob the Schema Builder](docs/bob-the-schema-builder.md)
2. [All your movies are belong to us](docs/all-your-movies-are-belong-to-us.md)
3. [REST in peace](docs/rest-in-peace.md)
4. [Stuck in the Middle with You](docs/stuck-in-the-middle-with-you.md)
5. [Put your thumbs up](docs/put-your-thumbs-up.md)
6. [Sort this out](docs/sort-this-out.md)
7. [Validate my movie](docs/validate-my-movie.md)
8. [Why are you so hardcoded ?](docs/why-are-you-so-hardcoded.md)
9. [Put the review to REST](docs/put-the-review-to-rest.md)
10. [Readability & clean code principles](docs/readability-and-clean-code-principles.md)
11. [Performance by caching movies](docs/caching-movies.md)
12. [My movie queue](docs/my-movie-queue.md)

> All tests should pass, a failing or modified test will result in a refusal

### Bonus

These objectives are not required but will be highly valued during the review.
They demonstrate initiative, production awareness, and modern development practices.

13. [Account Management](docs/account-management.md)
14. [Feature Flag](docs/feature-flag.md)
15. [MCP Server](docs/mcp-server.md)
16. [Monitoring & Observability](docs/monitoring.md)
17. [AI Usage Documentation](docs/ai-usage.md)

[Laravel Sail]: https://laravel.com/docs/13.x/sail

[Docker Desktop]: https://docs.docker.com/docker-for-mac/install/

## Time Tracking with Wakatime

You can use [Wakatime](https://wakatime.com/) to share how you spent your time working on the exercise.

Please note that this is purely for informational purposes, and we won't award any extra points based on your time.
It's a tool to help you track your progress and give us more insights.
