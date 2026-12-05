# CarePoint Hospital

CarePoint Hospital is an English-language hospital management web application
for the SWER353 Web Technologies course at Bethlehem University.

**Team:** Mahmoud Abu Amria and Lour Qumsiyeh

**Instructor:** Dr. Mohammad Ghattas

## Project status

The local application uses MySQL for staff authentication, the dashboard,
Departments, Doctors, Patients, Appointments, Medical Records, User Management,
and the public doctors directory. The dashboard gets Bethlehem weather from
Open-Meteo. The application is deployed on InfinityFree and is publicly
reachable over HTTPS at
<https://carepointhospital.site.je/frontend/index.html>.

Implementation smoke checks passed locally for the public doctors endpoint,
the page and API permissions of all three staff roles, database searches, and
department create/update/delete and foreign-key protection. Live checks on
December 4, 2026 confirmed the public doctors directory and JSON endpoint,
signed-out protection for the dashboard, Administrator access, department and
doctor searches, the dashboard appointment date/status filters, and the
Bethlehem weather widget. See the live acceptance status below. Receptionist
and Doctor live access, hosted write operations, and mobile/reduced-motion
browser checks still need team verification.

## Main features

- A public Our Doctors page that displays the hospital's doctors.
- Staff login and role-specific dashboards for administrators, receptionists,
  and doctors.
- Management screens for departments, doctors, patients, appointments, and
  medical records.
- User account management for administrators.
- Search, filtering, form validation, and clear feedback for staff actions.
- A public read-only doctors API and a separate external weather integration.

## Staff roles

| Role | Responsibilities |
| --- | --- |
| Administrator | Manage hospital data and user accounts, subject to database constraints. |
| Receptionist | View departments and doctors, register and update patients, and manage appointments. |
| Doctor | View assigned appointments and relevant patients, and create or edit authorized medical records. |

PHP enforces these permissions on the server.

## Technologies

- HTML5 and CSS3 for the interface
- Native JavaScript, Fetch API, and JSON for asynchronous interactions
- PHP sessions and procedural MySQLi with prepared statements
- MySQL using the supplied `HospitalDB` schema
- InfinityFree hosting for the PHP application and MySQL database

## Project structure

| Path | Purpose |
| --- | --- |
| `frontend/` | Public pages, staff screens, styles, and browser assets |
| `backend/` | PHP authentication, database access, API endpoints, and SQL setup |
| `docs/` | Course project report and original database reference |
| `router.php` | Local PHP development-server router |
| `README.md` | Project overview, setup, deployment, and submission instructions |

## Final submission package

The instructor requested one ZIP archive containing the complete project files
and the database SQL file. The live URL and demo account credentials should be
provided separately in the submission Excel sheet.

Include the application source (`frontend/`, `backend/`, and `router.php`),
the README, the two setup scripts in `backend/sql/`, and the course project
report PDF in `docs/`. Do not include the old destructive reference SQL file
from `docs/` in the submission ZIP; the import-safe hosted SQL and its migration
are the database scripts the instructor needs.

**Use `backend/sql/hospital-hosted.sql` for a clean local or InfinityFree
database import.** It creates the application tables and inserts fictional
sample data but does not create or drop a database. Create an empty database
first through phpMyAdmin or the InfinityFree control panel, import this file,
and then apply `backend/sql/001-doctor-accounts.sql` once.

The file `docs/Hospital_Management_Database (1).sql` is the original database
reference script. It contains `DROP DATABASE IF EXISTS HospitalDB`; do not
import it into a database that contains data. Do not import it in addition to
`backend/sql/hospital-hosted.sql`.

Do not include `backend/config/database.local.php`,
`backend/config/accounts.local.php`, hosting credentials, or other private
configuration files in the ZIP or public Git repository. These files are
excluded by `.gitignore`. Provide demo usernames and passwords only through
the instructor's private submission channel.

Before uploading the ZIP, extract it into a new folder and verify that the
application source, both files in `backend/sql/`, and the project report are
present.

## Run the complete application

Start MySQL and the PHP server as shown below. Open
`http://127.0.0.1:8080/frontend/index.html` for the public doctors directory or
`http://127.0.0.1:8080/frontend/login.html` for the staff area. Staff links open
the protected PHP pages. The older HTML staff pages are interface previews
that keep sample edits in browser storage.

### Acceptance checklist

| Page | Check using fictional data |
| --- | --- |
| Staff login | Check the full-width password field and toggle visibility with the eye icon using mouse and keyboard. Sign in as each role, then check failed login, sign-out, and direct access to protected URLs while signed out. |
| Departments | As Administrator, add, search, edit, and delete an unused department. Check that a linked department cannot be deleted and Receptionist cannot edit. |
| Doctors | Create or edit a doctor, filter by specialty or department, and check that the public directory reflects the saved data. |
| Patients | As Receptionist, register and edit a patient. Search by name and ID. As Doctor, verify only patients with assigned visits are listed. |
| Appointments | Schedule a fictional visit, change its status, and filter by patient/doctor name, date, or status. Check that Doctor sees only assigned visits. |
| Medical Records | As the assigned Doctor, add one record to the visit, edit it, and search by patient or appointment. Verify attempts to use another doctor's visit are rejected. Check that a visit with a record cannot be deleted or reassigned. |
| Users | As Administrator, create a fictional account, reset its password, deactivate it, and verify the old session and password no longer work. Check that other roles cannot access User Management. |
| Dashboard | Choose a date that has visits and verify the schedule, totals, status filter, role-specific links, and Bethlehem weather. Check loading/error feedback if the weather provider is unavailable. |
| Public directory | Verify live doctor cards, name and specialty filtering, and Retry during an API failure. Verify the public JSON includes only directory fields. |
| Browser and hosting | Check keyboard navigation, mobile layout, input feedback, and persistence after reload on the HTTPS site. Record results in the Live acceptance status table. |

### Live acceptance status

The following checks were performed against the public HTTPS site on December
4, 2026. This is a partial acceptance check, not a claim that every rubric
requirement has been tested.

| Check | Result |
| --- | --- |
| Public site and doctors directory | Passed: page loaded and displayed 10 doctors. Name search, combined filters, and clearing filters updated the results. |
| Public doctors JSON API | Passed: `backend/api/public/doctors.php` returned doctor-directory JSON without a login. The response contained public directory fields. |
| Signed-out page protection | Passed: opening the dashboard while signed out redirected to Staff Login. |
| Administrator dashboard | Passed: Administrator access loaded the live totals and staff tools. The dashboard displayed Bethlehem weather from Open-Meteo with source attribution. |
| Live searches | Passed: department search returned the matching department; doctor ID search returned one matching doctor. |
| Dashboard filters | Passed: selecting a date with appointments displayed them; selecting Completed narrowed the schedule. |
| Receptionist and Doctor permissions | Not yet verified on the live host. Test each role and confirm forbidden actions are rejected by PHP. |
| Hosted create/edit/status operations | Not yet verified. Complete the acceptance checklist with fictional data and confirm changes persist after reload. |
| Mobile, keyboard, and reduced-motion appearance | Not yet verified in a browser. Check small-screen layout, keyboard focus/navigation, and the operating-system reduced-motion setting. |
| Weather failure handling | Live success and attribution were verified; outage/retry behavior still needs a check. |

The live URL must be hosted on InfinityFree to satisfy the assignment. Confirm
the hosting provider and hosted MySQL configuration in the hosting control
panel before submitting. Keep database credentials and demo passwords out of
this README and Git. Provide demo account passwords to the instructor
privately.

## Full application setup and deployment

### Local database and login

Requirements: PHP 8.0+ with MySQLi and mysqlnd, MySQL/MariaDB, and a PHP web server
(XAMPP is available on the development machine).

1. Start MySQL. Create a dedicated database, such as `carepoint_dev`, using
   phpMyAdmin. Import `backend/sql/hospital-hosted.sql` into that database.
   This copy preserves the supplied tables and sample data but omits database
   creation/deletion statements. Import only into an empty database.
2. Apply `backend/sql/001-doctor-accounts.sql` once.
3. Copy `backend/config/database.example.php` to
   `backend/config/database.local.php`. Enter your database settings in this
   ignored server-side file. Never commit it.
4. Create an ignored `backend/config/accounts.local.php` that returns a PHP
   array mapping `admin`, `receptionist`, and `doctor1` to separately chosen
   fictional demo passwords (12–72 bytes each). Do not publish this file.
5. Run `C:\xampp\php\php.exe backend/tools/set-demo-passwords.php backend/config/accounts.local.php`
   from the project root. This replaces the supplied placeholder hashes using
   `password_hash()`; the command never prints passwords. On macOS or a PHP
   installation on PATH, use `php` instead of the Windows executable path.
6. From the project root, run `C:\xampp\php\php.exe -S 127.0.0.1:8080 -t . router.php`.
   Open `http://127.0.0.1:8080/frontend/login.html`. The development server is
   for local use only. The router serves the frontend and API and blocks
   requests to project files such as database configuration and SQL scripts.

After completing the local setup once, reuse the existing development database
rather than importing it again. Use local MySQL credentials only for local
development. The hosted application must use the separate database credentials
assigned by InfinityFree.

Live Server does not execute PHP. Use the PHP URL for authentication; frontend
and backend must share the same origin. No permissive CORS configuration is needed.
Opening the login HTML directly shows a link to the local PHP URL. The fields
remain editable when the server is unreachable, and sign-in becomes available
once the page has connected.

### Documented schema change

The base SQL file inserts the three demo users with placeholder password hashes.
Those placeholders are intentionally not valid login passwords. Replace them
before testing a fresh database.

For local development, create the private `backend/config/accounts.local.php`
file described above and run `backend/tools/set-demo-passwords.php`. The tool
uses PHP `password_hash()` and updates the local database without printing the
passwords.

For a fresh InfinityFree database, generate each hash locally with PHP:

```bash
php -r "echo password_hash('YOUR_DEMO_PASSWORD', PASSWORD_DEFAULT), PHP_EOL;"
```

Then use phpMyAdmin in the InfinityFree control panel to update the matching
`Users.PasswordHash` value. For example:

```sql
UPDATE Users
SET PasswordHash = 'PASTE_THE_GENERATED_HASH_HERE'
WHERE Username = 'admin';
```

Repeat for `receptionist` and `doctor1`, using the corresponding demo passwords
from the private submission sheet. Never put plain-text passwords in SQL,
README files, frontend code, or Git.

### Documented schema change

`001-doctor-accounts.sql` adds nullable, unique `Users.DoctorID`, referencing
`Doctor.DoctorID` with `ON UPDATE CASCADE ON DELETE RESTRICT`. Other roles can
leave it NULL. Doctor logins require a valid mapping; the supplied `doctor1`
account is linked to Doctor 1. This follows the assignment's recommended
extension. Existing keys, constraints, and tables are preserved.

### Authentication API

All paths below begin with `backend/api/auth/`. Responses are JSON with
`Cache-Control: no-store`. Password hashes never appear in responses.

| Endpoint | Method | Access and result |
| --- | --- | --- |
| `session.php` | GET | Starts/reads a session; returns `user` (null when signed out) and `csrfToken`. |
| `login.php` | POST | JSON `username` and `password`; requires the session's `X-CSRF-Token` header. Returns user and a rotated token. |
| `logout.php` | POST | Requires `X-CSRF-Token`; destroys the session and expires the cookie. |

Example session response before login:

```json
{"user":null,"csrfToken":"session-specific-random-token"}
```

Successful user objects contain `id`, `username`, `fullName`, `role`, and
`doctorId`. Errors return a `message`: 400 malformed JSON, 401 rejected login or
revoked session, 403 invalid CSRF or forbidden role, 405 unsupported method,
413 oversized body, 415 unsupported content type, 422 invalid fields, and
503 unavailable service. Cookies are HttpOnly and SameSite=Lax, and Secure
on HTTPS. Each authenticated request rechecks account activation and doctor
mapping. Future private endpoints must call `require_user()` with allowed roles
and enforce record ownership; write endpoints must also call `require_csrf()`.

Successful login opens `frontend/dashboard.php`. Protected pages check the
current role and account state before loading database data. Resetting an
account password invalidates sessions opened with the old password.

### Staff and public API

| Route | Method | Response and access |
| --- | --- | --- |
| `backend/api/staff.php?module=departments` | GET | `{"data":{"departments":[{"id":1,"name":"Cardiology","doctorCount":2}]}}` plus applicable reference lists. |
| `backend/api/staff.php?module=doctors&search=Ahmad` | GET | `{"ids":[1]}`. The server applies search and filters to accessible rows in MySQL. |
| `backend/api/staff.php?module=departments` | POST | Example body `{"action":"create","data":{"name":"Sample Unit","location":"Building A","phone":""}}`. Returns `{"id":7}` with 201 for create or 200 for other changes. Send the session's `X-CSRF-Token`. |
| `backend/api/public/doctors.php` | GET | Public list of doctor name, specialty, department, and location. Response example `{"doctors":[{"id":1,"firstName":"Ahmad","lastName":"Khalil","specialty":"Cardiology","department":"Cardiology","location":"Building A"}]}`. |

Allowed module names are `departments`, `doctors`, `patients`, `appointments`,
`medical-records`, and `users`. Staff searches support the relevant filters
from each page. Supported actions are `create`, `update`, and `delete`, subject
to role and foreign-key restrictions. The Users module uses `active` and
`password` actions for account status and reset. Include the numeric `id` for
operations on existing records. Specify `data.active` as a JSON boolean and
`data.password` as a string. Administrators cannot deactivate or remove their
own administrator role. The server returns 409 when database relationships or
unique values prevent a write.

### Hosted setup and deployment

Live URL: <https://carepointhospital.site.je/frontend/index.html>

The application is deployed on InfinityFree, as required by the assignment,
and is publicly reachable over HTTPS. The hosted PHP application must connect
to the MySQL database assigned to this hosting account.

For a fresh deployment or database rebuild, create the database through the
InfinityFree panel. Import
`backend/sql/hospital-hosted.sql` into the empty database, then apply the
doctor-account migration once. Create `backend/config/database.local.php` on the
server using the exact database hostname, name, username, and password shown in
the InfinityFree control panel; do not assume the hostname is `localhost`.
This private file is excluded from Git and is protected by the
`backend/config/.htaccess` rule.

Set the three demo password hashes as described in the Demo accounts section.
Do not upload `accounts.local.php` or expose plain-text passwords. Upload the
required frontend files, PHP API endpoints, includes, and the private database
configuration. Keep SQL scripts and setup tools outside the public document
root where practical. If they remain inside the project tree, preserve the
provided `.htaccess` protections and verify that direct browser requests to
configuration and SQL files are denied. The password setup tool runs only from
the PHP command line.

Use HTTPS and verify login/logout for all three roles on the hosted site.
Complete the remaining items in the Live acceptance status table, then update
their results only after the team has actually tested them. Share demo
passwords privately and never include hosting secrets in Git.
