# FocusFlow setup guide (XAMPP on Windows)

This guide explains how to run the project locally. It is written for a fresh XAMPP installation.

## 1. Requirements

- XAMPP with PHP 8.1 or newer.
- MySQL included with XAMPP.
- A current browser.
- PHP extensions enabled: `pdo_mysql`, `mbstring`, and `fileinfo`. `cURL` is also needed if Google sign-in is enabled.

No Composer or Node.js installation is required.

## 2. Check the PHP version

Open Command Prompt and run:

```bat
C:\xampp\php\php.exe -v
```

The version should be PHP 8.1 or newer.

## 3. Put the project in htdocs

Copy the project folder so this file exists:

```text
C:\xampp\htdocs\FocusFlow\index.php
```

Keep the project folder name `FocusFlow`, or adjust `BASE_PATH` in `.env` if you use a different folder name and the generated links do not work.

## 4. Start Apache and MySQL

1. Open the XAMPP Control Panel.
2. Click **Start** beside **Apache**.
3. Click **Start** beside **MySQL**.
4. Both services should show as running.

## 5. Create the database

1. Open `http://localhost/phpmyadmin`.
2. Select **Import**.
3. Choose `sql/schema.sql` from the project folder.
4. Start the import. The script creates the `focusflow` database and its six tables: `users`, `courses`, `tasks`, `study_sessions`, `notes`, and `study_goals`.
5. Optional: import `sql/seed.sql` once to add a demo account and sample academic data. Skip this if you prefer to create your own account.

The updated `notes` table already includes the attachment metadata columns. For a database created from an older version of the project, use the one-time migration in `sql/migration_note_attachments.sql` instead of importing the full schema again. Back up the database first, and do not run the migration twice.

## 6. Create the local environment file

1. In the project folder, copy `.env.example`.
2. Rename the copy to `.env` (not `.env.txt`).
3. Edit the values to match your local MySQL setup.

Example for a default XAMPP installation:

```ini
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=focusflow
DB_USER=root
DB_PASS=
APP_DEBUG=true
APP_TIMEZONE=Asia/Dhaka
BASE_PATH=
GOOGLE_CLIENT_ID=
```

The default XAMPP MySQL account is often `root` with an empty password. If you configured a MySQL password, enter it after `DB_PASS=`. Keep `.env` private; commit `.env.example`, not `.env`.

For a presentation or public deployment, set `APP_DEBUG=false` so detailed error information is not displayed to visitors.

## 7. Open FocusFlow

Visit:

```text
http://localhost/FocusFlow/
```

- Without demo data: select **Sign up** and create your own account.
- With demo data: use `demo@example.com` and `Demo@1234`.

The demo account is for local testing. Change or remove its default password before exposing the app publicly.

## 8. Optional feature configuration

### Google sign-in and sign-up

1. Open the Google Cloud Console and select or create a project.
2. Configure the OAuth consent screen. While the app is in testing mode, add your test Google account.
3. Create an OAuth client ID with type **Web application**.
4. Add the exact local origin under **Authorized JavaScript origins**. With XAMPP this is normally `http://localhost` (do not add `/FocusFlow` as a path).
5. Copy the client ID into `.env`:

```ini
GOOGLE_CLIENT_ID=your-client-id.apps.googleusercontent.com
```

6. Make sure PHP's `cURL` extension is enabled and restart Apache after changing `php.ini`.
7. Reload the signup and login pages. The Google button is displayed when the client ID is configured.

The app verifies the returned Google ID token on the server. Use HTTPS on a public deployment and add the deployed site's HTTPS origin to the OAuth client settings. The current implementation uses the Google Identity Services credential flow; it does not require a separate redirect URI.

### File attachments in notes

1. In `php.ini`, make sure `file_uploads=On`.
2. Set `upload_max_filesize` to at least `10M` and `post_max_size` to at least `12M`.
3. Ensure the `fileinfo` extension is enabled.
4. Restart Apache.
5. Make sure PHP can write to `storage/uploads`.

The application accepts supported PDF, Office, text/CSV, and image file types up to 10 MB. The server checks the detected MIME type as well as the extension. Files are stored using randomized names and downloaded through an authenticated route that checks ownership. Direct access to the storage folder is blocked by `.htaccess` on Apache.

## 9. Run without XAMPP Apache (optional)

From the project folder, run:

```bat
C:\xampp\php\php.exe -S localhost:8000 router.php
```

Then open `http://localhost:8000/`. MySQL must still be running. If Google sign-in is enabled, also add `http://localhost:8000` as an authorized JavaScript origin.

## 10. Troubleshooting

| Problem | What to check |
|---|---|
| "Something went wrong" page | During local development, set `APP_DEBUG=true`. Check `storage/logs/app.log` for details. Set it to `false` for public use. |
| Database connection error | Confirm MySQL is running and check `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, and `DB_PASS` in `.env`. |
| "Unknown database focusflow" | Import `sql/schema.sql` into phpMyAdmin. |
| Pages other than Home return 404 | Check Apache `mod_rewrite` and `AllowOverride All`; restart Apache after configuration changes. |
| Links or CSS paths are wrong | Set `BASE_PATH=/FocusFlow` in `.env` if automatic folder detection is not correct. |
| Google button does not appear | Confirm `GOOGLE_CLIENT_ID` is non-empty, the page is reloaded, the origin is registered in Google Cloud, and browser access to Google's script is allowed. |
| Google authentication fails after clicking | Check that PHP cURL is enabled and the server can make HTTPS requests to Google's token-info endpoint. |
| Note attachment fails | Check `file_uploads`, `upload_max_filesize`, `post_max_size`, `fileinfo`, and write permission for `storage/uploads`. |
| Charts do not appear | The Chart.js library is loaded externally. Check the internet connection and browser console. |
| Dates appear shifted | Confirm `APP_TIMEZONE=Asia/Dhaka` or set the timezone appropriate for your use. |

## 11. Reset the local database

Only do this if you are happy to erase all FocusFlow data:

1. Export a backup first if you need the data.
2. In phpMyAdmin, remove the `focusflow` database.
3. Import `sql/schema.sql` again.
4. Optionally import `sql/seed.sql` once.

## 12. Public deployment reminder

A public host needs PHP, MySQL/MariaDB, Apache rewrite support, and writable storage for note attachments. Create the database in the host control panel, then configure the real database host/name/user/password in the host's private environment settings or in a protected `.env` file. Some shared hosts assign a prefixed database name and do not allow `CREATE DATABASE` from an import; in that case, import `sql/schema_hosted.sql` into the database you created in the control panel.

Never upload `.env`, real database passwords, local logs, or your personal uploaded files to GitHub. Set `APP_DEBUG=false`, use HTTPS, configure the Google OAuth origin if Google sign-in is enabled, and test signup, login, Fetch, uploads, downloads, CSV export, and dark mode on the live URL before submitting it.

## Live application

FocusFlow is also deployed publicly on InfinityFree:

**Live URL:** https://focusflow.great-site.net  
**GitHub repository:** https://github.com/hirokroyrupam/FocusFlow

The local XAMPP steps above are for running a separate copy on your computer. The hosted copy has its own MySQL database and environment settings. Do not replace the hosting database credentials with your local XAMPP values. Keep the production `APP_DEBUG` setting set to `false`, use HTTPS, and never upload a local `.env` file or real user-uploaded files to a public repository.

If you deploy another copy to a shared host, create the database in that host's control panel first and import `sql/schema_hosted.sql` into the selected database. Configure the host-specific database values in a private `.env` file or the host's protected environment settings. Make sure PHP can write to `storage/uploads` and that the deployed domain is included in the authorised JavaScript origins for Google sign-in, if that feature is enabled.