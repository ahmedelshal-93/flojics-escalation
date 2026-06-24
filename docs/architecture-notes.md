# Architecture Notes

## Folder Structure
- `app/Services/Escalation`: Contains all escalation logic.
- `app/Services/Escalation/Channels`: Each notification channel as a separate class.
- `app/Services/Escalation/Contracts`: Interface for channel contracts.

## Design Decisions
- Used **Strategy Pattern** for notification channels.
- **Repository-like** EscalationService to handle business logic.
- **Dependency Injection** for loose coupling.

## Notification Architecture
- `NotificationDispatcher` handles retry logic and logging.
- Each channel implements `NotificationChannelInterface`.
- New channels can be added by:
  1. Creating a new class implementing `NotificationChannelInterface`.
  2. Registering it in `EscalationService` constructor.

## Retry Strategy
- Each channel retries up to 3 times.
- 1-second delay between attempts.
- Each attempt is logged in `escalations` table.
- Final status (`success` or `failed`) is stored.