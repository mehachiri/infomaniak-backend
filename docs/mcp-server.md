# MCP Server

The Model Context Protocol (MCP) is a standardised way for AI assistants to connect to external services and tools.
We want your movie API to be interactive through an MCP server so that AI agents can query movies, fetch details, and even create reviews without writing raw HTTP requests.

--------------------------------------------------------------------------------

## What is MCP ?

MCP lets an AI client (Claude Desktop, Cursor, WindSurf, etc.) discover and invoke capabilities exposed by a server.
Instead of hardcoding API endpoints in a prompt, the assistant reads the server's manifest and calls structured tools.

## Your task

Install or create an MCP server for your Laravel application and expose at least **three operations** through it.

### Required operations

1. **List movies** — return a paginated list of movies
2. **Get movie details** — return the full information of a single movie
3. **Create a review** — add a review to a given movie

> 💡 You may expose additional operations if you want (update, delete, search, etc.).

## Transport & protocol

Common MCP transports are **stdio** (for command-line clients) and **SSE** (for remote connections).
Pick whatever is easiest to set up in your environment.

## Documentation

Create a file named `MCP_SETUP.md` at the root of the repository containing:
- How to start the MCP server
- The transport URL or command to use
- A sample configuration block for Claude Desktop (or Cursor) so that the reviewer can test it quickly

## Discussion points for the interview

Be prepared to explain:
- What MCP is and why it is useful
- How you structured the tools exposed by your server
- Security considerations (who can call the MCP server, how you authenticate or rate-limit it)
