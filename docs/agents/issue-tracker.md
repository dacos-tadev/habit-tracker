# Issue tracker: Local Markdown

The spec and the tickets for this repo live as markdown files in the repo. Never create GitHub issues.

## Conventions

- The MVP spec is `docs/SPEC.md`
- Tickets are one file each at `.scratch/mvp/issues/<NN>-<slug>.md`, numbered from `01`, never a single combined tickets file
- `docs/SPRINTS.md` says which sprint each ticket belongs to
- State is recorded as a `**Status:**` line near the top of each ticket: `ready-for-agent` when it can be built, `resolved` when it is done
- A `**Blocked by:**` line lists the tickets that must be `resolved` first
- Comments and conversation history append to the bottom of the file under a `## Comments` heading
- Work after the MVP gets its own directory: `.scratch/<feature-slug>/`

## When a skill says "publish to the issue tracker"

Write the MVP spec to `docs/SPEC.md`, and each ticket to a new file under `.scratch/mvp/issues/`.

## When a skill says "fetch the relevant ticket"

Read the file at the referenced path. The user will normally pass the path or the ticket number directly.
