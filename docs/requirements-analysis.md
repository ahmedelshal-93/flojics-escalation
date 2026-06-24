# Requirements Analysis

## Questions I would ask the Product Owner:
1. Is escalation triggered manually or automatically (e.g., after a timeout)?
2. Should notifications be sent via all channels simultaneously?
3. Is there a specific message format for each channel?
4. Should escalation be synchronous or asynchronous?
5. Can escalation be revoked?
6. Are there any role/permission restrictions?

## Assumptions Made:
- Escalation is manual (via button/API).
- All configured channels send the same notification.
- Agent has permission to escalate.
- Notifications are sent synchronously for simplicity (can be queued later).
- Ticket cannot be escalated if already escalated or closed.