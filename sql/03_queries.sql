-- =============================================================================
-- 03_queries.sql: the four queries                          Owner: Person 1
-- =============================================================================
-- The web pages are already built and only need these queries pasted in.
--
-- Each query MUST:
--   * use ? for the user's input (the PHP fills it in safely), and
--   * return columns with exactly the names listed (use AS to rename),
--     because the pages look the columns up by these names.
--
-- Test each query in MySQL first with a real value in place of the ?,
-- then paste the version with ? into the PHP file named below, into:  $sql = '...';
-- Any single quotes inside the SQL must be written as \' in PHP,
-- or use double quotes around the SQL instead.
-- =============================================================================


-- -----------------------------------------------------------------------------
-- Query 1: Professors (a). Paste into web/professor_schedule.php
-- Given a professor's SSN, list the titles, classrooms, meeting days and time
-- of his/her classes.
--
-- Input  (1 ?):  SSN as 9 digits with no dashes, e.g. 123456789
--                (store SSNs that way, or adjust the query to match)
-- Output columns:
--   course_no, title, section_no, classroom, meeting_days, begin_time, end_time
-- begin_time and end_time should be TIME values; the page formats them as 1:30 PM.
-- -----------------------------------------------------------------------------

-- TODO


-- -----------------------------------------------------------------------------
-- Query 2: Professors (b). Paste into web/grade_distribution.php
-- Given a course number and a section number, count how many students get
-- each distinct grade.
--
-- Input  (2 ?, in this order):  course number, section number
-- Output columns:
--   grade, num_students
-- Sort best grade first (A+, A, A-, B+, ...). Sorting the grade text
-- alphabetically puts A- before A, so use ORDER BY FIELD(grade, 'A+', 'A', ...).
-- -----------------------------------------------------------------------------

-- TODO


-- -----------------------------------------------------------------------------
-- Query 3: Students (a). Paste into web/course_sections.php
-- Given a course number, list the sections of the course, including the
-- classrooms, the meeting days and time, and the number of students enrolled
-- in each section.
--
-- Input  (1 ?):  course number
-- Output columns:
--   section_no, classroom, meeting_days, begin_time, end_time, num_enrolled
-- A section with nobody enrolled should still appear with num_enrolled = 0
-- (a plain JOIN would drop it).
-- -----------------------------------------------------------------------------

-- TODO


-- -----------------------------------------------------------------------------
-- Query 4: Students (b). Paste into web/student_transcript.php
-- Given the campus-wide ID of a student, list all courses the student took
-- and the grades.
--
-- Input  (1 ?):  campus-wide ID
-- Output columns:
--   course_no, title, section_no, grade
-- -----------------------------------------------------------------------------

-- TODO
