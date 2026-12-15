-- The four queries used by the web pages.
-- Column names (AS ...) must match what the pages read.

-- Professors (a)  ->  web/professor_schedule.php
SELECT C.CTitle AS title, S.Classroom AS classroom, S.MeetingDays AS meeting_days,
       S.BeginTime AS begin_time, S.EndTime AS end_time
FROM SECTION S
JOIN COURSE C ON C.CourseNo = S.CourseNo
WHERE S.ProfSSN = ?
ORDER BY S.CourseNo, S.SectionNo;

-- Professors (b)  ->  web/grade_distribution.php
SELECT Grade AS grade, COUNT(*) AS num_students
FROM ENROLLMENT
WHERE CourseNo = ? AND SectionNo = ?
GROUP BY Grade
ORDER BY FIELD(Grade, 'A+','A','A-','B+','B','B-','C+','C','C-','D+','D','D-','F');

-- Students (a)  ->  web/course_sections.php
SELECT S.SectionNo AS section_no, S.Classroom AS classroom, S.MeetingDays AS meeting_days,
       S.BeginTime AS begin_time, S.EndTime AS end_time, COUNT(E.CWID) AS num_enrolled
FROM SECTION S
LEFT JOIN ENROLLMENT E ON E.CourseNo = S.CourseNo AND E.SectionNo = S.SectionNo
WHERE S.CourseNo = ?
GROUP BY S.CourseNo, S.SectionNo, S.Classroom, S.MeetingDays, S.BeginTime, S.EndTime
ORDER BY S.SectionNo;

-- Students (b)  ->  web/student_transcript.php
SELECT E.CourseNo AS course_no, C.CTitle AS title, E.Grade AS grade
FROM ENROLLMENT E
JOIN COURSE C ON C.CourseNo = E.CourseNo
WHERE E.CWID = ?
ORDER BY E.CourseNo;
