# Smart Auto-Reply Workflow Management System (Laravel 11)

## Overview
An advanced chat management system that auto-replies to guest messages with context-aware responses, supports agent assignment, and allows dynamic workflow configuration from an Admin Panel.

### Key Features
- Guests start chats and send messages without authentication.
- Auto-reply triggers when no agent is assigned; disabled when an agent is assigned.
- Auto-reply reactivates automatically when the agent is unassigned or inactive.
- Admin Panel to assign/unassign agents, toggle auto-reply per chat, edit keyword rules, and view transcripts.
- Events, Listeners, Queues driving workflow (`MessageReceived`, `AgentAssigned`, `AgentUnassigned`).
- AI replies via Gemini API with keyword-rule priority.
- Scheduled command reactivates idle chats (`chats:reactivate-idle`).
- Role gates for Admin/Agent.
- Feature tests for core workflow.

## Setup
1. Prerequisites: PHP 8.2+, Composer, Node.js.
2. Install dependencies:
   - `composer install`
   - `npm install && npm run build`
3. Environment:
   - `cp .env.example .env`
   - Ensure `DB_CONNECTION=sqlite` and `database/database.sqlite` exists.
   - Set `GEMINI_API_KEY`, `GEMINI_MODEL`, `GEMINI_API_BASE` in `.env`.
4. Run migrations and seed:
   - `php artisan migrate`
   - `php artisan db:seed`
5. Start server:
   - `php artisan serve`

## Usage
- Guest API:
  - `POST /guest/chats` { name?, email? } → `{ uuid }`
  - `POST /guest/chats/{uuid}/messages` { content } → triggers auto-reply when eligible.
- Admin Panel (login as `admin@example.com` / `password`):
  - `/admin/chats` to manage chats and assignments.
  - `/admin/rules` to manage auto-reply rules.

## Architecture
- Models: `Chat`, `Message`, `AutoReplyRule`, `User(role,last_active_at)`.
- Events: `MessageReceived`, `AgentAssigned`, `AgentUnassigned`.
- Listeners: `HandleAutoReply` (queued), `ToggleAutoReplyOn/Off`.
- Service: `GeminiAiService` calls Google Generative Language API.
- Gates: `manage-admin`, `act-as-agent`.
- Scheduling: `routes/console.php` schedules `chats:reactivate-idle` every 5 minutes.

## Testing
- `php artisan test --filter=ChatWorkflowTest` validates: auto-reply trigger, agent assignment behavior, and keyword rule priority.

## Notes
- Queue driver set to `database`; ensure `jobs` table migration has run.
- The auto-reply listener first checks keyword rules; if no match, it uses Gemini.
- Rate limiting applied to guest message endpoint.
