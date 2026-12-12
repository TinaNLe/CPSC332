# CPSC 332 Term Project: University Database

A MySQL database and PHP web pages for a university: professors, departments, courses, sections, students and enrollments.

**Report due: Friday 12/18/2026.** Goal: finish the work this weekend (12/12–12/13).

## Who does what

| Person | Part | Files |
|---|---|---|
| **Person 1** | Database: relational model, tables, sample data, the 4 queries | `sql/` |
| **Person 2** | Front end: the web pages, putting them on the server | `web/` |
| **Person 3** | Report and testing: cover page, diagrams, screenshots, the PDF | `report/` |

### Person 1: Database
1. Open `sql/01_schema.sql`, `02_data.sql` and `03_queries.sql`. Each one lists what's required.
2. Write the tables from the ER diagram, then the sample data. The minimums are **8 students, 2 departments, 3 professors, 4 courses, 6 sections and 20 enrollments**.
3. Write the 4 queries. **The output column names in `03_queries.sql` are fixed**, because the pages read those names.
4. Paste each query into its PHP page where it says `TODO (Person 1)`, or send it to Person 2 to paste in.
5. Give Person 2 and Person 3 a few real inputs to test with: an SSN, a course and section number, and a campus-wide ID.

### Person 2: Front end
The pages are built. Until a query is pasted in, a page shows made-up sample rows under an orange **Preview mode** banner.

1. Copy `web/includes/config.example.php` to `web/includes/config.php` and fill in the team's server account.
2. Upload everything in `web/` to the server account.
3. When the queries arrive, paste them in, test each page, and fix anything that breaks.

### Person 3: Report and testing
Work through `report/CHECKLIST.md`. It lists every section of the PDF in order, and every screenshot to take.

## Folder layout

```
sql/
  01_schema.sql        CREATE TABLE statements (DDL)
  02_data.sql          INSERT statements (sample data)
  03_queries.sql       the 4 queries and the column names each must return
web/                   upload this folder's contents to the server
  index.php            home page with the 4 search forms
  professor_schedule.php   Professors (a): classes by SSN
  grade_distribution.php   Professors (b): grade counts for a course section
  course_sections.php      Students (a): sections of a course, with enrollment
  student_transcript.php   Students (b): courses and grades by campus-wide ID
  css/style.css
  includes/            shared code: database connection, forms, header and footer
    config.example.php copy to config.php and add the password (never commit config.php)
report/
  CHECKLIST.md         what goes in the PDF and which screenshots to take
```

## Running it

**On the department server.** You must be on campus Wi-Fi or connected to the VPN.
1. In the team's account, run `sql/01_schema.sql` and then `sql/02_data.sql` in MySQL. The order matters.
2. Upload the contents of `web/`, plus your filled-in `config.php`, to the folder the account serves web pages from. This is often `public_html`.
3. Open `index.php` in a browser.

The assignment says only a project that runs **on the server** can get full credit. A project that can't be tested there gets at most 80%.

**On your own computer**, if you want to work without the VPN: install XAMPP, put the `web/` files in `C:\xampp\htdocs\cpsc332\`, create a database in phpMyAdmin, run the SQL files there, and open `http://localhost/cpsc332/`.

## Working together in Git
- Run `git pull` before you start working.
- Mostly edit only your own folder, so you don't get merge conflicts.
- Commit and push often, with a short message saying what changed.
- Never commit `web/includes/config.php`. `.gitignore` already blocks it.
