# Self-Testing Notes

## Manual Testing
- Tested API using Postman with different scenarios.
- Verified database records after each escalation.
- Tested frontend UI and button functionality.
- Simulated Slack webhook failure to test retry logic.

## Tools Used
- Postman for API testing.
- MySQL Workbench for DB verification.
- Browser Dev Tools for frontend debugging.
- `php artisan tinker` for quick model checks.

## Results
- All features working as expected.
- Retry logic works correctly.
- UI updates immediately after escalation.