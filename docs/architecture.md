# Math IA architecture

Quasar + Vue + Pinia + Capacitor communicate over HTTPS JSON with a Laravel 12 API. Laravel connects to MySQL and the Gemini API.

## Responsibilities
- Laravel owns authentication, authorization, progress, XP, lives, exercise answers, conversation history and rate limiting.
- MySQL is the source of truth. The database is a fresh installation; no Supabase records are imported.
- Gemini credentials exist only in Laravel environment variables.
- Deterministic arithmetic generation and answer evaluation stay in Laravel. Gemini is reserved for tutoring and contextual/book-based exercise content.
- The mobile app keeps its current UI and consumes the API through a small HTTP service and Pinia auth store.

## Security rules
- Sanctum bearer tokens; hashed passwords; authenticated ownership checks.
- Never trust client-supplied points, user IDs, correct flags or expected answers.
- Validate and rate-limit chat and exercise generation.
- Do not expose stack traces or provider credentials in API responses.
- Configure CORS with explicit production and development origins.
- Keep secrets, Android signing files and credentials out of Git.

## Delivery
Implementation is staged on feature branches. `main` is not updated until the backend and app build, tests and API integration checks pass.
