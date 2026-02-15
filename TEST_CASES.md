# Test Cases (example)

| Test Case | Given Input | Expected Output |
|---|---|---|
| Register Valid | name=Jane Doe, apt=12B, email=jane@email.com, phone=555-222-3333, password=Test12345 | Account created, redirect to login with success message |
| Register Invalid Email | email=notanemail | Error message shown |
| Login Valid Tenant | tenant1@apt.com / Tenant123! | Redirect to tenantDashboard.php |
| Login Valid Manager | admin@apt.com / Admin123! | Redirect to managerDashboard.php |
| Login Invalid | tenant1@apt.com / wrongpass | Error message on login page |
| AJAX Load Status | date=today start=10:00 end=11:00 | Machine status table loads without full page reload |
| Create Reservation Valid | Reserve an available machine for a free slot | Success message, machine shows reserved |
| Create Reservation Conflict | Try same machine/time again | Error “already reserved” |
| Update Reservation | Change time to a free slot | Reservation updates |
| Delete Reservation | Click delete on upcoming reservation | Reservation removed |
| Manager Add Machine | Add “Washer 3” | Appears in machine list |
| Manager Delete Machine | Delete a machine | Removed from list |
| Maintenance Block | Block a machine time | Tenant sees “Maintenance” for that slot |
