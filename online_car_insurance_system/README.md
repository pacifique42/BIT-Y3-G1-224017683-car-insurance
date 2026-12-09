# AutoSure — Online Car Insurance System

A responsive PHP + MySQL web application based on the supplied project specification. It includes role-based client/agent access, registration/login, dashboard statistics, client records, vehicles, and policy records.

## Requirements
- PHP 8.0+ with PDO MySQL enabled
- MySQL 8+ or MariaDB
- Apache (XAMPP is suitable for local coursework)

## Setup using XAMPP
1. Copy the `online_car_insurance_system` folder into `C:\xampp\htdocs\`.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin` and import `schema.sql`.
4. Check `config/database.php`. Default XAMPP credentials are `root` with an empty password; change these if your MySQL setup differs.
5. Visit `http://localhost/online_car_insurance_system/`.
6. Create an account from **Get started**. New registrations are clients by default.
7. To grant agent access for a local demo, run this in phpMyAdmin's SQL tab (replace the email):

   ```sql
   USE online_car_insurance;
   UPDATE users SET role = 'agent' WHERE email = 'agent@example.com';
   ```

   Sign out and sign in again so the new role is loaded into the session.


# DEMO VIDEO
youtube: https://youtu.be/ADOtriv_-Uc
## Included features
- User registration and sign-in with PHP `password_hash()` / `password_verify()`
- Client self-registration with a client profile
- Agent client directory and manual client creation
- Vehicle registration with unique plate numbers
- Policy creation, premium, start/end dates and status tracking
- Clients can see only their own vehicles and policies; agents can see all records
- Responsive dashboard, tables, and forms
- Prepared SQL statements and foreign-key constraints

## Database entities
- `users`: `user_id` (PK), `username`, `email`, `password_hash`, `role`, `created_at`
- `clients`: `client_id` (PK), `user_id` (FK), `full_name`, `national_id`, `phone`
- `vehicles`: `vehicle_id` (PK), `client_id` (FK), `plate_no` (unique), `model`, `year`
- `policies`: `policy_id` (PK), `vehicle_id` (FK), `premium`, `start_date`, `end_date`, `status`

## Notes
This is a coursework/demo foundation, not a production insurance platform. Before public deployment, add CSRF protection, rate limiting, audit logs, secure environment-based database credentials, stricter input validation, backups, and a verified payment provider. Payments are not implemented in this version.
