# AI Usage Documentation

As stated in the README disclaimer, we require transparency regarding the usage of AI tools during this technical test.
This is not a trick question — honesty and the ability to reflect critically on AI-generated content are valued skills.

--------------------------------------------------------------------------------

## Your task

Create a file named `AI_USAGE.md` at the root of the repository before submitting your pull request.

## Required sections

### 1. Tools used

List every AI assistant, IDE plugin, or automated tool you used during the exercise:

- ChatGPT, Claude, GitHub Copilot, Cursor Composer, Codeium, etc.
- Include the model version if you know it (e.g. GPT-4, Claude 3.5 Sonnet)

### 2. Objectives impacted

For each tool, describe which objectives it helped you with:

| Objective | How the tool was used | What you changed after reviewing the output |
|---|---|---|
| Bob the Schema Builder | Asked ChatGPT for the correct Laravel column types | Changed `integer` to `smallInteger` after reading the docs |
| REST in peace | Used Copilot to scaffold the controller methods | Renamed variables and added explicit return types |

### 3. Critical review

Pick at least one piece of AI-generated code and explain:
- Why the initial suggestion was not perfect
- What you modified to make it fit the exercise requirements
- What you learned from the correction process

### 4. What you did without AI

Briefly mention the parts of the exercise you completed entirely on your own.
This helps us understand your baseline skill level.

## Why we ask for this

- We want to know **how you think**, not just what code you produce
- An AI can write syntax; only a developer can decide whether that syntax is correct, safe, and maintainable
- Being able to audit and improve generated code is a core competency in modern software engineering

> 💡 If you did not use any AI tools at all, write "No AI tools were used during this exercise" and move on. There is no penalty.
