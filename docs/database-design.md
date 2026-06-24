# Database Design

## Tables Modified
- `tickets`: Added `escalated_at` column.

## Tables Created
- `escalations`: Stores each channel's attempt history.

## Relationships
- `tickets` has many `escalations`.
- `escalations.ticket_id` references `tickets.id`.
- `escalations.escalated_by` references `users.id`.

## Indexes
- `ticket_id` index for fast lookups.
- `status` index for filtering.
- Composite index on `(ticket_id, channel)`.

## Constraints
- Foreign keys with `CASCADE DELETE` for data integrity.