# API Contract v1

Base URL: `/api/v1`. All responses use JSON. Authenticated routes require `Authorization: Bearer <token>` (Laravel Sanctum).

## Authentication
- `POST /auth/register`: `name,email,password,password_confirmation`
- `POST /auth/login`: `email,password`
- `POST /auth/logout`: revoke current token
- `GET /me`: current user profile
- `PATCH /me`: update name and profile fields (email changes require verification)

Auth responses return `data.user` and `data.token`. Passwords are never returned.

## Learning and progress
- `GET /dashboard`: XP, streak, level, completed exercises and current lives.
- `GET /progress`: progress grouped by practice and level.
- `GET /progress/{practice}`: progress for a practice.
- `POST /exercises`: create a server-owned exercise session. Body: `practice,difficulty,book_id?`.
- `POST /exercises/{exercise}/answer`: body `answer`; server evaluates it and returns `correct,expected_answer,points_awarded,progress,lives_remaining`.

The client must never submit trusted points, a correctness flag, or a user ID. Exercise IDs are bound to the authenticated user and expire. The server calculates all scores and life deductions. Repeated submissions are idempotently rejected.

## MathBot
- `POST /chat/conversations`: create a conversation.
- `GET /chat/conversations`: list the authenticated user's conversations.
- `GET /chat/conversations/{conversation}/messages`: paginated message history.
- `POST /chat/conversations/{conversation}/messages`: body `message`; response includes the persisted user and assistant messages.

Conversation ownership is enforced server-side. Gemini is called only by Laravel; the mobile app never receives the Gemini API key.

## Common response envelope
Success: `{ "data": ... }`
Validation: HTTP 422 with Laravel's `message` and `errors` fields.
Unauthenticated: HTTP 401. Forbidden: HTTP 403. Not found: HTTP 404. Rate limits: HTTP 429.

This contract is the target for implementation; it does not imply endpoints are already deployed or operational.
