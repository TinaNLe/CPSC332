# CPSC 332 Term Project: University Database

A MySQL database and PHP web pages for a university: professors, departments, courses, sections, students and enrollments.

**Report due: Friday 12/18/2026.**

## Database
1. **`sql/01_schema.sql`:** the `CREATE TABLE` statements from the ER diagram, with every primary key and foreign key. Degrees, prerequisites and minors each have their own table, because there can be several of them. It drops the old tables first, so it is safe to run again.
2. **`sql/02_data.sql`:** the sample data: **8 students, 2 departments, 3 professors, 4 courses, 6 sections and 20 enrollments**. One course has several sections, one professor teaches several sections, one section has a spread of grades, and one student has several courses. All SSNs and addresses are made up.
3. **`sql/03_queries.sql`:** the 4 queries. Each one uses `?` for the user's input, and returns **exactly these column names** (with `AS`), because the pages read them:

   | Query | Page | Input (`?`) | Columns it must return |
   |---|---|---|---|
   | Professors (a) | `professor_schedule.php` | SSN, 9 digits, no dashes | `title, classroom, meeting_days, begin_time, end_time` |
   | Professors (b) | `grade_distribution.php` | course number, then section number | `grade, num_students`, best grade first |
   | Students (a) | `course_sections.php` | course number | `section_no, classroom, meeting_days, begin_time, end_time, num_enrolled` |
   | Students (b) | `student_transcript.php` | campus-wide ID | `course_no, title, grade` |

   - Store `begin_time` and `end_time` as `TIME`. The pages display them as "1:30 PM".
   - To sort grades best-first, use `ORDER BY FIELD(grade, 'A+', 'A', 'A-', ...)`. Sorting alphabetically would put A- before A.
   - In Students (a), a section with nobody enrolled should still show up with 0. Use a `LEFT JOIN`.
4. Each query is also pasted into its page as `$sql = '...';`, near the top. If you change a query, change it in both places.

## Web pages
The pages are built and connected to the queries. If a page ever shows a yellow **Preview mode** banner, its `$sql` is empty.

1. Copy `web/includes/config.example.php` to `web/includes/config.php` and fill in the team's server account.
2. Upload everything in `web/` to the server account.
3. Test each page. Good inputs: SSN `111-22-3333`, course `120` section `1`, course `120`, CWID `885000001`. For a "not found" example, try SSN `999-99-9999`. Course numbers are plain numbers (`120`, `131`, `150`, `332`).

## Report
`report/CHECKLIST.md` lists every section of the PDF in order, and every screenshot to take. The ER diagram and relational model are in `report/`.

## Folder layout

```
sql/
  01_schema.sql        CREATE TABLE statements (DDL)
  02_data.sql          INSERT statements (sample data)
  03_queries.sql       the 4 queries
web/                   upload this folder's contents to the server
  index.html           home page with the 4 search forms (plain HTML, as the server requires)
  professor_schedule.php   Professors (a): classes by SSN
  grade_distribution.php   Professors (b): grade counts for a course section
  course_sections.php      Students (a): sections of a course, with enrollment
  student_transcript.php   Students (b): courses and grades by campus-wide ID
  css/style.css
  includes/            shared code: database connection, forms, header and footer
    config.example.php copy to config.php and add the password (never commit config.php)
report/
  CHECKLIST.md         what goes in the PDF and which screenshots to take
  er_diagram.png       ER diagram
  relational_model.png relational model
```

## Running it

**On the department server.** You must be on campus Wi-Fi.
1. In the team's account, run `sql/01_schema.sql` and then `sql/02_data.sql` in MySQL. The order matters.
2. Upload the contents of `web/`, plus your filled-in `config.php`, to the folder the account serves web pages from. On the ECS server this is `~/homepage`.
3. Open https://ecs.fullerton.edu/~cs332gXX (your account number) in a browser.

The assignment says only a project that runs **on the server** can get full credit. A project that can't be tested there gets at most 80%.

**On your own computer**, if you want to work without the VPN: install XAMPP, put the `web/` files in `C:\xampp\htdocs\cpsc332\`, create a database in phpMyAdmin, run the SQL files there, and open `http://localhost/cpsc332/`.

## Working together in Git
- Run `git pull` before you start working.
- Commit and push often, with a short message saying what changed.
- Never commit `web/includes/config.php`. `.gitignore` already blocks it.
