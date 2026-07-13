# AGENTS.md

## Purpose
This repository must follow strict production-ready engineering standards.
When making any change, prioritize maintainability, readability, accessibility, safety, and consistency with the existing architecture.

## Core rules
- Do not introduce breaking changes unless explicitly asked.
- Do not rewrite large unrelated areas of code.
- Do not add dependencies unless necessary and justified.
- Do not create duplicate utilities, components, or patterns when an existing one can be reused.
- Prefer small, focused diffs.
- Follow existing architecture unless explicitly asked to improve or refactor it.

## Code quality standard
- Write code suitable for a senior-level production codebase.
- Favor clarity over cleverness.
- Use descriptive naming.
- Keep functions small and single-purpose.
- Avoid deep nesting; prefer guard clauses.
- Remove dead code and obvious duplication when touching related files.
- Keep public APIs stable unless explicitly changing them.
- Do not introduce placeholder logic in production code unless clearly marked and justified.

## Architecture rules
- Follow the existing project structure and naming conventions.
- Reuse shared helpers, components, constants, and types before creating new ones.
- Keep business logic out of UI templates/components where possible.
- Separate concerns clearly:
  - UI/presentation
  - state/data handling
  - business rules
  - utilities/helpers
- No premature abstractions.
- No broad refactors unless requested.

## Indentation & formatting rules
- Use **2 spaces** for indentation.
- Do not use tabs.
- Never mix tabs and spaces.
- Indentation must be consistent across the entire file.

### Blocks
- Always indent inside:
  - functions
  - conditionals
  - loops
  - objects and arrays
  - HTML/template nesting
- Closing braces must align with the opening statement.

### Line length
- Prefer a maximum line length of 100–120 characters.
- Break long expressions into multiple lines when needed.

### Nested structures
- Avoid deep nesting greater than 3 levels when possible.
- Use early returns and guard clauses to reduce indentation depth.

### Arrays and objects
- Use multi-line formatting when:
  - there are more than 2–3 properties/items
  - or the line would exceed the project line-length preference
- Use trailing commas in multi-line arrays/objects where valid.

Example:
```js
const config = {
  api_url: BASE_URL,
  timeout: 5000,
  retries: 3,
};