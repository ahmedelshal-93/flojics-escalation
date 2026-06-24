<!DOCTYPE html>
<html>
<head>
    <title>Ticket Escalated</title>
</head>
<body>
    <h2>Ticket Escalated</h2>
    <p><strong>Ticket ID:</strong> {{ $ticket->id }}</p>
    <p><strong>Subject:</strong> {{ $ticket->subject }}</p>
    <p><strong>Priority:</strong> {{ $ticket->priority }}</p>
    <p><strong>Escalated At:</strong> {{ $escalated_at }}</p>
    <p>This ticket has been escalated. Please review it.</p>
</body>
</html>