# chatturai.com

The studio website: same design as the old site, rebuilt in plain PHP 8 + MySQL so it runs on the Linux (cPanel) hosting.
Every text, film, team member, price and SEO tag is editable from **/admin**. Contact, Book-a-call and /apply submissions land in the admin and are emailed.

```
index.php            router (all pages go through it, see .htaccess)
app/content.php      what the admin can edit + the default text
app/bootstrap.php    config, database (tables are created automatically), helpers, email
app/forms.php        form endpoints (contact, book-a-call, apply, Meta CAPI bridge)
app/views/           page templates
app/admin/admin.php  admin panel
assets/              site.js / site.css / admin.css
themes/, media/      design files copied from the old site (unchanged)
uploads/             images uploaded from the admin (not in git)
```

## Run it
- **Linux hosting:** upload everything to `public_html`, create a MySQL database, copy `config.example.php` to `config.php` and fill it in. Open the site once: tables and the first admin login are created.
- **Railway:** the Dockerfile runs PHP + Apache. Set `MYSQL*` (from a Railway MySQL service), `ADMIN_EMAIL`, `ADMIN_PASSWORD`, `BASE_URL`; mount a volume at `/var/www/html/uploads`.

## Live setup (chatturai.com)
- Hosting: cPanel (WebHostBox), folder `/home4/leadztpx/chatturai-live` is the document root of chatturai.com.
- That folder is a cPanel Git clone of this repo (`main`). A cron job runs `git pull` every 5 minutes, so anything pushed to `main` goes live within ~5 minutes.
- `config.php` and `uploads/` live only on the server and are never touched by git.
- The old Yii site runs at old.chatturai.com (folder `/home4/leadztpx/chatturai.com`).
