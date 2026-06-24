# Test Cases

1. **Successful Escalation**  
   - Ticket status changes to 'escalated'.  
   - Escalated_at is recorded.  
   - Notifications sent and logged as 'success'.

2. **Invalid Ticket ID**  
   - 404 Not Found response.

3. **Notification Failure & Retry**  
   - First attempt fails, second succeeds.  
   - Attempts count increments.  
   - Final status 'success'.

4. **Retry Exhausted**  
   - All 3 attempts fail.  
   - Final status 'failed'.  
   - Error message stored.

5. **Already Escalated Ticket**  
   - 400 Bad Request response.