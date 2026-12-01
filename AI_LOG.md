# AI Usage Log

> Complete this log honestly as you use AI during development. Do not claim that an AI suggestion was wrong unless you actually observed and tested that failure. Replace the example placeholders below with your real prompts, observations, screenshots/outputs and fixes.

## Interaction 1 — Requirements breakdown
- **Prompt:** “Convert the Customer Loyalty Rewards System assignment into customer, admin, fraud-prevention and documentation requirements.”
- **Used for:** Feature checklist and milestone planning.
- **Verification:** Compare each item with the assignment brief.

## Interaction 2 — Database design
- **Prompt:** “Design a MySQL schema for users, products, one-time product codes, point ledger, rewards, redemptions and fraud logs.”
- **Used for:** Initial schema design.
- **Verification:** Import schema and inspect foreign keys and unique constraints in phpMyAdmin.

## Interaction 3 — Secure code generation
- **Prompt:** “Show a PHP approach to generating unpredictable one-time codes and storing only a SHA-256 hash.”
- **Used for:** Product-code batch generation.
- **Verification:** Confirm repeated generation does not create duplicate hashes and plaintext is not stored.

## Interaction 4 — Duplicate redemption review
- **Prompt:** “Review this PHP redemption flow for code reuse and simultaneous requests.”
- **Used for:** Transaction and row-locking design.
- **Verification:** Try redeeming the same code twice and check that points are added only once.

## Interaction 5 — Customer UI
- **Prompt:** “Create a responsive customer wallet dashboard with points history and rewards.”
- **Used for:** UI structure and styling.
- **Verification:** Test at desktop and mobile widths.

## Interaction 6 — Admin dashboard
- **Prompt:** “Create an owner dashboard to manage products, code batches, rewards, customers and fraud attempts.”
- **Used for:** Admin page structure.
- **Verification:** Sign in as customer and confirm admin URLs are denied.

## Required AI error case 1 — SQL quoting bug observed during local testing
- **AI output that was wrong:** The generated `admin/products.php` query used `c.status=\\"redeemed\\"` inside the SQL expression.
- **How I noticed:** When opening the admin Products & code batches page in MariaDB, PHP displayed SQLSTATE[42000], syntax error 1064 near the escaped `redeemed` value.
- **How I fixed it:** Rewrote the query as a PHP double-quoted SQL string and used the SQL expression `SUM(c.status = 'redeemed')`, with `COALESCE(..., 0)` for empty product batches.
- **Evidence:** User-provided fatal error message and corrected `admin/products.php`. Re-run this page on the local XAMPP database to confirm the fix in the user's environment.

## Required AI error case 2 — Complete after another real test failure
- **AI output that was wrong:** [Paste the exact AI suggestion/code that failed during your own testing. Do not invent an error.]
- **How I noticed:** [Record the actual test, error message or unexpected result.]
- **How I fixed it:** [Record the code/configuration change and re-test result.]
- **Evidence:** [Screenshot, commit hash or test case.]

## Reflection
Explain which AI suggestions you accepted, changed or rejected and why. Add further interactions until the log contains 5–10 meaningful interactions and at least two genuine, tested AI-error cases.
