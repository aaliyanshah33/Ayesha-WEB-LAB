# Inkwell Library Portal

A small Online Library Management Portal built for a web activity. Dark "reading room" theme, responsive, with full CRUD on the book catalogue.

**Stack:** HTML5, CSS3, JavaScript, jQuery, PHP, MySQL.

## Pages
- **Home** – intro, quick stats, recently added books
- **About** – the story and values
- **Books** – catalogue gallery + management table with full CRUD (Add, View, Search, Update, Delete)
- **Categories** – shelves, each links into a filtered catalogue
- **Membership** – three plans + join form (saves to DB)
- **Book Request** – ask for a title (saves to DB)
- **Contact Us** – message form + hours table (saves to DB)

## Features
- Responsive layout (desktop → mobile) with a collapsible nav
- Sticky navigation bar and a three-column footer
- Images and tables throughout
- Scroll-reveal + hover animations, jQuery slide-open form, live search filters
- Prepared statements for all database writes

## Setup

You need PHP + MySQL. Easiest is XAMPP / MAMP / Laragon.

1. **Copy the project** into your web root, e.g. `htdocs/inkwell`.
2. **Create the database** – import `database.sql` via phpMyAdmin, or:
   ```bash
   mysql -u root -p < database.sql
   ```
   This creates the `inkwell_library` database with sample categories and books.
3. **Check credentials** in `config/db.php` (defaults: host `localhost`, user `root`, empty password).
4. **Run it** – start Apache + MySQL, then open:
   ```
   http://localhost/inkwell/index.php
   ```

## Where things live
```
config/db.php          # DB connection + helper
includes/header.php    # nav + <head>
includes/footer.php    # footer + scripts
assets/css/style.css   # dark theme
assets/js/main.js      # jQuery animations + search
*.php                  # the seven pages
database.sql           # schema + seed data
```

## CRUD quick tour (Books page)
- **Add** – click *+ Add a book*, fill the form, submit
- **View** – gallery cards + the management table
- **Search** – type in either search box (filters live, no reload)
- **Update** – *Edit* on any table row, change fields, save
- **Delete** – *Delete* on any row (asks for confirmation)
