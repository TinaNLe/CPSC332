# Report checklist

The report is **one PDF**, uploaded to Canvas by **Friday 12/18/2026**. Put the sections in this order.

## 1. Cover page
- [ ] Course: CPSC 332 File Structures and Database Systems, Fall 2026 Term Project
- [ ] Each team member's name and the last 4 digits of their campus ID
- [ ] The server account that holds the project (only one account needs it)

## 2. ER diagram
- [ ] The team's ER diagram: `report/er_diagram.png`

## 3. Relational model
- [ ] Use `report/relational_model.png`
- [ ] Every table with its attributes
- [ ] Primary keys clearly marked (e.g. underlined)
- [ ] Foreign keys clearly marked, with arrows to the keys they reference (like Fig. 9.2 in the textbook)

## 4. Source code
- [ ] DDL: `sql/01_schema.sql`
- [ ] Sample data: `sql/02_data.sql`
- [ ] The four queries: `sql/03_queries.sql`
- [ ] PHP: every file in `web/` and `web/includes/`, **except `config.php`** (it has the password)
- [ ] CSS: `web/css/style.css`

Paste the code in a monospace font, or print each file to PDF and merge them.

## 5. Screenshots of the interfaces
Take these from the **department server**, not a laptop, with the address bar visible.
- [ ] Home page
- [ ] Professor class schedule (empty form)
- [ ] Grade counts (empty form)
- [ ] Course sections (empty form)
- [ ] Student courses (empty form)

## 6. Screenshots of sample runs (inputs and outputs)
Each screenshot should show the value typed in the box and the results under it.
Make sure **no yellow "Preview mode" banner** is showing; that means the page is not using the database yet.
- [ ] Professor schedule: a professor who teaches several sections
- [ ] Grade counts: a section with several different grades
- [ ] Course sections: a course with several sections
- [ ] Student courses: a student with several courses
- [ ] At least one "not found" example (e.g. an SSN that doesn't exist)
- [ ] Optional: the tables in MySQL (`SELECT * FROM ...`) to show the 8/2/3/4/6/20 record minimums are met

## Before uploading
- [ ] All three members have read the PDF
- [ ] The site still works on the server (the grader will test it there)
