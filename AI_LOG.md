# FocusFlow - AI Use Log

I used AI as a development assistant while building FocusFlow. I did not treat the generated code as automatically correct: I checked how it fitted into the existing project, ran the application locally, and asked for changes when something did not behave as expected.

**A note about the prompts:** the prompts below are short summaries of the requests I made during development. They are not presented as word-for-word transcripts. I have kept the descriptions specific so I can explain the work during the project review.

## Feature built WITHOUT AI - complete this before submission

## Feature built WITHOUT AI

- **Feature:** Client-side required-field validation on the Signup form.
- **Files:** `app/Views/auth/signup.php`, `assets/js/app.js`
- **How I built it:** I added required-field checks to the registration form so that users cannot submit it while mandatory fields are empty. Before submission, JavaScript checks the input values. If a required field is empty, submission is stopped and a clear error message is displayed beside the field. I tested the form with empty fields and then with valid input to make sure the validation worked correctly.

## Feature log

### 1. Project structure and database

- **Prompt summary:** I asked for help planning a small PHP and MySQL academic planner called FocusFlow, using an object-oriented structure and separate areas for controllers, models, and views.
- **What the AI gave me:** A PHP MVC-style project structure, a database schema, and the initial relationships for users, courses, tasks, study sessions, notes, and study goals.
- **What I changed or checked, and why:** I kept the six-table design because it matches the way a student's academic work is connected. I checked the schema against the model classes and updated the ER-diagram source so that the four note-attachment columns are included. I kept the database connection settings in `.env` rather than hard-coding credentials in PHP files.

### 2. Signup, login, and sessions

- **Prompt summary:** I requested registration, login, logout, profile management, and secure password handling for individual student accounts.
- **What the AI gave me:** PHP controllers and model methods for account creation and authentication, session handling, password hashing, validation, and protected pages.
- **What I changed or checked, and why:** I kept `password_hash()` and `password_verify()` for passwords instead of storing readable passwords. I also kept the user-specific checks in database queries so one account cannot edit another account's records. The login flow uses session regeneration after authentication to reduce session-fixation risk.

### 3. Courses and tasks (CRUD, search, filters, and pagination)

- **Prompt summary:** I asked for course and task management, including create, view, edit, delete, search, filters, and a page size of ten records.
- **What the AI gave me:** Model methods with prepared SQL statements, controller actions for the CRUD operations, and PHP views for the forms and lists.
- **What I changed or checked, and why:** I kept the task filters for course, priority, type, status, and due date because they make a long task list easier to use. The page size is set to ten in the application configuration. I kept ownership checks in the model queries and server-side validation in the controllers; browser validation alone would not protect the database.

### 4. Fetch (AJAX) task toggle

- **Prompt summary:** I asked for a way to mark a task done or not done from the task list without reloading the whole page.
- **What the AI gave me:** A small JSON endpoint, JavaScript Fetch handling, and a loading state while the request is running.
- **What I changed or checked, and why:** I kept the CSRF token in the request header and kept a normal form action as a fallback when JavaScript is unavailable. The interface disables the button while the request is running, updates the task status when the response succeeds, and displays a friendly message when it fails.

### 5. Study sessions and the no-overlap rule

- **Prompt summary:** I asked for a study planner where each user can schedule sessions for a course and where conflicting sessions are rejected.
- **What the AI gave me:** Date/time validation in the controller and a database query that finds an existing session when `existing.start_time < new.end_time` and `existing.end_time > new.start_time`.
- **What I changed or checked, and why:** I kept the overlap rule on the server, not only in the form, because requests can be sent without using the browser interface. The model checks sessions belonging to the same user and excludes the session being edited. The save operation uses a transaction and locks the user's row before checking and saving, reducing the chance that two simultaneous requests both reserve conflicting times.

### 6. Goals, charts, CSV export, reminders, and security extras

- **Prompt summary:** I asked to connect completed study time to goals, show progress on the dashboard, export useful records, and add security protections required by the project guidelines.
- **What the AI gave me:** Goal calculations based on completed study sessions, dashboard statistics and Chart.js data, CSV export actions, due-soon reminders, CSRF protection, login-attempt throttling, and JSON endpoints for Fetch.
- **What I changed or checked, and why:** I kept goal progress tied to completed session minutes rather than a number that the user types manually. I checked that a task or session export is restricted to the logged-in user. I kept CSRF checks on POST requests and a temporary lock after repeated incorrect password attempts. These choices make the application more reliable and protect each user's records.

### 7. Google sign-in, dark mode, and note attachments

- **Prompt summary:** I asked to add Google sign-in, a dark theme, and local file attachments to course notes.
- **What the AI gave me:** Google Identity Services buttons and a PHP verification endpoint, browser-side theme switching, and upload/download handling for note attachments.
- **What I changed or checked, and why:** I asked for a correction after noticing that the Google button appeared on the login page but not on the create-account page. I also reported that the first dark-mode styling looked inconsistent and asked for the theme styles to be adjusted. For attachments, I kept server-side checks for both extension and detected MIME type, a 10 MB size limit, randomized stored filenames, and an authenticated download route. The dark-mode preference is stored in browser local storage; it is not stored in the MySQL user profile.

---

## Bugs I encountered and how I fixed them

### Bug 1 - Google sign-up button was missing

- **What I saw:** The Google sign-in button appeared on the login page, but it was missing from the create-account page.
- **Cause:** The first version included the Google Identity Services button flow on the login view only.
- **Fix:** I asked for the signup view to receive its own Google button and credential form, using the same `/auth/google` backend route. The button is shown when `GOOGLE_CLIENT_ID` is configured in `.env`.

### Bug 2 - Dark mode colours looked inconsistent

- **What I saw:** After switching to dark mode, some text and navigation colours did not have the right contrast.
- **Cause:** The initial dark-theme CSS reused colour values in places that needed separate foreground and background colours.
- **Fix:** I reported the visual issue and updated the layout/theme CSS and JavaScript theme controls. I then checked the dark theme across the navigation, cards, forms, tables, and dropdowns.

> Before submission, I will open the current local copy and verify that both fixes still work. I will not claim a feature is working on the live site until I have tested it there too.